<?php

namespace App\Services\V1\Setting;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Helpers\MongoDBHelper;
use App\Models\Setting;
use App\Repositories\FileRepositoryInterface;
use App\Repositories\SettingRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\SettingRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SettingService
{
    protected SettingRepositoryInterface $settingRepository;
    protected FileRepositoryInterface $fileRepository;

    public function __construct(
        SettingRepositoryInterface $settingRepository,
        FileRepositoryInterface $fileRepository
    ) {
        $this->settingRepository = $settingRepository;
        $this->fileRepository = $fileRepository;
    }

    public function getSettingDetail(): DataAggregate
    {
        $result = new DataAggregate();
        $setting = $this->getOrCreateSiteSetting();
        $files = $this->getSettingFileMap($setting);
        $result->setResultSuccess(SettingRepositoryTransformer::getSettingDetail($setting, $files));
        return $result;
    }

    /** Cập nhật 1 nhóm cài đặt (site_meta, schema_org, form_options...) của document "site" */
    public function updateSettingSection(string $section, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $setting = $this->getOrCreateSiteSetting();

        if ($section === Setting::SECTION_WEBHOOK) {
            ## giữ secret cũ nếu client không gửi (API chỉ trả secret đã che)
            $oldWebhook = (array) ($setting->getWebhook() ?? []);
            if (empty($data['secret']) || str_contains((string) $data['secret'], '***')) {
                $data['secret'] = $oldWebhook['secret'] ?? null;
            }
        }

        $ok = $this->settingRepository->updateByConditions(['key' => Setting::KEY_SITE], [
            $section => $data,
            'version' => $setting->getVersion() + 1,
            'last_change_id' => BaseTransformer::normalizeId((string) Auth::id()),
            'updated_at' => Carbon::now()->getTimestamp(),
        ]);
        if (!$ok) {
            $result->setMessage('Cập nhật cài đặt thất bại, vui lòng thử lại!');
            return $result;
        }
        $result->setResultSuccess('Cập nhật cài đặt thành công!');
        return $result;
    }

    /** [file_id => File] cho các ảnh trong cài đặt (og_image_id, favicon_id, apple_touch_icon_id, default_og_image_id, logo_id) */
    private function getSettingFileMap(Setting $setting): array
    {
        $siteMeta = (array) ($setting->getSiteMeta() ?? []);
        $seoDefaults = (array) ($setting->getSeoDefaults() ?? []);
        $schemaOrg = (array) ($setting->getSchemaOrg() ?? []);
        $fileIds = [
            $siteMeta['og_image_id'] ?? null,
            $siteMeta['favicon_id'] ?? null,
            $siteMeta['apple_touch_icon_id'] ?? null,
            $seoDefaults['default_og_image_id'] ?? null,
            $schemaOrg['logo_id'] ?? null,
        ];

        $ids = [];
        foreach ($fileIds as $fileId) {
            $fileId = (string) $fileId;
            if ($fileId !== '' && MongoDBHelper::isObjectIdValid($fileId)) {
                $ids[$fileId] = BaseTransformer::normalizeId($fileId);
            }
        }
        if (empty($ids)) {
            return [];
        }

        $files = [];
        foreach ($this->fileRepository->getMultiByListId(array_values($ids)) as $file) {
            $files[(string) $file->id] = $file;
        }
        return $files;
    }

    private function getOrCreateSiteSetting(): Setting
    {
        $setting = $this->settingRepository->getByConditions(['key' => Setting::KEY_SITE]);
        if ($setting) {
            return $setting;
        }

        $now = Carbon::now()->getTimestamp();
        return $this->settingRepository->create([
            'key' => Setting::KEY_SITE,
            'version' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
