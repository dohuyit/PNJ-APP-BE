<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\PostCategory;
use App\Repositories\PostCategoryRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\PostCategoryRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Str;

class PostCategoryService
{
    protected PostCategoryRepositoryInterface $postCategoryRepository;

    public function __construct(PostCategoryRepositoryInterface $repo)
    {
        $this->postCategoryRepository = $repo;
    }

    public function getPostCategoryList(): ListAggregate
    {
        $items = $this->postCategoryRepository->getPostCategoryList();
        $data = PostCategoryRepositoryTransformer::getPostCategoryList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createPostCategory(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $slug = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        if ($this->postCategoryRepository->getByConditions(['slug' => $slug])) {
            $result->setResultError(message: 'Slug đã tồn tại');
            return $result;
        }
        $now = Carbon::now()->getTimestamp();
        $c = $this->postCategoryRepository->create([
            'name' => $data['name'],
            'slug' => $slug,
            'parent_id' => BaseTransformer::normalizeId($data['parent_id'] ?? null),
            'description' => $data['description'] ?? null,
            'sort' => (int) ($data['sort'] ?? 0),
            'seo' => BaseTransformer::normalizeSeo((array) ($data['seo'] ?? [])),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$c) {
            $result->setResultError(message: 'Thêm mới chuyên mục thất bại');
            return $result;
        }
        $result->setResultSuccess(['post_category' => PostCategoryRepositoryTransformer::convertDetail($c)], 'Thêm mới chuyên mục thành công!');
        return $result;
    }

    public function updatePostCategory(PostCategory $c, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'description'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (!empty($data['slug']) && $data['slug'] !== $c->getSlug()) {
            $slug = Str::slug($data['slug']);
            if ($this->postCategoryRepository->getByConditions(['slug' => $slug])) {
                $result->setMessage('Slug đã tồn tại');
                return $result;
            }
            $updateData['slug'] = $slug;
        }
        if (array_key_exists('parent_id', $data)) {
            $updateData['parent_id'] = BaseTransformer::normalizeId($data['parent_id']);
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->postCategoryRepository->updateByConditions(['_id' => $c->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật chuyên mục thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật chuyên mục thành công!');
        return $result;
    }

    public function deletePostCategory(PostCategory $c): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->postCategoryRepository->deleteByConditions(['_id' => $c->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá chuyên mục thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá chuyên mục thành công!');
        return $result;
    }
}
