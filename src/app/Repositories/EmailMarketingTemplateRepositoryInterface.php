<?php

namespace App\Repositories;

use App\Models\EmailMarketingTemplate;
use Illuminate\Support\Collection;

interface EmailMarketingTemplateRepositoryInterface
{
    public function getByConditions(array $conditions): ?EmailMarketingTemplate;
    public function create(array $data): ?EmailMarketingTemplate;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getEmailMarketingTemplateList(array $filter = []): Collection;
    public function getEmailMarketingTemplateFilter(array $filter = []): Collection;
}
