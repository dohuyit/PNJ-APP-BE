<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\SizeGuide;
use App\Repositories\SizeGuideRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\SizeGuideRepositoryTransformer;
use Carbon\Carbon;

class SizeGuideService
{
    protected SizeGuideRepositoryInterface $sizeGuideRepository;

    public function __construct(SizeGuideRepositoryInterface $sizeGuideRepository)
    {
        $this->sizeGuideRepository = $sizeGuideRepository;
    }

    public function getSizeGuideList(array $params): ListAggregate
    {
        $items = $this->sizeGuideRepository->getSizeGuideList($params);
        $data = SizeGuideRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $total = $this->sizeGuideRepository->countSizeGuideList($params);
        $result->setMeta(page: $page, perPage: $perPage, total: $total);
        return $result;
    }

    public function createSizeGuide(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $g = $this->sizeGuideRepository->create([
            'name' => $data['name'],
            'content_html' => $data['content_html'] ?? null,
            'image_file_ids' => BaseTransformer::normalizeListId((array) ($data['image_file_ids'] ?? [])),
            'size_table' => (array) ($data['size_table'] ?? []),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$g) {
            $result->setResultError(message: 'Thêm mới hướng dẫn size thất bại');
            return $result;
        }
        $result->setResultSuccess(['sizeGuide' => SizeGuideRepositoryTransformer::convertDetail($g)], 'Thêm mới hướng dẫn size thành công!');
        return $result;
    }

    public function updateSizeGuide(SizeGuide $g, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'content_html'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('image_file_ids', $data)) {
            $updateData['image_file_ids'] = BaseTransformer::normalizeListId((array) $data['image_file_ids']);
        }
        if (array_key_exists('size_table', $data)) {
            $updateData['size_table'] = (array) $data['size_table'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->sizeGuideRepository->updateByConditions(['_id' => $g->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật hướng dẫn size thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật hướng dẫn size thành công!');
        return $result;
    }

    public function deleteSizeGuide(SizeGuide $g): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->sizeGuideRepository->deleteByConditions(['_id' => $g->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá hướng dẫn size thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá hướng dẫn size thành công!');
        return $result;
    }
}
