<?php

namespace App\Repositories;

use App\Models\EmailMarketingUnsubscribe;
use Illuminate\Support\Collection;

interface EmailMarketingUnsubscribeRepositoryInterface
{
    public function getByConditions(array $conditions): ?EmailMarketingUnsubscribe;
    public function create(array $data): ?EmailMarketingUnsubscribe;
    public function deleteByConditions(array $conditions): int;
    public function getEmailMarketingUnsubscribeList(array $filter = []): Collection;
    public function getEmailMarketingUnsubscribeFilter(array $filter = []): Collection;
    public function getEmailMarketingUnsubscribeSummary(): array;
}
