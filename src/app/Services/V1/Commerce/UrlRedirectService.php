<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\UrlRedirect;
use App\Repositories\UrlRedirectRepositoryInterface;
use App\Transformer\UrlRedirectRepositoryTransformer;
use Carbon\Carbon;

class UrlRedirectService
{
    protected UrlRedirectRepositoryInterface $urlRedirectRepository;

    public function __construct(UrlRedirectRepositoryInterface $urlRedirectRepository)
    {
        $this->urlRedirectRepository = $urlRedirectRepository;
    }

    public function getUrlRedirectList(array $params): ListAggregate
    {
        $items = $this->urlRedirectRepository->getUrlRedirectList($params);
        $data = UrlRedirectRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $total = $this->urlRedirectRepository->countUrlRedirectList($params);
        $result->setMeta(page: $page, perPage: $perPage, total: $total);
        $result->setStatusCount($this->urlRedirectRepository->getUrlRedirectStatusCount($params));
        return $result;
    }

    public function getUrlRedirectFilter(array $params): ListAggregate
    {
        $items = $this->urlRedirectRepository->getUrlRedirectFilter($params);
        $data = UrlRedirectRepositoryTransformer::getFilter($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createUrlRedirect(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        // FE sends status 'active'|'inactive'; Model uses is_active bool.
        $isActive = array_key_exists('is_active', $data)
            ? (bool) $data['is_active']
            : (($data['status'] ?? 'active') === 'active');
        $u = $this->urlRedirectRepository->create([
            'from_path' => $data['from_path'],
            'to_path' => $data['to_path'],
            'code' => in_array((int) ($data['code'] ?? 301), [301, 302, 307, 308], true) ? (int) $data['code'] : 301,
            'hit_count' => 0,
            'is_active' => $isActive,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$u) {
            $result->setResultError(message: 'Thêm mới chuyển hướng thất bại');
            return $result;
        }
        $result->setResultSuccess(['urlRedirect' => UrlRedirectRepositoryTransformer::convertDetail($u)], 'Thêm mới chuyển hướng thành công!');
        return $result;
    }

    public function updateUrlRedirect(UrlRedirect $u, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['from_path', 'to_path'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('code', $data)) {
            $updateData['code'] = in_array((int) $data['code'], [301, 302, 307, 308], true) ? (int) $data['code'] : 301;
        }
        if (array_key_exists('is_active', $data)) {
            $updateData['is_active'] = (bool) $data['is_active'];
        } elseif (array_key_exists('status', $data)) {
            $updateData['is_active'] = $data['status'] === 'active';
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->urlRedirectRepository->updateByConditions(['_id' => $u->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật chuyển hướng thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật chuyển hướng thành công!');
        return $result;
    }

    public function changeStatus(UrlRedirect $u, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!$status) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $ok = $this->urlRedirectRepository->updateByConditions(
            ['_id' => $u->getId()],
            ['is_active' => $status === 'active', 'updated_at' => Carbon::now()->getTimestamp()]
        );
        if (!$ok) {
            $result->setMessage('Đổi trạng thái thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái thành công!');
        return $result;
    }

    public function deleteUrlRedirect(UrlRedirect $u): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->urlRedirectRepository->deleteByConditions(['_id' => $u->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá chuyển hướng thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá chuyển hướng thành công!');
        return $result;
    }
}
