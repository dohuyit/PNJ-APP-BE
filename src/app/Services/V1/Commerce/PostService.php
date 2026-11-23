<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Post;
use App\Repositories\PostRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\PostRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostService
{
    protected PostRepositoryInterface $postRepository;

    public function __construct(PostRepositoryInterface $repo)
    {
        $this->postRepository = $repo;
    }

    public function getPostList(array $params): ListAggregate
    {
        $page = !empty($params['page']) ? (int) $params['page'] : 1;
        $limit = !empty($params['limit']) ? (int) $params['limit'] : 12;
        $items = $this->postRepository->getPostList($page, $limit, $params);
        $total = $this->postRepository->getPostTotal($params);
        $data = PostRepositoryTransformer::getPostList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function createPost(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $slug = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
        if ($this->postRepository->getByConditions(['slug' => $slug, 'deleted_at' => null])) {
            $result->setResultError(message: 'Slug đã tồn tại');
            return $result;
        }
        $now = Carbon::now()->getTimestamp();
        $status = $data['status'] ?? Post::STATUS_DRAFT;
        $p = $this->postRepository->create([
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?? null,
            'content_html' => $data['content_html'] ?? null,
            'thumbnail_file_id' => BaseTransformer::normalizeId($data['thumbnail_file_id'] ?? null),
            'category_id' => BaseTransformer::normalizeId($data['category_id'] ?? null),
            'category_ids' => BaseTransformer::normalizeListId((array) ($data['category_ids'] ?? [])),
            'tags' => (array) ($data['tags'] ?? []),
            'author_admin_id' => BaseTransformer::normalizeId($data['author_admin_id'] ?? (string) Auth::id()),
            'related_product_ids' => BaseTransformer::normalizeListId((array) ($data['related_product_ids'] ?? [])),
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'view_count' => 0,
            'published_at' => $status === Post::STATUS_PUBLISHED ? $now : (isset($data['published_at']) ? (int) $data['published_at'] : null),
            'status' => $status,
            'seo' => BaseTransformer::normalizeSeo((array) ($data['seo'] ?? [])),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$p) {
            $result->setResultError(message: 'Thêm mới bài viết thất bại');
            return $result;
        }
        $result->setResultSuccess(['post' => ['id' => (string) $p->getId(), 'slug' => $p->getSlug()]], 'Thêm mới bài viết thành công!');
        return $result;
    }

    public function updatePost(Post $p, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['title', 'excerpt', 'content_html'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (!empty($data['slug']) && $data['slug'] !== $p->getSlug()) {
            $slug = Str::slug($data['slug']);
            if ($this->postRepository->getByConditions(['slug' => $slug, 'deleted_at' => null])) {
                $result->setMessage('Slug đã tồn tại');
                return $result;
            }
            $updateData['slug'] = $slug;
        }
        foreach (['thumbnail_file_id', 'category_id', 'author_admin_id'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = BaseTransformer::normalizeId($data[$col]);
            }
        }
        foreach (['category_ids', 'related_product_ids'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = BaseTransformer::normalizeListId((array) $data[$col]);
            }
        }
        if (array_key_exists('tags', $data)) {
            $updateData['tags'] = (array) $data['tags'];
        }
        if (array_key_exists('is_featured', $data)) {
            $updateData['is_featured'] = (bool) $data['is_featured'];
        }
        if (!empty($data['status']) && in_array($data['status'], array_keys(Post::getAllStatus()), true)) {
            $updateData['status'] = $data['status'];
            if ($data['status'] === Post::STATUS_PUBLISHED && !$p->getPublishedAt()) {
                $updateData['published_at'] = Carbon::now()->getTimestamp();
            }
        }
        if (array_key_exists('seo', $data)) {
            $updateData['seo'] = BaseTransformer::normalizeSeo((array) $data['seo'], (array) ($p->seo ?? []));
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->postRepository->updateByConditions(['_id' => $p->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật bài viết thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật bài viết thành công!');
        return $result;
    }

    public function deletePost(Post $p): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $now = Carbon::now()->getTimestamp();
        $ok = $this->postRepository->updateByConditions(['_id' => $p->getId()], [
            'deleted_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$ok) {
            $result->setMessage('Xoá bài viết thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá bài viết thành công!');
        return $result;
    }
}
