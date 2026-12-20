<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Location;
use App\Repositories\LocationRepositoryInterface;
use App\Transformer\LocationRepositoryTransformer;

class LocationService
{
    protected LocationRepositoryInterface $repo;

    public function __construct(LocationRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getProvinces(array $params): ListAggregate
    {
        $params['level'] = Location::LEVEL_PROVINCE;
        return $this->buildList($params);
    }

    /** shortcut: Model is 2-level — no district collection. upgrade when 3-level hierarchy is reintroduced. */
    public function getDistricts(array $params): ListAggregate
    {
        $result = new ListAggregate([]);
        $result->setMeta(page: 1, perPage: 0, total: 0);
        return $result;
    }

    public function getWards(array $params): ListAggregate
    {
        $params['level'] = Location::LEVEL_WARD;
        return $this->buildList($params);
    }

    private function buildList(array $params): ListAggregate
    {
        $items = $this->repo->getLocationList($params);
        $data = LocationRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }
}
