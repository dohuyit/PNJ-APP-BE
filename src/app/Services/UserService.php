<?php

namespace App\Services;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Role;
use App\Models\User;
use App\Repositories\FileRepositoryInterface;
use App\Repositories\RoleRepositoryInterface;
use App\Repositories\UserRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\UserRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserService
{
    protected UserRepositoryInterface $userRepository;
    protected RoleRepositoryInterface $roleRepository;
    protected FileRepositoryInterface $fileRepository;

    public function __construct(
        UserRepositoryInterface $userRepository,
        RoleRepositoryInterface $roleRepository,
        FileRepositoryInterface $fileRepository
    ) {
        $this->userRepository = $userRepository;
        $this->roleRepository = $roleRepository;
        $this->fileRepository = $fileRepository;
    }

    /** Thông tin user đang đăng nhập + vai trò + danh sách quyền "module.action" */
    public function getMe(User $user): DataAggregate
    {
        $result = new DataAggregate();

        $avatar = null;
        $avatarId = $user->getAvatarId();
        if ($avatarId) {
            $avatar = $this->fileRepository->getByConditions(['_id' => $avatarId]);
        }
        $result->setResultSuccess(UserRepositoryTransformer::getUserDetail($user, $user->getRole(), $user->getPermissionCodes(), $avatar));
        return $result;
    }

    public function updateUserProfile(User $user, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();

        $updateData = [];
        $colsNotNull = ['name'];
        $colsNullable = ['phone', 'position', 'bio'];
        foreach ($colsNotNull as $col) {
            if (array_key_exists($col, $data) && $data[$col] !== null && $data[$col] !== '') {
                $updateData[$col] = $data[$col];
            }
        }
        foreach ($colsNullable as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('avatar_id', $data)) {
            $updateData['avatar_id'] = BaseTransformer::normalizeId($data['avatar_id']);
        }
        if (array_key_exists('preferences', $data)) {
            $updateData['preferences'] = array_merge($user->getPreferences(), (array) $data['preferences']);
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();

        $ok = $this->userRepository->updateByConditions(['_id' => $user->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật hồ sơ thất bại, vui lòng thử lại!');
            return $result;
        }
        $result->setResultSuccess('Cập nhật hồ sơ thành công!');
        return $result;
    }

    public function getUserList(array $params): ListAggregate
    {
        $page = !empty($params['page']) && $params['page'] > 0 ? (int) $params['page'] : 1;
        $limit = !empty($params['limit']) && $params['limit'] > 0 ? (int) $params['limit'] : 10;

        $items = $this->userRepository->getUserList($page, $limit, $params);
        $total = $this->userRepository->getUserTotal($params);

        $data = UserRepositoryTransformer::getUserList($items);

        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function getUserStatusCount(array $params): DataAggregate
    {
        $result = new DataAggregate();
        $counts = $this->userRepository->getUserStatusCount($params);

        $data = ['all' => array_sum($counts)];
        foreach (array_keys(User::getAllStatus()) as $status) {
            $data[$status] = $counts[$status] ?? 0;
        }
        $result->setResultSuccess($data);
        return $result;
    }

    public function createAdminUser(array $data): DataAggregate
    {
        $result = new DataAggregate();

        if ($this->userRepository->getByConditions(['email' => $data['email'], 'deleted_at' => null])) {
            $result->setResultError(message: 'Email đã tồn tại');
            return $result;
        }
        // role_ids[] → single primary role_id (schema is single-role). Extra roles stored for forward-compat review.
        $roleIds = BaseTransformer::normalizeListId((array) ($data['role_ids'] ?? []));
        $primaryRoleId = $roleIds[0] ?? null;
        $now = Carbon::now()->getTimestamp();
        $u = $this->userRepository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'] ?? null,
            'status' => User::STATUS_ACTIVE,
            'role_id' => $primaryRoleId,
            'role_ids' => $roleIds,
            'accessible_store_ids' => BaseTransformer::normalizeListId((array) ($data['accessible_store_ids'] ?? [])),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$u) {
            $result->setResultError(message: 'Thêm mới người dùng thất bại');
            return $result;
        }
        $result->setResultSuccess(['user' => ['id' => BaseTransformer::convertIdToString($u->getId())]], 'Thêm mới người dùng thành công!');
        return $result;
    }

    public function updateUser(User $user, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();

        $updateData = [];
        $colsNotNull = ['name'];
        $colsNullable = ['phone', 'position'];
        foreach ($colsNotNull as $col) {
            if (array_key_exists($col, $data) && $data[$col] !== null && $data[$col] !== '') {
                $updateData[$col] = $data[$col];
            }
        }
        foreach ($colsNullable as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }

        if (!empty($data['role_id']) && $data['role_id'] !== (string) $user->getRoleId()) {
            $role = $this->roleRepository->getByConditions(['_id' => BaseTransformer::normalizeId($data['role_id'])]);
            if (!$role) {
                $result->setMessage('Vai trò không tồn tại');
                return $result;
            }
            if ($this->isLastSuperAdmin($user)) {
                $result->setMessage('Hệ thống cần ít nhất 1 Super Admin, không thể đổi vai trò người dùng này');
                return $result;
            }
            $updateData['role_id'] = $role->getId();
        }

        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();

        $ok = $this->userRepository->updateByConditions(['_id' => $user->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật người dùng thất bại, vui lòng thử lại!');
            return $result;
        }
        $result->setResultSuccess('Cập nhật người dùng thành công!');
        return $result;
    }

    public function blockUser(User $user): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();

        if ((string) $user->getId() === (string) Auth::id()) {
            $result->setMessage('Không thể tự khoá tài khoản của chính mình');
            return $result;
        }
        if ($this->isLastSuperAdmin($user)) {
            $result->setMessage('Hệ thống cần ít nhất 1 Super Admin, không thể khoá người dùng này');
            return $result;
        }

        $ok = $this->userRepository->updateByConditions(['_id' => $user->getId()], [
            'status' => User::STATUS_BLOCKED,
            'updated_at' => Carbon::now()->getTimestamp(),
        ]);
        if (!$ok) {
            $result->setMessage('Khoá tài khoản thất bại, vui lòng thử lại!');
            return $result;
        }
        $result->setResultSuccess('Khoá tài khoản thành công!');
        return $result;
    }

    public function unblockUser(User $user): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();

        $ok = $this->userRepository->updateByConditions(['_id' => $user->getId()], [
            'status' => User::STATUS_ACTIVE,
            'updated_at' => Carbon::now()->getTimestamp(),
        ]);
        if (!$ok) {
            $result->setMessage('Mở khoá tài khoản thất bại, vui lòng thử lại!');
            return $result;
        }
        $result->setResultSuccess('Mở khoá tài khoản thành công!');
        return $result;
    }

    public function deleteUser(User $user): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();

        if ((string) $user->getId() === (string) Auth::id()) {
            $result->setMessage('Không thể tự xoá tài khoản của chính mình');
            return $result;
        }
        if ($this->isLastSuperAdmin($user)) {
            $result->setMessage('Hệ thống cần ít nhất 1 Super Admin, không thể xoá người dùng này');
            return $result;
        }

        $now = Carbon::now()->getTimestamp();
        $ok = $this->userRepository->updateByConditions(['_id' => $user->getId()], [
            'deleted_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$ok) {
            $result->setMessage('Xoá người dùng thất bại, vui lòng thử lại!');
            return $result;
        }
        $result->setResultSuccess('Xoá người dùng thành công!');
        return $result;
    }

    /** User đang giữ vai trò super_admin và là Super Admin còn hoạt động cuối cùng */
    private function isLastSuperAdmin(User $user): bool
    {
        $superRole = $this->roleRepository->getByConditions(['key' => Role::KEY_SUPER_ADMIN]);
        if (!$superRole || (string) $user->getRoleId() !== (string) $superRole->getId()) {
            return false;
        }

        $total = $this->userRepository->countByConditions([
            'role_id' => $superRole->getId(),
            'deleted_at' => null,
            'status' => ['$ne' => User::STATUS_BLOCKED],
        ]);
        return $total <= 1;
    }
}
