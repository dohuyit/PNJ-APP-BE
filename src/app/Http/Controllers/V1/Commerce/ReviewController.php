<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Services\V1\Commerce\ReviewService;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    protected ReviewService $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function getReviewList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:100',
            'status' => 'nullable|string',
            'product_id' => 'nullable|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'has_media' => 'nullable|boolean',
        ]);
        $page = (int) ($params['page'] ?? 1);
        $limit = (int) ($params['limit'] ?? 20);
        $filter = array_intersect_key($params, array_flip(['status', 'product_id', 'rating', 'has_media']));
        $result = $this->reviewService->getReviewList($page, $limit, $filter);
        return $this->responseSuccess($result->getResult());
    }

    public function changeReviewStatus(string $_id, Request $request)
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return $this->responseFail(message: 'ID không hợp lệ');
        }
        $data = $request->validate(['status' => 'required|string']);
        $result = $this->reviewService->changeReviewStatus(BaseTransformer::normalizeId($_id), $data['status']);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function replyReview(string $_id, Request $request)
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return $this->responseFail(message: 'ID không hợp lệ');
        }
        $data = $request->validate(['content' => 'required|string|max:2000']);
        $result = $this->reviewService->replyReview(BaseTransformer::normalizeId($_id), $data['content']);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }
}
