<?php

namespace App\Repositories;

use App\Models\GoldPrice;
use Illuminate\Support\Collection;

interface GoldPriceRepositoryInterface
{
    public function create(array $data): ?GoldPrice;
    public function getCurrentByRegion(string $regionCode): Collection;
    public function getHistory(string $regionCode, string $goldTypeCode, int $fromTs, int $toTs): Collection;
    public function getGoldTypeList(): Collection;
    public function getGoldPriceRegionList(): Collection;
    public function getHistoryForLanding(string $regionCode, int $days): Collection;
}
