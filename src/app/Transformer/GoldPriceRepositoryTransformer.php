<?php

namespace App\Transformer;

use Illuminate\Support\Collection;

class GoldPriceRepositoryTransformer
{
    public static function getCurrentList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'gold_type_code' => $it['_id'] ?? null,
                'buy' => (int) ($it['buy'] ?? 0),
                'sell' => (int) ($it['sell'] ?? 0),
                'unit' => $it['unit'] ?? 'chi',
                'ts' => $it['ts'] ?? null,
            ];
        }
        return $result;
    }

    public static function getHistoryList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'date' => $it['_id'] ?? null,
                'buy' => (int) ($it['buy'] ?? 0),
                'sell' => (int) ($it['sell'] ?? 0),
            ];
        }
        return $result;
    }
}
