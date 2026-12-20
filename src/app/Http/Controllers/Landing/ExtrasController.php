<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Repositories\CollectionRepositoryInterface;
use App\Repositories\EcardCategoryRepositoryInterface;
use App\Repositories\EcardTemplateRepositoryInterface;
use App\Repositories\GoldPriceRepositoryInterface;
use App\Repositories\MembershipTierRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\CollectionRepositoryTransformer;
use App\Transformer\EcardCategoryRepositoryTransformer;
use App\Transformer\EcardTemplateRepositoryTransformer;
use App\Transformer\MembershipTierRepositoryTransformer;
use Illuminate\Http\Request;

/**
 * Public landing endpoints wrapping admin repositories.
 * Read-only, no auth, active-only filters.
 */
class ExtrasController extends Controller
{
    public function __construct(
        protected EcardTemplateRepositoryInterface $ecardTemplateRepo,
        protected EcardCategoryRepositoryInterface $ecardCategoryRepo,
        protected MembershipTierRepositoryInterface $membershipTierRepo,
        protected CollectionRepositoryInterface $collectionRepo,
        protected GoldPriceRepositoryInterface $goldPriceRepo,
    ) {}

    public function getEcardTemplateListForLanding(Request $request)
    {
        $params = $request->validate([
            'category_id' => 'nullable|string',
            'query' => 'nullable|string|max:200',
        ]);
        $params['status'] = 'active';
        $items = $this->ecardTemplateRepo->getEcardTemplateList($params);
        return $this->responseSuccess(['items' => EcardTemplateRepositoryTransformer::getList($items)]);
    }

    public function getEcardCategoryListForLanding()
    {
        $items = $this->ecardCategoryRepo->getEcardCategoryList(['status' => 'active']);
        return $this->responseSuccess(['items' => EcardCategoryRepositoryTransformer::getList($items)]);
    }

    public function getMembershipTierListForLanding()
    {
        $items = $this->membershipTierRepo->getMembershipTierList([]);
        return $this->responseSuccess(['items' => MembershipTierRepositoryTransformer::getList($items)]);
    }

    public function getCollectionBySlugForLanding(string $slug)
    {
        $e = $this->collectionRepo->getByConditions(['slug' => $slug, 'status' => 'active']);
        if (!$e) {
            return $this->responseFail(message: 'Bộ sưu tập không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['collection' => CollectionRepositoryTransformer::convertDetail($e)]);
    }

    public function getCollectionListForLanding(Request $request)
    {
        $data = $request->validate([
            'slugs' => 'nullable|string|max:500',
            'query' => 'nullable|string|max:200',
        ]);
        $slugs = array_filter(array_map('trim', explode(',', $data['slugs'] ?? '')));
        $filter = ['status' => 'active'];
        if (!empty($data['query'])) $filter['query'] = $data['query'];
        $items = $this->collectionRepo->getCollectionList(1, 100, $filter);
        // shortcut: admin repo doesn't expose a `slug IN [...]` filter; do it in PHP after fetching.
        if (!empty($slugs)) {
            $items = $items->filter(fn($it) => in_array($it['slug'] ?? null, $slugs, true))->values();
        }
        return $this->responseSuccess(['items' => CollectionRepositoryTransformer::getCollectionList($items)]);
    }

    public function getGoldPriceHistoryForLanding(Request $request)
    {
        $data = $request->validate([
            'region_code' => 'nullable|string|max:20',
            'days' => 'nullable|integer|min:1|max:365',
        ]);
        $regionCode = $data['region_code'] ?? 'HCM';
        $days = $data['days'] ?? 30;
        $rows = $this->goldPriceRepo->getHistoryForLanding($regionCode, $days);
        $items = $rows->map(fn($r) => [
            'ts' => isset($r['ts']) ? (int) $r['ts'] : null,
            'day' => $r['_id']['day'] ?? null,
            'gold_type_code' => $r['_id']['gold_type_code'] ?? null,
            'buy' => $r['buy'] ?? 0,
            'sell' => $r['sell'] ?? 0,
        ])->values()->all();
        return $this->responseSuccess(['items' => $items]);
    }

    public function getGoldTypesForLanding()
    {
        $rows = $this->goldPriceRepo->getGoldTypeList();
        $items = $rows->map(fn($r) => [
            'id' => BaseTransformer::convertIdToString($r['_id'] ?? null),
            'code' => $r['code'] ?? null,
            'name' => $r['name'] ?? null,
            'purity' => isset($r['purity']) ? (float) (string) $r['purity'] : null,
            'karat_label' => $r['karat_label'] ?? null,
            'group' => $r['group'] ?? null,
            'buy_only' => (bool) ($r['buy_only'] ?? false),
            'sort' => (int) ($r['sort'] ?? 0),
        ])->values()->all();
        return $this->responseSuccess(['items' => $items]);
    }

    public function getGoldPriceRegionsForLanding()
    {
        $rows = $this->goldPriceRepo->getGoldPriceRegionList();
        $items = $rows->map(fn($r) => [
            'id' => BaseTransformer::convertIdToString($r['_id'] ?? null),
            'code' => $r['code'] ?? null,
            'name' => $r['name'] ?? null,
            'province_codes' => (array) ($r['province_codes'] ?? []),
            'is_default' => (bool) ($r['is_default'] ?? false),
            'sort' => (int) ($r['sort'] ?? 0),
        ])->values()->all();
        return $this->responseSuccess(['items' => $items]);
    }
}
