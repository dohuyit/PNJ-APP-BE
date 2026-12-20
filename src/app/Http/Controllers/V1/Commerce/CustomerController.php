<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\Customer\UpdateCustomerRequest;
use App\Models\Customer;
use App\Repositories\CustomerRepositoryInterface;
use App\Services\V1\Commerce\CustomerService;
use App\Transformer\BaseTransformer;
use App\Transformer\CustomerRepositoryTransformer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    protected CustomerService $service;
    protected CustomerRepositoryInterface $repo;

    public function __construct(CustomerService $service, CustomerRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getCustomerList(Request $request)
    {
        $params = $request->only('page', 'limit', 'query', 'status', 'source', 'tier_code', 'tag', 'created_from', 'created_to', 'sort_by', 'sort_dir');
        $result = $this->service->getCustomerList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getCustomerStatusCount(Request $request)
    {
        $result = $this->service->getCustomerStatusCount($request->only('query'));
        return $this->responseSuccess($result->getData());
    }

    public function getCustomerDetail(string $_id)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Khách hàng không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['customer' => CustomerRepositoryTransformer::convertDetail($c)]);
    }

    public function updateCustomer(string $_id, UpdateCustomerRequest $request)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Khách hàng không tồn tại', statusCode: 404);
        }
        $result = $this->service->updateCustomer($c, $request->validated());
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changeCustomerStatus(string $_id, Request $request)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Khách hàng không tồn tại', statusCode: 404);
        }
        $result = $this->service->changeStatus($c, (string) $request->input('status', ''));
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteCustomer(string $_id)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Khách hàng không tồn tại', statusCode: 404);
        }
        $result = $this->service->deleteCustomer($c);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?Customer
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id), 'deleted_at' => null]);
    }
}
