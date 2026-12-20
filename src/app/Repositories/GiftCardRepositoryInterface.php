<?php

namespace App\Repositories;

use App\Models\GiftCard;
use Illuminate\Support\Collection;

interface GiftCardRepositoryInterface
{
    public function getByConditions(array $conditions): ?GiftCard;
    public function create(array $data): ?GiftCard;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getGiftCardList(array $filter = []): Collection;
    public function countGiftCardList(array $filter = []): int;
    public function getGiftCardStatusCount(array $filter = []): array;
    public function getGiftCardFilter(array $filter = []): Collection;
}
