<?php

namespace App\Http\Controllers\V1\User;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\User\UpdateUserProfileRequest;
use App\Http\Requests\V1\User\UpdateUserRequest;
use App\Models\User;
use App\Repositories\UserRepositoryInterface;
use App\Services\UserService;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    protected UserService $userService;
    protected UserRepositoryInterface $userRepository;

    public function __construct(
        UserService $userService,
        UserRepositoryInterface $userRepository
    ) {
        $this->userService = $userService;
        $this->userRepository = $userRepository;
    }

    public function getMe()
    {
        $result = $this->userService->getMe(Auth::user());
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData());
    }

    public function updateUserProfile(UpdateUserProfileRequest $request)
    {
        $req = $request->only('name', 'phone', 'position', 'bio', 'avatar_id', 'preferences');
        $result = $this->userService->updateUserProfile(Auth::user(), $req);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function getUserList(Request $request)
    {
        $params = $request->only('page', 'limit', 'query', 'status', 'role_id', 'sort_by', 'sort_dir');
        $result = $this->userService->getUserList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getUserStatusCount(Request $request)
    {
        $params = $request->only('query', 'role_id');
        $result = $this->userService->getUserStatusCount($params);
        return $this->responseSuccess($result->getData());
    }

    public function createAdminUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'email' => 'required|email|max:200',
            'phone' => 'nullable|string|max:50',
            'role_ids' => 'nullable|array',
            'role_ids.*' => 'string',
            'accessible_store_ids' => 'nullable|array',
            'accessible_store_ids.*' => 'string',
            'password' => 'required|string|min:8',
        ]);
        $result = $this->userService->createAdminUser($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateUser(string $_id, UpdateUserRequest $request)
    {
        $req = $request->only('name', 'phone', 'position', 'role_id');
        $user = $this->getUserById($_id);
        if (!$user) {
            return $this->responseFail(message: 'Người dùng không tồn tại', statusCode: 404);
        }

        $result = $this->userService->updateUser($user, $req);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function blockUser(string $_id)
    {
        $user = $this->getUserById($_id);
        if (!$user) {
            return $this->responseFail(message: 'Người dùng không tồn tại', statusCode: 404);
        }

        $result = $this->userService->blockUser($user);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function unblockUser(string $_id)
    {
        $user = $this->getUserById($_id);
        if (!$user) {
            return $this->responseFail(message: 'Người dùng không tồn tại', statusCode: 404);
        }

        $result = $this->userService->unblockUser($user);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteUserById(string $_id)
    {
        $user = $this->getUserById($_id);
        if (!$user) {
            return $this->responseFail(message: 'Người dùng không tồn tại', statusCode: 404);
        }

        $result = $this->userService->deleteUser($user);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getUserById(string $_id): ?User
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->userRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id), 'deleted_at' => null]);
    }
}
