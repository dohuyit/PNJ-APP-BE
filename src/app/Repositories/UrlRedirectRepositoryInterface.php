<?php

namespace App\Repositories;

use App\Models\UrlRedirect;
use Illuminate\Support\Collection;

interface UrlRedirectRepositoryInterface
{
    public function getByConditions(array $conditions): ?UrlRedirect;
    public function create(array $data): ?UrlRedirect;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getUrlRedirectList(array $filter = []): Collection;
    public function countUrlRedirectList(array $filter = []): int;
    public function getUrlRedirectStatusCount(array $filter = []): array;
    public function getUrlRedirectFilter(array $filter = []): Collection;
}
