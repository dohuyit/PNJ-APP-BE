<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\Faq\CreateFaqRequest;
use App\Http\Requests\V1\Commerce\Faq\UpdateFaqRequest;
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

    public function createFaq(CreateFaqRequest $request)
    {
        $data = $request->validated();
        $result = $this->faqService->createFaq($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateFaq(string $_id, UpdateFaqRequest $request)
    {
        $f = $this->getFaqById($_id);
        if (!$f) {
            return $this->responseFail(message: 'FAQ không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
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
