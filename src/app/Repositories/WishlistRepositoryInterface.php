<?php

namespace App\Repositories;

use App\Models\Wishlist;
use Illuminate\Support\Collection;

interface WishlistRepositoryInterface
{
    public function getByConditions(array $conditions): ?Wishlist;
    public function deleteByConditions(array $conditions): int;
    public function getWishlistList(array $filter = []): Collection;
    public function countWishlistList(array $filter = []): int;
    public function getWishlistFilter(array $filter = []): Collection;
}
