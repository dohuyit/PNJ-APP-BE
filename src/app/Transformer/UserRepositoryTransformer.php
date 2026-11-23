<?php

namespace App\Transformer;

use App\Models\File;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Collection;

class UserRepositoryTransformer
{
    public static function getUserList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $role = $item['role'] ?? null;
            $result[] = [
                'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
                'name' => $item['name'] ?? null,
                'email' => $item['email'] ?? null,
                'phone' => $item['phone'] ?? null,
                'position' => $item['position'] ?? null,
                'address' => $item['address'] ?? null,
                'birthday' => $item['birthday'] ?? null,
                'bio' => $item['bio'] ?? null,
                'avatar_id' => BaseTransformer::convertIdToString($item['avatar_id'] ?? null),
                'status' => $item['status'] ?? null,
                'status_label' => User::getAllStatus()[$item['status'] ?? ''] ?? null,
                'role' => $role ? [
                    'id' => BaseTransformer::convertIdToString($role['_id'] ?? null),
                    'key' => $role['key'] ?? null,
                    'name' => $role['name'] ?? null,
                    'color' => $role['color'] ?? null,
                ] : null,
                'last_login_at' => $item['last_login_at'] ?? null,
                'created_at' => $item['created_at'] ?? null,
                'updated_at' => $item['updated_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function getUserDetail(User $user, ?Role $role, array $permissionCodes, ?File $avatar = null): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($user->getId()),
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'phone' => $user->getPhone(),
            'position' => $user->getPosition(),
            'bio' => $user->getBio(),
            'avatar_id' => BaseTransformer::convertIdToString($user->getAvatarId()),
            'avatar' => $avatar ? FileRepositoryTransformer::convertDetail($avatar) : null,
            'status' => $user->getStatus(),
            'role' => $role ? [
                'id' => BaseTransformer::convertIdToString($role->getId()),
                'key' => $role->getRoleKey(),
                'name' => $role->getName(),
                'color' => $role->getColor(),
            ] : null,
            'permissions' => $permissionCodes,
            'preferences' => $user->getPreferences(),
            'last_login_at' => $user->getLastLoginAt(),
        ];
    }
}
