<?php

namespace App\Http\Controllers\V1\Role;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Role\CreateRoleRequest;
use App\Http\Requests\V1\Role\UpdateRoleRequest;
use App\Repositories\RoleRepositoryInterface;
use App\Models\Role;
use App\Services\V1\Role\RoleService;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    protected RoleService $roleService;
    protected RoleRepositoryInterface $roleRepository;

    public function __construct(
        RoleService $roleService,
        RoleRepositoryInterface $roleRepository
    ) {
        $this->roleService = $roleService;
        $this->roleRepository = $roleRepository;
    }

    public function getRoleList(Request $request)
    {
        $params = $request->only('query');
        $result = $this->roleService->getRoleList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getRoleFilter(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
        ]);
        $rows = $this->roleRepository->getRoleFilter($params);
        $items = [];
        foreach ($rows as $r) {
            $items[] = [
                'id' => BaseTransformer::convertIdToString($r['_id'] ?? null),
                'name' => $r['name'] ?? null,
            ];
        }
        return $this->responseSuccess(['items' => $items]);
    }

    public function getPermissionMatrix()
    {
        $result = $this->roleService->getPermissionMatrix();
        return $this->responseSuccess($result->getData());
    }

    public function createRole(CreateRoleRequest $request)
    {
        $req = $request->only('key', 'name', 'description', 'color', 'icon', 'permissions');
        $result = $this->roleService->createRole($req);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }

        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateRole(string $_id, UpdateRoleRequest $request)
    {
        $req = $request->only('name', 'description', 'color', 'icon', 'permissions');
        $role = $this->getRoleById($_id);
        if (!$role) {
            return $this->responseFail(message: 'Vai trò không tồn tại', statusCode: 404);
        }

        $result = $this->roleService->updateRole($role, $req);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }

        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteRole(string $_id)
    {
        $role = $this->getRoleById($_id);
        if (!$role) {
            return $this->responseFail(message: 'Vai trò không tồn tại', statusCode: 404);
        }

        $result = $this->roleService->deleteRole($role);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }

        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getRoleById(string $_id): ?Role
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->roleRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
