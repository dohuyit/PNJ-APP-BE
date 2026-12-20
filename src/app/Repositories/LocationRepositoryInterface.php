<?php

namespace App\Repositories;

use App\Models\Location;
use Illuminate\Support\Collection;

interface LocationRepositoryInterface
{
    public function getByConditions(array $conditions): ?Location;
    public function getLocationList(array $filter = []): Collection;
}
