<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Brand;
use App\Repositories\BrandRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\BrandRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BrandService
{
    protected BrandRepositoryInterface $brandRepository;

    public function __construct(BrandRepositoryInterface $brandRepository)
    {
        $this->brandRepository = $brandRepository;
    }

    public function getBrandList(array $params): ListAggregate
    {
        $page = !empty($params['page']) && $params['page'] > 0 ? (int) $params['page'] : 1;
        $limit = !empty($params['limit']) && $params['limit'] > 0 ? (int) $params['limit'] : 20;

        $items = $this->brandRepository->getBrandList($page, $limit, $params);
        $total = $this->brandRepository->getBrandTotal($params);
        $data = BrandRepositoryTransformer::getBrandList($items);

        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function getBrandFilter(array $params): ListAggregate
    {
        $items = $this->brandRepository->getBrandFilter($params);
        $data = BrandRepositoryTransformer::getFilter($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createBrand(array $data): DataAggregate
    {
        $result = new DataAggregate();

        $slug = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        if ($this->brandRepository->getByConditions(['slug' => $slug])) {
            $result->setResultError(message: 'Slug đã tồn tại, vui lòng chọn tên khác');
            return $result;
        }

        $now = Carbon::now()->getTimestamp();
        $brand = $this->brandRepository->create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'group' => $data['group'] ?? Brand::GROUP_PRODUCT,
            'origin' => $data['origin'] ?? null,
            'is_new_badge' => (bool) ($data['is_new_badge'] ?? false),
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => $data['status'] ?? Brand::STATUS_DRAFT,
            'logo_file_id' => BaseTransformer::normalizeId($data['logo_file_id'] ?? null),
            'showcase_image_file_id' => BaseTransformer::normalizeId($data['showcase_image_file_id'] ?? null),
            'cover_file_ids' => array_values(array_filter(array_map(
                fn($x) => BaseTransformer::normalizeId($x),
                (array) ($data['cover_file_ids'] ?? [])
            ))),
            'seo' => BaseTransformer::normalizeSeo((array) ($data['seo'] ?? [])),
            'created_by' => BaseTransformer::normalizeId((string) Auth::id()),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$brand) {
            $result->setResultError(message: 'Thêm mới thương hiệu thất bại, vui lòng thử lại!');
            return $result;
        }

        $result->setResultSuccess(['brand' => BrandRepositoryTransformer::convertDetail($brand)], 'Thêm mới thương hiệu thành công!');
        return $result;
    }

    public function updateBrand(Brand $brand, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();

        $updateData = [];
        $colsNotNull = ['name'];
        $colsNullable = ['description', 'group', 'origin'];
        foreach ($colsNotNull as $col) {
            if (array_key_exists($col, $data) && $data[$col] !== null && $data[$col] !== '') {
                $updateData[$col] = $data[$col];
            }
        }
        foreach ($colsNullable as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }

        if (!empty($data['slug']) && $data['slug'] !== $brand->getSlug()) {
            $slug = Str::slug($data['slug']);
            if ($this->brandRepository->getByConditions(['slug' => $slug])) {
                $result->setMessage('Slug đã tồn tại, vui lòng chọn tên khác');
                return $result;
            }
            $updateData['slug'] = $slug;
        }
        foreach (['is_new_badge', 'is_featured'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = (bool) $data[$col];
            }
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (!empty($data['status']) && in_array($data['status'], array_keys(Brand::getAllStatus()), true)) {
            $updateData['status'] = $data['status'];
        }
        if (array_key_exists('logo_file_id', $data)) {
            $updateData['logo_file_id'] = BaseTransformer::normalizeId($data['logo_file_id']);
        }
        if (array_key_exists('showcase_image_file_id', $data)) {
            $updateData['showcase_image_file_id'] = BaseTransformer::normalizeId($data['showcase_image_file_id']);
        }
        if (array_key_exists('cover_file_ids', $data)) {
            $updateData['cover_file_ids'] = array_values(array_filter(array_map(
                fn($x) => BaseTransformer::normalizeId($x),
                (array) $data['cover_file_ids']
            )));
        }
        if (array_key_exists('seo', $data)) {
            $updateData['seo'] = BaseTransformer::normalizeSeo((array) $data['seo'], $brand->getSeo());
        }

        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_by'] = BaseTransformer::normalizeId((string) Auth::id());
        $updateData['updated_at'] = Carbon::now()->getTimestamp();

        $ok = $this->brandRepository->updateByConditions(['_id' => $brand->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật thương hiệu thất bại, vui lòng thử lại!');
            return $result;
        }
        $result->setResultSuccess('Cập nhật thương hiệu thành công!');
        return $result;
    }

    public function deleteBrand(Brand $brand): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->brandRepository->deleteByConditions(['_id' => $brand->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá thương hiệu thất bại, vui lòng thử lại!');
            return $result;
        }
        $result->setResultSuccess('Xoá thương hiệu thành công!');
        return $result;
    }

    public function reorder(array $items): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $now = Carbon::now()->getTimestamp();
        foreach ($items as $it) {
            $id = BaseTransformer::normalizeId($it['id'] ?? null);
            if (!$id) {
                continue;
            }
            $this->brandRepository->updateByConditions(['_id' => $id], ['sort' => (int) ($it['sort'] ?? 0), 'updated_at' => $now]);
        }
        $result->setResultSuccess('Cập nhật thứ tự thành công!');
        return $result;
    }
}
