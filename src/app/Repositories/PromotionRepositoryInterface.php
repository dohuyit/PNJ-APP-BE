<?php

namespace App\Repositories;

use App\Models\Promotion;
use Illuminate\Support\Collection;

interface PromotionRepositoryInterface
{
    public function getByConditions(array $conditions): ?Promotion;
    public function create(array $data): ?Promotion;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getPromotionList(int $page, int $limit, array $filter = []): Collection;
    public function getPromotionTotal(array $filter = []): int;
    public function getActiveForHomepage(int $nowTs, int $limit = 3): Collection;
}
