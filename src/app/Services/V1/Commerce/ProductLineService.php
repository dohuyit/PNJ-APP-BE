<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\ProductLine;
use App\Repositories\ProductLineRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\ProductLineRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductLineService
{
    protected ProductLineRepositoryInterface $productLineRepository;

    public function __construct(ProductLineRepositoryInterface $productLineRepository)
    {
        $this->productLineRepository = $productLineRepository;
    }

    public function getProductLineList(array $params): ListAggregate
    {
        $items = $this->productLineRepository->getProductLineList($params);
        $data = ProductLineRepositoryTransformer::getProductLineList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function getProductLineFilter(array $params): ListAggregate
    {
        $items = $this->productLineRepository->getProductLineFilter($params);
        $data = ProductLineRepositoryTransformer::getFilter($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createProductLine(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $slug = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        if ($this->productLineRepository->getByConditions(['slug' => $slug])) {
            $result->setResultError(message: 'Slug đã tồn tại');
            return $result;
        }
        $now = Carbon::now()->getTimestamp();
        $p = $this->productLineRepository->create([
            'name' => $data['name'],
            'slug' => $slug,
            'short_description' => $data['short_description'] ?? null,
            'banner_file_id' => BaseTransformer::normalizeId($data['banner_file_id'] ?? null),
            'is_featured_home' => (bool) ($data['is_featured_home'] ?? false),
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => $data['status'] ?? ProductLine::STATUS_DRAFT,
            'seo' => BaseTransformer::normalizeSeo((array) ($data['seo'] ?? [])),
            'created_by' => BaseTransformer::normalizeId((string) Auth::id()),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$p) {
            $result->setResultError(message: 'Thêm mới dòng hàng thất bại');
            return $result;
        }
        $result->setResultSuccess(['product_line' => ProductLineRepositoryTransformer::convertDetail($p)], 'Thêm mới dòng hàng thành công!');
        return $result;
    }

    public function updateProductLine(ProductLine $p, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'short_description'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (!empty($data['slug']) && $data['slug'] !== $p->getSlug()) {
            $slug = Str::slug($data['slug']);
            if ($this->productLineRepository->getByConditions(['slug' => $slug])) {
                $result->setMessage('Slug đã tồn tại');
                return $result;
            }
            $updateData['slug'] = $slug;
        }
        if (array_key_exists('banner_file_id', $data)) {
            $updateData['banner_file_id'] = BaseTransformer::normalizeId($data['banner_file_id']);
        }
        if (array_key_exists('is_featured_home', $data)) {
            $updateData['is_featured_home'] = (bool) $data['is_featured_home'];
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (!empty($data['status']) && in_array($data['status'], array_keys(ProductLine::getAllStatus()), true)) {
            $updateData['status'] = $data['status'];
        }
        if (array_key_exists('seo', $data)) {
            $updateData['seo'] = BaseTransformer::normalizeSeo((array) $data['seo'], $p->getSeo());
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_by'] = BaseTransformer::normalizeId((string) Auth::id());
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->productLineRepository->updateByConditions(['_id' => $p->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật dòng hàng thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật dòng hàng thành công!');
        return $result;
    }

    public function deleteProductLine(ProductLine $p): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->productLineRepository->deleteByConditions(['_id' => $p->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá dòng hàng thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá dòng hàng thành công!');
        return $result;
    }
}
