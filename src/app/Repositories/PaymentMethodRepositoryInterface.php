<?php

namespace App\Repositories;

use App\Models\PaymentMethod;
use Illuminate\Support\Collection;

interface PaymentMethodRepositoryInterface
{
    public function getByConditions(array $conditions): ?PaymentMethod;
    public function create(array $data): ?PaymentMethod;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getPaymentMethodList(array $filter = []): Collection;
    public function getPaymentMethodFilter(array $filter = []): Collection;
}
