<?php

namespace App\Repositories;

use App\Models\EmailMarketingAudience;
use Illuminate\Support\Collection;

interface EmailMarketingAudienceRepositoryInterface
{
    public function getByConditions(array $conditions): ?EmailMarketingAudience;
    public function create(array $data): ?EmailMarketingAudience;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getEmailMarketingAudienceList(array $filter = []): Collection;
}
