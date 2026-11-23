<?php

namespace App\Transformer;

use App\Models\Banner;
use Illuminate\Support\Collection;

class BannerRepositoryTransformer
{
    public static function getBannerList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $imgD = $it['image_desktop'] ?? null;
            $imgM = $it['image_mobile'] ?? null;
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'position' => $it['position'] ?? null,
                'title' => $it['title'] ?? null,
                'link_url' => $it['link_url'] ?? null,
                'image_desktop' => $imgD ? ['id' => BaseTransformer::convertIdToString($imgD['_id'] ?? null), 'url' => $imgD['url'] ?? null] : null,
                'image_mobile' => $imgM ? ['id' => BaseTransformer::convertIdToString($imgM['_id'] ?? null), 'url' => $imgM['url'] ?? null] : null,
                'target_ids' => $it['target_ids'] ?? [],
                'region_codes' => $it['region_codes'] ?? [],
                'sort' => (int) ($it['sort'] ?? 0),
                'start_at' => $it['start_at'] ?? null,
                'end_at' => $it['end_at'] ?? null,
                'status' => $it['status'] ?? null,
                'click_count' => (int) ($it['click_count'] ?? 0),
            ];
        }
        return $result;
    }

    public static function convertDetail(Banner $b): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($b->getId()),
            'position' => $b->getPosition(),
            'title' => $b->getTitle(),
            'image_desktop_file_id' => BaseTransformer::convertIdToString($b->image_desktop_file_id ?? null),
            'image_mobile_file_id' => BaseTransformer::convertIdToString($b->image_mobile_file_id ?? null),
            'link_url' => $b->link_url ?? null,
            'target_ids' => $b->target_ids ?? [],
            'region_codes' => $b->region_codes ?? [],
            'sort' => (int) ($b->sort ?? 0),
            'start_at' => $b->start_at ?? null,
            'end_at' => $b->end_at ?? null,
            'status' => $b->status ?? null,
            'click_count' => (int) ($b->click_count ?? 0),
        ];
    }
}
