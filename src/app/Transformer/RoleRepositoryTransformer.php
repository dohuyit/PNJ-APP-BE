<?php

namespace App\Transformer;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Support\Collection;

class RoleRepositoryTransformer
{
    public static function getRoleList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $permissions = self::convertPermissions((array) ($item['permissions'] ?? []));
            $result[] = [
                'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
                'key' => $item['key'] ?? null,
                'name' => $item['name'] ?? null,
                'description' => $item['description'] ?? null,
                'color' => $item['color'] ?? null,
                'icon' => $item['icon'] ?? null,
                'locked' => (bool) ($item['locked'] ?? false),
                'permissions' => $permissions,
                'permission_count' => array_sum(array_map(fn($p) => count($p['actions']), $permissions)),
                'user_count' => (int) ($item['user_count'] ?? 0),
                'created_at' => $item['created_at'] ?? null,
                'updated_at' => $item['updated_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Role $role): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($role->getId()),
            'key' => $role->getRoleKey(),
            'name' => $role->getName(),
            'description' => $role->getDescription(),
            'color' => $role->getColor(),
            'icon' => $role->getIcon(),
            'locked' => $role->getLocked(),
            'permissions' => self::convertPermissions($role->getPermissions()),
        ];
    }

    /** Ma trận quyền cho UI: nhóm sidebar → module → action hợp lệ của module */
    public static function getPermissionMatrix(): array
    {
        $modules = Permission::getDefaultModules();
        $byGroup = [];
        foreach ($modules as $module) {
            $byGroup[$module['group']][] = $module;
        }
        $actions = [];
        foreach (Permission::getAllAction() as $key => $name) {
            $actions[] = ['key' => $key, 'name' => $name];
        }
        return [
            'groups' => Permission::getAllGroup(),
            'actions' => $actions,
            'modules' => $modules,
            'by_group' => $byGroup,
        ];
    }

    private static function convertPermissions(array $permissions): array
    {
        $result = [];
        foreach ($permissions as $permission) {
            $permission = (array) $permission;
            $result[] = [
                'module' => $permission['module'] ?? '',
                'actions' => array_values((array) ($permission['actions'] ?? [])),
            ];
        }
        return $result;
    }
}
