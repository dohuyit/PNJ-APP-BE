<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Repositories\WishlistRepositoryInterface;
use App\Services\V1\Commerce\WishlistService;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    protected WishlistService $service;
    protected WishlistRepositoryInterface $repo;

    public function __construct(WishlistService $service, WishlistRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getWishlistList(Request $request)
    {
        $params = $request->validate([
            'page'        => 'nullable|integer|min:1',
            'limit'       => 'nullable|integer|min:1|max:200',
            'customer_id' => 'nullable|string',
            'product_id'  => 'nullable|string',
            'variant_id'  => 'nullable|string',
        ]);
        $result = $this->service->getWishlistList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getWishlistFilter(Request $request)
    {
        $items = $this->repo->getWishlistFilter($request->only(['customer_id', 'product_id', 'variant_id']));
        $data = [];
        foreach ($items as $it) {
            $data[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'customer_id' => BaseTransformer::convertIdToString($it['customer_id'] ?? null),
                'product_id' => BaseTransformer::convertIdToString($it['product_id'] ?? null),
            ];
        }
        return $this->responseSuccess(['items' => $data]);
    }

    public function deleteWishlist(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Mục yêu thích không tồn tại', statusCode: 404);
        $result = $this->service->deleteWishlist($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?Wishlist
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
