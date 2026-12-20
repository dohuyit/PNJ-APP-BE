<?php

namespace App\Repositories;

use App\Models\Bank;
use Illuminate\Support\Collection;

interface BankRepositoryInterface
{
    public function getByConditions(array $conditions): ?Bank;
    public function create(array $data): ?Bank;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getBankList(array $filter = []): Collection;
    public function countBankList(array $filter = []): int;
    public function getBankStatusCount(array $filter = []): array;
    public function getBankFilter(array $filter = []): Collection;
}
