<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Repositories\GoldPriceRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\GoldPriceRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class GoldPriceService
{
    protected GoldPriceRepositoryInterface $goldPriceRepository;

    public function __construct(GoldPriceRepositoryInterface $goldPriceRepository)
    {
        $this->goldPriceRepository = $goldPriceRepository;
    }

    public function getGoldPriceCurrent(string $regionCode): array
    {
        $items = $this->goldPriceRepository->getCurrentByRegion($regionCode);
        return [
            'region_code' => $regionCode,
            'items' => GoldPriceRepositoryTransformer::getCurrentList($items),
        ];
    }

    public function getGoldPriceHistory(string $regionCode, string $goldTypeCode, int $fromTs, int $toTs): array
    {
        $items = $this->goldPriceRepository->getHistory($regionCode, $goldTypeCode, $fromTs, $toTs);
        return [
            'region_code' => $regionCode,
            'gold_type_code' => $goldTypeCode,
            'from_ts' => $fromTs,
            'to_ts' => $toTs,
            'items' => GoldPriceRepositoryTransformer::getHistoryList($items),
        ];
    }

    public function pushGoldPrice(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $g = $this->goldPriceRepository->create([
            'ts' => isset($data['ts']) ? (int) $data['ts'] : Carbon::now()->getTimestamp(),
            'meta' => [
                'region_code' => $data['region_code'],
                'gold_type_code' => $data['gold_type_code'],
            ],
            'buy' => (int) $data['buy'],
            'sell' => (int) $data['sell'],
            'unit' => $data['unit'] ?? 'chi',
            'updated_by' => BaseTransformer::normalizeId((string) Auth::id()),
        ]);
        if (!$g) {
            $result->setResultError(message: 'Cập nhật giá vàng thất bại');
            return $result;
        }
        $result->setResultSuccess([], 'Cập nhật giá vàng thành công!');
        return $result;
    }
}
