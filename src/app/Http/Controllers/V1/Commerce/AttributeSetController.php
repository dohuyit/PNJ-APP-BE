<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\AttributeSet;
use App\Repositories\AttributeSetRepositoryInterface;
use App\Services\V1\Commerce\AttributeSetService;
use App\Transformer\AttributeSetRepositoryTransformer;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class AttributeSetController extends Controller
{
    protected AttributeSetService $service;
    protected AttributeSetRepositoryInterface $repo;

    public function __construct(AttributeSetService $service, AttributeSetRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getAttributeSetList(Request $request)
    {
        $result = $this->service->getAttributeSetList($request->only('query'));
        return $this->responseSuccess($result->getResult());
    }

    public function getAttributeSetDetail(string $_id)
    {
        $a = $this->getById($_id);
        if (!$a) {
            return $this->responseFail(message: 'Bộ thuộc tính không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['attribute_set' => AttributeSetRepositoryTransformer::convertDetail($a)]);
    }

    public function createAttributeSet(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'attributes' => 'nullable|array',
            'sort' => 'nullable|integer',
        ]);
        $result = $this->service->createAttributeSet($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateAttributeSet(string $_id, Request $request)
    {
        $a = $this->getById($_id);
        if (!$a) {
            return $this->responseFail(message: 'Bộ thuộc tính không tồn tại', statusCode: 404);
        }
        $result = $this->service->updateAttributeSet($a, $request->all());
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteAttributeSet(string $_id)
    {
        $a = $this->getById($_id);
        if (!$a) {
            return $this->responseFail(message: 'Bộ thuộc tính không tồn tại', statusCode: 404);
        }
        $result = $this->service->deleteAttributeSet($a);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?AttributeSet
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
