<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use MongoDB\BSON\ObjectId;

interface MediaRepositoryInterface
{
    public function getMediaList(int $page, int $limit, array $filter = []): Collection;
    public function getMediaTotal(array $filter = []): int;
    public function getFolderList(): Collection;
    public function deleteMediaById(ObjectId $id): int;
}
