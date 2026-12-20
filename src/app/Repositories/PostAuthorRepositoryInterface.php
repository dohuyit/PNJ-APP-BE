<?php

namespace App\Repositories;

use App\Models\PostAuthor;
use Illuminate\Support\Collection;

interface PostAuthorRepositoryInterface
{
    public function getByConditions(array $conditions): ?PostAuthor;
    public function create(array $data): ?PostAuthor;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getPostAuthorList(array $filter = []): Collection;
    public function getPostAuthorStatusCount(array $filter = []): array;
    public function getPostAuthorFilter(array $filter = []): Collection;
}
