<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\ListAggregate;
use App\Repositories\CouponUsageRepositoryInterface;
use App\Transformer\CouponUsageRepositoryTransformer;

class CouponUsageService
{
    protected CouponUsageRepositoryInterface $repo;

    public function __construct(CouponUsageRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getCouponUsageList(array $params): ListAggregate
    {
        $items = $this->repo->getCouponUsageList($params);
        $data = CouponUsageRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $total   = $this->repo->countCouponUsageList($params);
        $result->setMeta(page: $page, perPage: $perPage, total: $total);
        return $result;
    }
}
