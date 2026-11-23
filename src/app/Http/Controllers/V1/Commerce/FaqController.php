<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Repositories\FaqRepositoryInterface;
use App\Services\V1\Commerce\FaqService;
use App\Transformer\BaseTransformer;
use App\Transformer\FaqRepositoryTransformer;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    protected FaqService $faqService;
    protected FaqRepositoryInterface $faqRepository;

    public function __construct(FaqService $faqService, FaqRepositoryInterface $faqRepository)
    {
        $this->faqService = $faqService;
        $this->faqRepository = $faqRepository;
    }

    public function getFaqList(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
            'group' => 'nullable|string|max:50',
            'status' => 'nullable|string',
        ]);
        $result = $this->faqService->getFaqList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getFaqDetail(string $_id)
    {
        $f = $this->getFaqById($_id);
        if (!$f) {
            return $this->responseFail(message: 'FAQ không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['faq' => FaqRepositoryTransformer::convertDetail($f)]);
    }

    public function createFaq(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:500',
            'answer_html' => 'required|string',
            'group' => 'nullable|string|max:50',
            'category_ids' => 'nullable|array',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string',
        ]);
        $result = $this->faqService->createFaq($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateFaq(string $_id, Request $request)
    {
        $f = $this->getFaqById($_id);
        if (!$f) {
            return $this->responseFail(message: 'FAQ không tồn tại', statusCode: 404);
        }
        $data = $request->validate([
            'question' => 'nullable|string|max:500',
            'answer_html' => 'nullable|string',
            'group' => 'nullable|string|max:50',
            'category_ids' => 'nullable|array',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string',
        ]);
        $result = $this->faqService->updateFaq($f, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteFaq(string $_id)
    {
        $f = $this->getFaqById($_id);
        if (!$f) {
            return $this->responseFail(message: 'FAQ không tồn tại', statusCode: 404);
        }
        $result = $this->faqService->deleteFaq($f);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getFaqById(string $_id): ?Faq
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->faqRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
