<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\MembershipTier\CreateMembershipTierRequest;
use App\Http\Requests\V1\Commerce\MembershipTier\UpdateMembershipTierRequest;
use App\Models\MembershipTier;
use App\Repositories\MembershipTierRepositoryInterface;
use App\Services\V1\Commerce\MembershipTierService;
use App\Transformer\BaseTransformer;
use App\Transformer\MembershipTierRepositoryTransformer;
use Illuminate\Http\Request;

class MembershipTierController extends Controller
{
    protected MembershipTierService $membershipTierService;
    protected MembershipTierRepositoryInterface $membershipTierRepository;

    public function __construct(MembershipTierService $membershipTierService, MembershipTierRepositoryInterface $membershipTierRepository)
    {
        $this->membershipTierService = $membershipTierService;
        $this->membershipTierRepository = $membershipTierRepository;
    }

    public function getMembershipTierList(Request $request)
    {
        $params = $request->validate([
            'page'  => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
            'code'  => 'nullable|string|max:50',
        ]);
        $result = $this->membershipTierService->getMembershipTierList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getMembershipTierDetail(string $_id)
    {
        $t = $this->getById($_id);
        if (!$t) {
            return $this->responseFail(message: 'Hạng thẻ không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['membership_tier' => MembershipTierRepositoryTransformer::convertDetail($t)]);
    }

    public function createMembershipTier(CreateMembershipTierRequest $request)
    {
        $data = $request->validated();
        $result = $this->membershipTierService->createMembershipTier($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateMembershipTier(string $_id, UpdateMembershipTierRequest $request)
    {
        $t = $this->getById($_id);
        if (!$t) {
            return $this->responseFail(message: 'Hạng thẻ không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
        $result = $this->membershipTierService->updateMembershipTier($t, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function reorderMembershipTiers(Request $request)
    {
        $data = $request->validate([
            'orderedIds'   => 'required|array',
            'orderedIds.*' => 'string',
        ]);
        $result = $this->membershipTierService->reorderMembershipTiers($data['orderedIds']);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteMembershipTier(string $_id)
    {
        $t = $this->getById($_id);
        if (!$t) {
            return $this->responseFail(message: 'Hạng thẻ không tồn tại', statusCode: 404);
        }
        $result = $this->membershipTierService->deleteMembershipTier($t);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?MembershipTier
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->membershipTierRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
