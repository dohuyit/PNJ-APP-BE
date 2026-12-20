<?php

namespace App\Repositories;

use App\Models\PaymentTransaction;
use Illuminate\Support\Collection;

interface PaymentTransactionRepositoryInterface
{
    public function getByConditions(array $conditions): ?PaymentTransaction;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function getPaymentTransactionList(array $filter = []): Collection;
    public function getPaymentTransactionStatusCount(array $filter = []): array;
    public function getPaymentTransactionFilter(array $filter = []): Collection;
}
