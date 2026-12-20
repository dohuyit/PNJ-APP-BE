<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\ProductCollection;
use App\Repositories\CollectionRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\CollectionRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CollectionService
{
    protected CollectionRepositoryInterface $collectionRepository;

    public function __construct(CollectionRepositoryInterface $collectionRepository)
    {
        $this->collectionRepository = $collectionRepository;
    }

    public function getCollectionList(array $params): ListAggregate
    {
        $page = !empty($params['page']) ? (int) $params['page'] : 1;
        $limit = !empty($params['limit']) ? (int) $params['limit'] : 20;
        $items = $this->collectionRepository->getCollectionList($page, $limit, $params);
        $total = $this->collectionRepository->getCollectionTotal($params);
        $data = CollectionRepositoryTransformer::getCollectionList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function getCollectionFilter(array $params): ListAggregate
    {
        $items = $this->collectionRepository->getCollectionFilter($params);
        $data = CollectionRepositoryTransformer::getFilter($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createCollection(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $slug = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        if ($this->collectionRepository->getByConditions(['slug' => $slug])) {
            $result->setResultError(message: 'Slug đã tồn tại');
            return $result;
        }
        $now = Carbon::now()->getTimestamp();
        $c = $this->collectionRepository->create([
            'name' => $data['name'],
            'slug' => $slug,
            'brand_id' => BaseTransformer::normalizeId($data['brand_id'] ?? null),
            'description' => $data['description'] ?? null,
            'cover_file_id' => BaseTransformer::normalizeId($data['cover_file_id'] ?? null),
            'banner_file_ids' => BaseTransformer::normalizeListId((array) ($data['banner_file_ids'] ?? [])),
            'launch_date' => isset($data['launch_date']) ? (int) $data['launch_date'] : null,
            'is_wedding' => (bool) ($data['is_wedding'] ?? false),
            'is_new_badge' => (bool) ($data['is_new_badge'] ?? false),
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => $data['status'] ?? ProductCollection::STATUS_DRAFT,
            'seo' => BaseTransformer::normalizeSeo((array) ($data['seo'] ?? [])),
            'created_by' => BaseTransformer::normalizeId((string) Auth::id()),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$c) {
            $result->setResultError(message: 'Thêm mới BST thất bại');
            return $result;
        }
        $result->setResultSuccess(['collection' => CollectionRepositoryTransformer::convertDetail($c)], 'Thêm mới BST thành công!');
        return $result;
    }

    public function updateCollection(ProductCollection $c, array $data): ErrorCodeAggregate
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
            if ($this->collectionRepository->getByConditions(['slug' => $slug])) {
                $result->setMessage('Slug đã tồn tại');
                return $result;
            }
            $updateData['slug'] = $slug;
        }
        if (array_key_exists('brand_id', $data)) {
            $updateData['brand_id'] = BaseTransformer::normalizeId($data['brand_id']);
        }
        if (array_key_exists('cover_file_id', $data)) {
            $updateData['cover_file_id'] = BaseTransformer::normalizeId($data['cover_file_id']);
        }
        if (array_key_exists('banner_file_ids', $data)) {
            $updateData['banner_file_ids'] = BaseTransformer::normalizeListId((array) $data['banner_file_ids']);
        }
        if (array_key_exists('launch_date', $data)) {
            $updateData['launch_date'] = $data['launch_date'] !== null ? (int) $data['launch_date'] : null;
        }
        foreach (['is_wedding', 'is_new_badge'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = (bool) $data[$col];
            }
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (!empty($data['status']) && in_array($data['status'], array_keys(ProductCollection::getAllStatus()), true)) {
            $updateData['status'] = $data['status'];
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
        $ok = $this->collectionRepository->updateByConditions(['_id' => $c->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật BST thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật BST thành công!');
        return $result;
    }

    public function deleteCollection(ProductCollection $c): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->collectionRepository->deleteByConditions(['_id' => $c->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá BST thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá BST thành công!');
        return $result;
    }
}
