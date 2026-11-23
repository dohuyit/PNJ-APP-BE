<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Vai trò và quyền theo từng module của admin. users.role_id → roles.
 * permissions = [{module, actions: view|create|edit|publish|delete|export}] — danh sách module / action ở App\Models\Permission.
 * Index: key duy nhất
 */
class Role extends Model
{
    protected $table = 'roles';

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        '_id',
        'key', // duy nhất: super_admin | admin | editor | sales | viewer
        'name',
        'description',
        'color', // enum: red, blue, amber, green, grey, purple
        'icon', // ex: i-workspace-premium
        'locked', // vai trò hệ thống, không xoá được
        'permissions', // [{module, actions}]
        'creator_id', // ref → users
        'last_change_id', // ref → users
        ## timestamps
        'created_at',
        'updated_at',
    ];

    ## ---------------- Color ----------------
    public const string COLOR_RED = 'red';
    public const string COLOR_BLUE = 'blue';
    public const string COLOR_AMBER = 'amber';
    public const string COLOR_GREEN = 'green';
    public const string COLOR_GREY = 'grey';
    public const string COLOR_PURPLE = 'purple';

    /** @var list<string> */
    public const array COLORS = [
        self::COLOR_RED, self::COLOR_BLUE, self::COLOR_AMBER, self::COLOR_GREEN, self::COLOR_GREY, self::COLOR_PURPLE,
    ];

    ## ---------------- System role keys ----------------
    public const string KEY_SUPER_ADMIN = 'super_admin';
    public const string KEY_ADMIN = 'admin';
    public const string KEY_STAFF = 'staff';
    public const string KEY_VIEWER = 'viewer';

    ## ---------------- Super admin emails ----------------
    ## User có email nằm trong danh sách này LUÔN là super admin (bypass Gate) — không phụ thuộc role_id đã được set hay chưa.
    ## RoleService::ensureDefaultRoles() cũng tự gán role_id super_admin cho các email này.
    public const array SUPER_ADMIN_EMAILS = [
        'minhmq@zenodigital.vn',
    ];

    ## ---------------- Label helpers ----------------
    public static function getLabelColor(?string $color): string
    {
        return self::getAllColor()[$color] ?? $color ?? '';
    }

    /** @return array<string,string> */
    public static function getAllColor(): array
    {
        $vals = [
            self::COLOR_RED => "Đỏ",
            self::COLOR_BLUE => "Xanh dương",
            self::COLOR_AMBER => "Vàng cam",
            self::COLOR_GREEN => "Xanh lá",
            self::COLOR_GREY => "Xám",
            self::COLOR_PURPLE => "Tím",
        ];
        return $vals;
    }

    /**
     * Danh sách ability "module.action" của vai trò, ex: ["leads.view", "leads.edit"].
     */
    public function getPermissionCodes(): array
    {
        $codes = [];
        foreach ($this->getPermissions() as $permission) {
            $permission = (array) $permission;
            foreach ((array) ($permission['actions'] ?? []) as $action) {
                $codes[] = Permission::ability((string) ($permission['module'] ?? ''), (string) $action);
            }
        }

        return array_values(array_unique($codes));
    }

    ## ---------------- Getters / Setters ----------------
    public function getId(): ?ObjectId
    {
        return new ObjectId($this->_id);
    }

    public function getRoleKey(): ?string
    {
        return $this->key ?? null;
    }

    public function setRoleKey(?string $key): void
    {
        $this->key = $key;
    }

    public function getName(): ?string
    {
        return $this->name ?? null;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getColor(): ?string
    {
        return $this->color ?? null;
    }

    public function setColor(?string $color): void
    {
        $this->color = $color;
    }

    public function getIcon(): ?string
    {
        return $this->icon ?? null;
    }

    public function setIcon(?string $icon): void
    {
        $this->icon = $icon;
    }

    public function getLocked(): bool
    {
        return (bool) ($this->locked ?? false);
    }

    public function setLocked(bool $locked): void
    {
        $this->locked = $locked;
    }

    public function getPermissions(): array
    {
        return $this->permissions ?? [];
    }

    public function setPermissions(array $permissions): void
    {
        $this->permissions = $permissions;
    }

    public function getCreatorId(): ?ObjectId
    {
        return BaseTransformer::normalizeId($this->creator_id ?? null);
    }

    public function setCreatorId(?ObjectId $creator_id): void
    {
        $this->creator_id = $creator_id;
    }

    public function getLastChangeId(): ?ObjectId
    {
        return BaseTransformer::normalizeId($this->last_change_id ?? null);
    }

    public function setLastChangeId(?ObjectId $last_change_id): void
    {
        $this->last_change_id = $last_change_id;
    }

    public function getCreatedAt(): ?int
    {
        return isset($this->created_at) ? (int) $this->created_at : null;
    }

    public function setCreatedAt($created_at): void
    {
        $this->created_at = $created_at;
    }

    public function getUpdatedAt(): ?int
    {
        return isset($this->updated_at) ? (int) $this->updated_at : null;
    }

    public function setUpdatedAt($updated_at): void
    {
        $this->updated_at = $updated_at;
    }
}
