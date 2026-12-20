<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\ListAggregate;
use App\Repositories\ActivityLogRepositoryInterface;
use App\Transformer\ActivityLogRepositoryTransformer;

class ActivityLogService
{
    protected ActivityLogRepositoryInterface $repo;

    public function __construct(ActivityLogRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getActivityLogList(array $params): ListAggregate
    {
        $items = $this->repo->getActivityLogList($params);
        $data = ActivityLogRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }
}
