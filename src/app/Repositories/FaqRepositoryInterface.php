<?php

namespace App\Repositories;

use App\Models\Faq;
use Illuminate\Support\Collection;

interface FaqRepositoryInterface
{
    public function getByConditions(array $conditions): ?Faq;
    public function create(array $data): ?Faq;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getFaqList(array $filter = []): Collection;
    public function getPublicFaqGrouped(?string $query = null): Collection;
}
