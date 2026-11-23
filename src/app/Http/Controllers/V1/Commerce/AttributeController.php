<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Repositories\AttributeRepositoryInterface;
use App\Services\V1\Commerce\AttributeService;
use App\Transformer\AttributeRepositoryTransformer;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    protected AttributeService $service;
    protected AttributeRepositoryInterface $repo;

    public function __construct(AttributeService $service, AttributeRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getAttributeList(Request $request)
    {
        $result = $this->service->getAttributeList($request->only('query', 'input_type', 'is_filterable'));
        return $this->responseSuccess($result->getResult());
    }

    public function getAttributeDetail(string $_id)
    {
        $a = $this->getById($_id);
        if (!$a) {
            return $this->responseFail(message: 'Thuộc tính không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['attribute' => AttributeRepositoryTransformer::convertDetail($a)]);
    }

    public function createAttribute(Request $request)
    {
        $data = $request->validate([
            'code' => 'nullable|string|max:50',
            'name' => 'required|string|max:200',
            'input_type' => 'nullable|string|in:select,multiselect,number,decimal,text,boolean',
            'unit' => 'nullable|string|max:50',
            'options' => 'nullable|array',
            'is_filterable' => 'nullable|boolean',
            'is_visible_on_detail' => 'nullable|boolean',
            'is_variant_axis' => 'nullable|boolean',
            'filter_display' => 'nullable|string',
            'sort' => 'nullable|integer',
        ]);
        $result = $this->service->createAttribute($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateAttribute(string $_id, Request $request)
    {
        $a = $this->getById($_id);
        if (!$a) {
            return $this->responseFail(message: 'Thuộc tính không tồn tại', statusCode: 404);
        }
        $result = $this->service->updateAttribute($a, $request->all());
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteAttribute(string $_id)
    {
        $a = $this->getById($_id);
        if (!$a) {
            return $this->responseFail(message: 'Thuộc tính không tồn tại', statusCode: 404);
        }
        $result = $this->service->deleteAttribute($a);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?Attribute
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
