<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Category;
use App\Repositories\CategoryRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\CategoryRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoryService
{
    protected CategoryRepositoryInterface $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function getCategoryList(array $params): ListAggregate
    {
        $items = $this->categoryRepository->getCategoryList($params);
        $data = CategoryRepositoryTransformer::getCategoryList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function getCategoryTree(array $params): DataAggregate
    {
        $items = $this->categoryRepository->getCategoryTree($params);
        $tree = CategoryRepositoryTransformer::getCategoryTree($items);
        $result = new DataAggregate();
        $result->setResultSuccess(['tree' => $tree]);
        return $result;
    }

    public function createCategory(array $data): DataAggregate
    {
        $result = new DataAggregate();

        $slug = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        if ($this->categoryRepository->getByConditions(['slug' => $slug, 'deleted_at' => null])) {
            $result->setResultError(message: 'Slug đã tồn tại');
            return $result;
        }

        ## Ancestors + path dựng từ parent
        $ancestors = [];
        $path = '/' . $slug;
        if (!empty($data['parent_id'])) {
            $parent = $this->categoryRepository->getByConditions(['_id' => BaseTransformer::normalizeId($data['parent_id'])]);
            if (!$parent) {
                $result->setResultError(message: 'Danh mục cha không tồn tại');
                return $result;
            }
            $ancestors = array_merge($parent->getAncestors(), [[
                '_id' => $parent->getId(),
                'name' => $parent->getName(),
                'slug' => $parent->getSlug(),
            ]]);
            $path = ($parent->getPath() ?: '') . '/' . $slug;
        }

        $now = Carbon::now()->getTimestamp();
        $category = $this->categoryRepository->create([
            'name' => $data['name'],
            'slug' => $slug,
            'parent_id' => BaseTransformer::normalizeId($data['parent_id'] ?? null),
            'ancestors' => $ancestors,
            'path' => $path,
            'type' => $data['type'] ?? Category::TYPE_JEWELRY,
            'audiences' => (array) ($data['audiences'] ?? []),
            'icon_file_id' => BaseTransformer::normalizeId($data['icon_file_id'] ?? null),
            'thumbnail_file_id' => BaseTransformer::normalizeId($data['thumbnail_file_id'] ?? null),
            'banner_file_ids' => BaseTransformer::normalizeListId((array) ($data['banner_file_ids'] ?? [])),
            'description' => $data['description'] ?? null,
            'content_html' => $data['content_html'] ?? null,
            'attribute_set_id' => BaseTransformer::normalizeId($data['attribute_set_id'] ?? null),
            'filter_codes' => (array) ($data['filter_codes'] ?? []),
            'default_sort' => $data['default_sort'] ?? Category::SORT_NEWEST,
            'size_guide_id' => BaseTransformer::normalizeId($data['size_guide_id'] ?? null),
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => $data['status'] ?? Category::STATUS_DRAFT,
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'seo' => BaseTransformer::normalizeSeo((array) ($data['seo'] ?? [])),
            'created_by' => BaseTransformer::normalizeId((string) Auth::id()),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$category) {
            $result->setResultError(message: 'Thêm mới danh mục thất bại');
            return $result;
        }
        $result->setResultSuccess(['category' => CategoryRepositoryTransformer::convertDetail($category)], 'Thêm mới danh mục thành công!');
        return $result;
    }

    public function updateCategory(Category $c, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'description', 'content_html', 'default_sort'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        foreach (['audiences', 'filter_codes'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = (array) $data[$col];
            }
        }
        if (!empty($data['slug']) && $data['slug'] !== $c->getSlug()) {
            $slug = Str::slug($data['slug']);
            if ($this->categoryRepository->getByConditions(['slug' => $slug, 'deleted_at' => null])) {
                $result->setMessage('Slug đã tồn tại');
                return $result;
            }
            $updateData['slug'] = $slug;
        }
        foreach (['icon_file_id', 'thumbnail_file_id', 'attribute_set_id', 'size_guide_id'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = BaseTransformer::normalizeId($data[$col]);
            }
        }
        if (array_key_exists('banner_file_ids', $data)) {
            $updateData['banner_file_ids'] = BaseTransformer::normalizeListId((array) $data['banner_file_ids']);
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (!empty($data['status']) && in_array($data['status'], array_keys(Category::getAllStatus()), true)) {
            $updateData['status'] = $data['status'];
        }
        if (array_key_exists('is_featured', $data)) {
            $updateData['is_featured'] = (bool) $data['is_featured'];
        }
        if (array_key_exists('seo', $data)) {
            $updateData['seo'] = BaseTransformer::normalizeSeo((array) $data['seo'], $c->getSeo());
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_by'] = BaseTransformer::normalizeId((string) Auth::id());
        $updateData['updated_at'] = Carbon::now()->getTimestamp();

        $ok = $this->categoryRepository->updateByConditions(['_id' => $c->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật danh mục thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật danh mục thành công!');
        return $result;
    }

    public function deleteCategory(Category $c): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if ($this->categoryRepository->countByConditions(['parent_id' => $c->getId(), 'deleted_at' => null]) > 0) {
            $result->setMessage('Danh mục còn danh mục con, không thể xoá');
            return $result;
        }
        $ok = $this->categoryRepository->updateByConditions(['_id' => $c->getId()], [
            'deleted_at' => Carbon::now()->getTimestamp(),
            'updated_at' => Carbon::now()->getTimestamp(),
        ]);
        if (!$ok) {
            $result->setMessage('Xoá danh mục thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá danh mục thành công!');
        return $result;
    }
}
