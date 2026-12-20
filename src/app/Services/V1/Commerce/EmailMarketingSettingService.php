<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Repositories\SettingRepositoryInterface;
use Carbon\Carbon;

class EmailMarketingSettingService
{
    // Dedicated settings document for Email Marketing footer config.
    public const KEY_FOOTER = 'email_marketing_footer';

    protected SettingRepositoryInterface $settingRepo;

    public function __construct(SettingRepositoryInterface $settingRepo)
    {
        $this->settingRepo = $settingRepo;
    }

    public function getFooter(): DataAggregate
    {
        $result = new DataAggregate();
        $s = $this->settingRepo->getByConditions(['key' => self::KEY_FOOTER]);
        $result->setResultSuccess($s ? (array) $s->toArray() : ['key' => self::KEY_FOOTER, 'footer' => []]);
        return $result;
    }

    public function updateFooter(array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $now = Carbon::now()->getTimestamp();
        $existing = $this->settingRepo->getByConditions(['key' => self::KEY_FOOTER]);
        if (!$existing) {
            $created = $this->settingRepo->create([
                'key' => self::KEY_FOOTER,
                'footer' => (array) ($data['footer'] ?? $data),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            if (!$created) {
                $result->setMessage('Lưu cấu hình footer thất bại');
                return $result;
            }
            $result->setResultSuccess('Lưu cấu hình footer thành công!');
            return $result;
        }
        $update = [
            'footer' => (array) ($data['footer'] ?? $data),
            'updated_at' => $now,
        ];
        $ok = $this->settingRepo->updateByConditions(['key' => self::KEY_FOOTER], $update);
        if (!$ok) {
            $result->setMessage('Cập nhật footer thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật footer thành công!');
        return $result;
    }
}
