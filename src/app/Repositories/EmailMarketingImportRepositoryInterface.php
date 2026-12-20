<?php

namespace App\Repositories;

use App\Models\EmailMarketingImport;
use Illuminate\Support\Collection;

interface EmailMarketingImportRepositoryInterface
{
    public function getByConditions(array $conditions): ?EmailMarketingImport;
    public function create(array $data): ?EmailMarketingImport;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getEmailMarketingImportList(array $filter = []): Collection;
}
