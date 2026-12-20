<?php

namespace App\Repositories;

use App\Models\Document;
use Illuminate\Support\Collection;

interface DocumentRepositoryInterface
{
    public function getByConditions(array $conditions): ?Document;
    public function create(array $data): ?Document;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getDocumentList(array $filter = []): Collection;
    public function countDocumentList(array $filter = []): int;
    public function getDocumentFilter(array $filter = []): Collection;
}
