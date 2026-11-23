<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\ObjectId;

class MediaRepository extends BaseRepository implements MediaRepositoryInterface
{
    public function getMediaList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $pipeline = [
            ['$match' => (object) $this->buildMatch($filter)],
            ['$sort' => ['created_at' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];
        return collect(DB::table('files')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getMediaTotal(array $filter = []): int
    {
        $pipeline = [['$match' => (object) $this->buildMatch($filter)], ['$count' => 'total']];
        $result = collect(DB::table('files')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) (is_array($result) ? ($result['total'] ?? 0) : ($result->total ?? 0));
    }

    public function getFolderList(): Collection
    {
        $pipeline = [
            ['$group' => ['_id' => '$folder', 'file_count' => ['$sum' => 1]]],
            ['$sort' => ['_id' => 1]],
        ];
        return collect(DB::table('files')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function deleteMediaById(ObjectId $id): int
    {
        return DB::table('files')->where('_id', $id)->delete();
    }

    private function buildMatch(array $filter): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['original_name' => $regex]];
        }
        if (!empty($filter['folder'])) {
            $match['folder'] = (string) $filter['folder'];
        }
        if (!empty($filter['kind'])) {
            $match['kind'] = (string) $filter['kind'];
        }
        return $match;
    }
}
