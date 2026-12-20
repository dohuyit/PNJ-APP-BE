<?php

namespace App\Repositories;

use App\Models\LoyaltyTransaction;
use Illuminate\Support\Collection;

interface LoyaltyTransactionRepositoryInterface
{
    public function getByConditions(array $conditions): ?LoyaltyTransaction;
    public function create(array $data): ?LoyaltyTransaction;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function getLoyaltyTransactionList(array $filter = []): Collection;
    public function getLoyaltyTransactionStatusCount(array $filter = []): array;
    public function getLoyaltyTransactionFilter(array $filter = []): Collection;
    public function getLatestBalance(\MongoDB\BSON\ObjectId $customerId): int;
}
