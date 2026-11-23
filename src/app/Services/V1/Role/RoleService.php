<?php

namespace App\Services\V1\Role;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Repositories\RoleRepositoryInterface;
use App\Repositories\UserRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\RoleRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RoleService
{
    protected RoleRepositoryInterface $roleRepository;
    protected UserRepositoryInterface $userRepository;

    public function __construct(
        RoleRepositoryInterface $roleRepository,
        UserRepositoryInterface $userRepository
    ) {
        $this->roleRepository = $roleRepository;
        $this->userRepository = $userRepository;
    }

    public function getRoleList(array $params): ListAggregate
    {
        $this->ensureDefaultRoles();
        $items = $this->roleRepository->getRoleList($params);
        $data = RoleRepositoryTransformer::getRoleList($items);

        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function getPermissionMatrix(): DataAggregate
    {
        $this->ensureDefaultRoles();
        $result = new DataAggregate();
        $result->setResultSuccess(RoleRepositoryTransformer::getPermissionMatrix());
        return $result;
    }

    /** Tự tạo 4 vai trò mặc định (super_admin, admin, staff, viewer) nếu chưa có + gán super_admin cho các email trong hằng SUPER_ADMIN_EMAILS. Idempotent — gọi nhiều lần không nhân bản dữ liệu. */
    public function ensureDefaultRoles(): void
    {
        $now = Carbon::now()->getTimestamp();
        foreach ($this->getDefaultRoles() as $key => $data) {
            if ($this->roleRepository->getByConditions(['key' => $key])) {
                continue;
            }
            $this->roleRepository->create(array_merge($data, [
                'key' => $key,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
        $this->assignSuperAdminByEmail();
    }

    /** 4 vai trò mặc định (theo UI Bảo mật & phân quyền, đã gộp editor + sales → staff). */
    private function getDefaultRoles(): array
    {
        $allModules = array_keys(Permission::getAllModule());

        return [
            Role::KEY_SUPER_ADMIN => [
                'name' => 'Super Admin',
                'description' => 'Toàn quyền hệ thống, quản lý người dùng & phân quyền. Không thể chỉnh.',
                'color' => Role::COLOR_RED,
                'icon' => 'i-workspace-premium',
                'locked' => true,
                'permissions' => $this->buildPermissions($allModules),
            ],
            Role::KEY_ADMIN => [
                'name' => 'Quản trị viên',
                'description' => 'Quản lý nội dung, khách hàng, cài đặt. Không được thêm/xoá người dùng.',
                'color' => Role::COLOR_BLUE,
                'icon' => 'i-verified',
                'locked' => false,
                'permissions' => array_merge(
                    $this->buildPermissions(array_diff($allModules, [Permission::MODULE_SECURITY])),
                    $this->buildPermissions([Permission::MODULE_SECURITY], [Permission::ACTION_VIEW, Permission::ACTION_EDIT])
                ),
            ],
            Role::KEY_STAFF => [
                'name' => 'Nhân viên',
                'description' => 'Xử lý yêu cầu tư vấn, biên tập bài viết & nội dung landing.',
                'color' => Role::COLOR_GREEN,
                'icon' => 'i-description',
                'locked' => false,
                'permissions' => array_merge(
                    $this->buildPermissions([Permission::MODULE_OVERVIEW], [Permission::ACTION_VIEW]),
                    $this->buildPermissions([
                        Permission::MODULE_LEADS, Permission::MODULE_EMAIL, Permission::MODULE_CONTENT,
                        Permission::MODULE_COLLECTIONS, Permission::MODULE_CALENDAR, Permission::MODULE_SITECONTENT,
                        Permission::MODULE_CATALOG, Permission::MODULE_CAMPAIGNS, Permission::MODULE_PLATFORM_UPDATES,
                    ], [Permission::ACTION_VIEW, Permission::ACTION_CREATE, Permission::ACTION_EDIT, Permission::ACTION_EXPORT])
                ),
            ],
            Role::KEY_VIEWER => [
                'name' => 'Chỉ xem',
                'description' => 'Xem báo cáo & dữ liệu, không chỉnh sửa.',
                'color' => Role::COLOR_GREY,
                'icon' => 'i-visibility',
                'locked' => false,
                'permissions' => $this->buildPermissions(
                    array_diff($allModules, [Permission::MODULE_SECURITY]),
                    [Permission::ACTION_VIEW]
                ),
            ],
        ];
    }

    /** [{module, actions}] — actions = giao của $onlyActions với action hợp lệ của module (null = toàn bộ action của module) */
    private function buildPermissions(array $modules, ?array $onlyActions = null): array
    {
        $permissions = [];
        foreach ($modules as $module) {
            $moduleActions = Permission::getModuleActions($module);
            $actions = $onlyActions === null ? $moduleActions : array_values(array_intersect($moduleActions, $onlyActions));
            if (!empty($actions)) {
                $permissions[] = ['module' => $module, 'actions' => $actions];
            }
        }
        return $permissions;
    }

    /** Gán role super_admin cho user có email nằm trong hằng SUPER_ADMIN_EMAILS. User phải đã tồn tại (đã login SSO lần đầu) mới update được. */
    private function assignSuperAdminByEmail(): void
    {
        $superRole = $this->roleRepository->getByConditions(['key' => Role::KEY_SUPER_ADMIN]);
        if (!$superRole) {
            return;
        }
        foreach (Role::SUPER_ADMIN_EMAILS as $email) {
            $this->userRepository->updateByConditions(
                ['email' => mb_strtolower($email)],
                ['role_id' => $superRole->getId()]
            );
        }
    }

    public function createRole(array $data): DataAggregate
    {
        $result = new DataAggregate();

        $key = !empty($data['key']) ? Str::slug($data['key'], '_') : Str::slug($data['name'], '_');
        if ($this->roleRepository->getByConditions(['key' => $key])) {
            $result->setResultError(message: 'Mã vai trò đã tồn tại, vui lòng chọn tên khác');
            return $result;
        }

        $now = Carbon::now()->getTimestamp();
        $role = $this->roleRepository->create([
            'key' => $key,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? null,
            'icon' => $data['icon'] ?? null,
            'locked' => false,
            'permissions' => self::normalizePermissions($data['permissions'] ?? []),
            'creator_id' => BaseTransformer::normalizeId((string) Auth::id()),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$role) {
            $result->setResultError(message: 'Thêm mới vai trò thất bại, vui lòng thử lại!');
            return $result;
        }

        $result->setResultSuccess(['role' => RoleRepositoryTransformer::convertDetail($role)], 'Thêm mới vai trò thành công!');
        return $result;
    }

    public function updateRole(Role $role, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();

        if ($role->getLocked()) {
            $result->setMessage('Vai trò hệ thống không thể chỉnh sửa');
            return $result;
        }

        $updateData = [];
        $colsNotNull = ['name'];
        $colsNullable = ['description', 'color', 'icon'];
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
        if (array_key_exists('permissions', $data)) {
            $updateData['permissions'] = self::normalizePermissions($data['permissions'] ?? []);
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['last_change_id'] = BaseTransformer::normalizeId((string) Auth::id());
        $updateData['updated_at'] = Carbon::now()->getTimestamp();

        $ok = $this->roleRepository->updateByConditions(['_id' => $role->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật vai trò thất bại, vui lòng thử lại!');
            return $result;
        }
        $result->setResultSuccess('Cập nhật vai trò thành công!');
        return $result;
    }

    public function deleteRole(Role $role): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();

        if ($role->getLocked()) {
            $result->setMessage('Vai trò hệ thống không thể xoá');
            return $result;
        }
        if ($this->userRepository->countByConditions(['role_id' => $role->getId(), 'deleted_at' => null]) > 0) {
            $result->setMessage('Vai trò đang được gán cho người dùng, không thể xoá!');
            return $result;
        }

        $ok = $this->roleRepository->deleteByConditions(['_id' => $role->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá vai trò thất bại, vui lòng thử lại!');
            return $result;
        }
        $result->setResultSuccess('Xoá vai trò thành công!');
        return $result;
    }

    /** Chỉ giữ module / action hợp lệ theo Permission::getDefaultModules(), bỏ trùng, bỏ module không có action */
    public static function normalizePermissions(array $permissions): array
    {
        $result = [];
        foreach ($permissions as $permission) {
            $module = (string) ($permission['module'] ?? '');
            $moduleActions = Permission::getModuleActions($module);
            $validActions = array_values(array_intersect($moduleActions, (array) ($permission['actions'] ?? [])));
            if (empty($validActions)) {
                continue;
            }
            $result[$module] = ['module' => $module, 'actions' => $validActions];
        }
        return array_values($result);
    }
}
