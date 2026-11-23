<?php

namespace App\Repositories;

use App\Models\Review;
use Illuminate\Support\Collection;

interface ReviewRepositoryInterface
{
    public function getByConditions(array $conditions): ?Review;
    public function create(array $data): ?Review;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function getReviewList(int $page, int $limit, array $filter = []): Collection;
    public function getReviewTotal(array $filter = []): int;
}
