<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Wishlist;
use App\Repositories\WishlistRepositoryInterface;
use App\Transformer\WishlistRepositoryTransformer;

class WishlistService
{
    protected WishlistRepositoryInterface $repo;

    public function __construct(WishlistRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getWishlistList(array $params): ListAggregate
    {
        $items = $this->repo->getWishlistList($params);
        $data = WishlistRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $total   = $this->repo->countWishlistList($params);
        $result->setMeta(page: $page, perPage: $perPage, total: $total);
        return $result;
    }

    public function deleteWishlist(Wishlist $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->repo->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá mục yêu thích thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá mục yêu thích thành công!');
        return $result;
    }
}
