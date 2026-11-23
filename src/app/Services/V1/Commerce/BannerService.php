<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Banner;
use App\Repositories\BannerRepositoryInterface;
use App\Transformer\BannerRepositoryTransformer;
use App\Transformer\BaseTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BannerService
{
    protected BannerRepositoryInterface $bannerRepository;

    public function __construct(BannerRepositoryInterface $bannerRepository)
    {
        $this->bannerRepository = $bannerRepository;
    }

    public function getBannerList(array $params): ListAggregate
    {
        $items = $this->bannerRepository->getBannerList($params);
        $data = BannerRepositoryTransformer::getBannerList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createBanner(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $b = $this->bannerRepository->create([
            'position' => $data['position'],
            'title' => $data['title'] ?? null,
            'image_desktop_file_id' => BaseTransformer::normalizeId($data['image_desktop_file_id'] ?? null),
            'image_mobile_file_id' => BaseTransformer::normalizeId($data['image_mobile_file_id'] ?? null),
            'link_url' => $data['link_url'] ?? null,
            'target_ids' => (array) ($data['target_ids'] ?? []),
            'region_codes' => (array) ($data['region_codes'] ?? []),
            'sort' => (int) ($data['sort'] ?? 0),
            'start_at' => isset($data['start_at']) ? (int) $data['start_at'] : null,
            'end_at' => isset($data['end_at']) ? (int) $data['end_at'] : null,
            'status' => $data['status'] ?? 'active',
            'click_count' => 0,
            'created_by' => BaseTransformer::normalizeId((string) Auth::id()),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$b) {
            $result->setResultError(message: 'Thêm mới banner thất bại');
            return $result;
        }
        $result->setResultSuccess(['banner' => BannerRepositoryTransformer::convertDetail($b)], 'Thêm mới banner thành công!');
        return $result;
    }

    public function updateBanner(Banner $b, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['position', 'title', 'link_url', 'status'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        foreach (['image_desktop_file_id', 'image_mobile_file_id'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = BaseTransformer::normalizeId($data[$col]);
            }
        }
        foreach (['target_ids', 'region_codes'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = (array) $data[$col];
            }
        }
        foreach (['sort', 'start_at', 'end_at'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col] !== null ? (int) $data[$col] : null;
            }
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->bannerRepository->updateByConditions(['_id' => $b->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật banner thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật banner thành công!');
        return $result;
    }

    public function deleteBanner(Banner $b): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->bannerRepository->deleteByConditions(['_id' => $b->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá banner thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá banner thành công!');
        return $result;
    }
}
