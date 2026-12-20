<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\PostAuthor;
use App\Repositories\PostAuthorRepositoryInterface;
use App\Transformer\PostAuthorRepositoryTransformer;
use Carbon\Carbon;

class PostAuthorService
{
    protected PostAuthorRepositoryInterface $repo;

    public function __construct(PostAuthorRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getPostAuthorList(array $params): ListAggregate
    {
        $items = $this->repo->getPostAuthorList($params);
        $data = PostAuthorRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        $result->setStatusCount($this->repo->getPostAuthorStatusCount($params));
        return $result;
    }

    public function createPostAuthor(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = array_merge($data, ['created_at' => $now, 'updated_at' => $now]);
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới tác giả thất bại');
            return $result;
        }
        $result->setResultSuccess(['post_author' => PostAuthorRepositoryTransformer::convertDetail($e)], 'Thêm mới tác giả thành công!');
        return $result;
    }

    public function updatePostAuthor(PostAuthor $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'slug', 'email', 'avatar_file_id', 'bio', 'role', 'status', 'social_links'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = $data[$col];
        }
        if (array_key_exists('sort', $data)) $updateData['sort'] = (int) $data['sort'];
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->repo->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật tác giả thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật tác giả thành công!');
        return $result;
    }

    public function changeStatus(PostAuthor $e, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!$status) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $ok = $this->repo->updateByConditions(
            ['_id' => $e->getId()],
            ['status' => $status, 'updated_at' => Carbon::now()->getTimestamp()]
        );
        if (!$ok) {
            $result->setMessage('Đổi trạng thái thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái thành công!');
        return $result;
    }

    public function deletePostAuthor(PostAuthor $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->repo->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá tác giả thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá tác giả thành công!');
        return $result;
    }
}
