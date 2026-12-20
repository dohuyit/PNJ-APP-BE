<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\HomeSection\CreateHomeSectionRequest;
use App\Http\Requests\V1\Commerce\HomeSection\UpdateHomeSectionRequest;
use App\Models\HomeSection;
use App\Repositories\HomeSectionRepositoryInterface;
use App\Services\V1\Commerce\HomeSectionService;
use App\Transformer\BaseTransformer;
use App\Transformer\HomeSectionRepositoryTransformer;
use Illuminate\Http\Request;

class HomeSectionController extends Controller
{
    protected HomeSectionService $homeSectionService;
    protected HomeSectionRepositoryInterface $homeSectionRepository;

    public function __construct(HomeSectionService $homeSectionService, HomeSectionRepositoryInterface $homeSectionRepository)
    {
        $this->homeSectionService = $homeSectionService;
        $this->homeSectionRepository = $homeSectionRepository;
    }

    public function getHomeSectionList(Request $request)
    {
        $params = $request->validate([
            'page'   => 'nullable|integer|min:1',
            'limit'  => 'nullable|integer|min:1|max:200',
            'query'  => 'nullable|string|max:200',
            'type'   => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->homeSectionService->getHomeSectionList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getHomeSectionDetail(string $_id)
    {
        $s = $this->getById($_id);
        if (!$s) {
            return $this->responseFail(message: 'Khối trang chủ không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['home_section' => HomeSectionRepositoryTransformer::convertDetail($s)]);
    }

    public function createHomeSection(CreateHomeSectionRequest $request)
    {
        $data = $request->validated();
        $result = $this->homeSectionService->createHomeSection($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateHomeSection(string $_id, UpdateHomeSectionRequest $request)
    {
        $s = $this->getById($_id);
        if (!$s) {
            return $this->responseFail(message: 'Khối trang chủ không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
        $result = $this->homeSectionService->updateHomeSection($s, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changeHomeSectionStatus(string $_id, Request $request)
    {
        $s = $this->getById($_id);
        if (!$s) {
            return $this->responseFail(message: 'Khối trang chủ không tồn tại', statusCode: 404);
        }
        $status = (string) $request->input('status', '');
        $result = $this->homeSectionService->changeStatus($s, $status);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function reorderHomeSections(Request $request)
    {
        $data = $request->validate([
            'order'   => 'required|array',
            'order.*' => 'string',
        ]);
        $result = $this->homeSectionService->reorderHomeSections($data['order']);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteHomeSection(string $_id)
    {
        $s = $this->getById($_id);
        if (!$s) {
            return $this->responseFail(message: 'Khối trang chủ không tồn tại', statusCode: 404);
        }
        $result = $this->homeSectionService->deleteHomeSection($s);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?HomeSection
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->homeSectionRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
