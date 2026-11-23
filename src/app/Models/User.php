<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Auth\User as Authenticatable;

/**
 * Tài khoản quản trị. Đăng nhập email + password. Sanctum token cho các request sau đăng nhập.
 */
class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $connection = 'mongodb';
    protected $table = 'users';
    protected $primaryKey = '_id';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'email',
        'password',
        'phone',
        'status',
        'address',
        'birthday',
        'role_id',
        'position',
        'bio',
        'avatar_id',
        'last_login_at',
        'preferences',
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    const STATUS_ACTIVE = 'active';
    const STATUS_BLOCKED = 'blocked';

    private ?Role $cachedRole = null;
    private bool $roleLoaded = false;

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_ACTIVE => "Đang hoạt động",
            self::STATUS_BLOCKED => "Tạm khoá",
        ];
    }

    public function getId(): ?ObjectId
    {
        return new ObjectId($this->_id);
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getStatus(): ?string
    {
        return $this->status ?? null;
    }

    public function getRoleId(): ?ObjectId
    {
        return BaseTransformer::normalizeId($this->role_id ?? null);
    }

    public function getRole(): ?Role
    {
        if ($this->roleLoaded) {
            return $this->cachedRole;
        }
        $this->roleLoaded = true;
        $roleId = $this->getRoleId();
        if (!$roleId) {
            return $this->cachedRole = null;
        }
        return $this->cachedRole = Role::where('_id', $roleId)->first();
    }

    public function isSuperAdmin(): bool
    {
        if (in_array(mb_strtolower((string) $this->getEmail()), Role::SUPER_ADMIN_EMAILS, true)) {
            return true;
        }
        return $this->getRole()?->getRoleKey() === Role::KEY_SUPER_ADMIN;
    }

    public function getPermissionCodes(): array
    {
        if ($this->isSuperAdmin()) {
            return Permission::getAllAbilities();
        }
        return $this->getRole()?->getPermissionCodes() ?? [];
    }

    public function getPosition(): ?string
    {
        return $this->position ?? null;
    }

    public function getBio(): ?string
    {
        return $this->bio ?? null;
    }

    public function getAvatarId(): ?ObjectId
    {
        return BaseTransformer::normalizeId($this->avatar_id ?? null);
    }

    public function getLastLoginAt(): ?int
    {
        return isset($this->last_login_at) ? (int) $this->last_login_at : null;
    }

    public function getPreferences(): array
    {
        return $this->preferences ?? [];
    }

    public function getDeletedAt(): ?int
    {
        return isset($this->deleted_at) ? (int) $this->deleted_at : null;
    }
}
