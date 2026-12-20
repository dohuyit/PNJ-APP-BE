<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Wishlist;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class WishlistRepository extends BaseRepository implements WishlistRepositoryInterface
{
    public function getByConditions(array $conditions): ?Wishlist
    {
        return Wishlist::where($conditions)->first();
    }

    public function deleteByConditions(array $conditions): int
    {
        return Wishlist::where($conditions)->delete();
    }

    public function getWishlistList(array $filter = []): Collection
    {
        $match = $this->buildMatch($filter);
        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('wishlists')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function countWishlistList(array $filter = []): int
    {
        $match = $this->buildMatch($filter);
        $pipeline = [
            ['$match' => (object) $match],
            ['$count' => 'total'],
        ];
        $rows = collect(DB::table('wishlists')->raw(fn($c) => $c->aggregate($pipeline)));
        return (int) ($rows->first()['total'] ?? 0);
    }

    public function getWishlistFilter(array $filter = []): Collection
    {
        // shortcut: returns ids of recent wishlist rows; upgrade when FE needs grouped-by-product counts.
        $match = $this->buildMatch($filter);
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'customer_id' => 1, 'product_id' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('wishlists')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    private function buildMatch(array $filter): array
    {
        $match = [];
        if (!empty($filter['customer_id']) && MongoDBHelper::isObjectIdValid($filter['customer_id'])) {
            $match['customer_id'] = BaseTransformer::normalizeId($filter['customer_id']);
        }
        if (!empty($filter['product_id']) && MongoDBHelper::isObjectIdValid($filter['product_id'])) {
            $match['product_id'] = BaseTransformer::normalizeId($filter['product_id']);
        }
        if (!empty($filter['variant_id']) && MongoDBHelper::isObjectIdValid($filter['variant_id'])) {
            $match['variant_id'] = BaseTransformer::normalizeId($filter['variant_id']);
        }
        return $match;
    }
}
