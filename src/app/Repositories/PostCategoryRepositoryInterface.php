<?php

namespace App\Repositories;

use App\Models\PostCategory;
use Illuminate\Support\Collection;

interface PostCategoryRepositoryInterface
{
    public function getByConditions(array $conditions): ?PostCategory;
    public function create(array $data): ?PostCategory;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getPostCategoryList(): Collection;
}
