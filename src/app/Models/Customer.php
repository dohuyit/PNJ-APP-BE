<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Auth\User as Authenticatable;

/**
 * Khách hàng B2C (myPNJ). Theo yêu cầu: login email + password trực tiếp
 * (thay vì phone + OTP như design gốc). Phone vẫn giữ làm kênh liên lạc / SMS.
 * addresses[] tối đa 10; membership + loyalty riêng ở loyalty_transactions.
 */
class Customer extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $connection = 'mongodb';
    protected $table = 'customers';
    protected $primaryKey = '_id';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',                 // mã KH (sync CRM/POS)
        'email',                // unique — login
        'password',             // hashed
        'phone',                // unique chuẩn hoá "0xxxxxxxxx"
        'salutation',           // mr | ms
        'full_name',
        'birthday',
        'gender',
        'avatar_file_id',
        'addresses',            // [{_id, full_name, phone, province_code, province_name, ward_code, ward_name, street, is_default}]
        'company_invoice',      // {company_name, tax_code, phone, address, province_code, ward_code}
        'membership',           // {tier_id, tier_code, points, lifetime_spent, tier_expires_at}
        'zalo',                 // {user_id, follow_oa}
        'marketing_opt_in',
        'stats',                // {order_count, total_spent, last_order_at}
        'tags',
        'source',               // web | app | store
        'note',
        'status',               // active | blocked
        'last_login_at',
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

    public const SALUTATION_MR = 'mr';
    public const SALUTATION_MS = 'ms';

    public const GENDER_MALE = 'male';
    public const GENDER_FEMALE = 'female';
    public const GENDER_OTHER = 'other';

    public const SOURCE_WEB = 'web';
    public const SOURCE_APP = 'app';
    public const SOURCE_STORE = 'store';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_BLOCKED = 'blocked';

    public static function getAllSalutation(): array
    {
        return [
            self::SALUTATION_MR => 'Anh',
            self::SALUTATION_MS => 'Chị',
        ];
    }

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_ACTIVE => 'Đang hoạt động',
            self::STATUS_BLOCKED => 'Tạm khoá',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getEmail(): ?string { return $this->email ?? null; }
    public function setEmail(?string $v): void { $this->email = $v; }
    public function getPhone(): ?string { return $this->phone ?? null; }
    public function setPhone(?string $v): void { $this->phone = $v; }
    public function getSalutation(): ?string { return $this->salutation ?? null; }
    public function setSalutation(?string $v): void { $this->salutation = $v; }
    public function getFullName(): ?string { return $this->full_name ?? null; }
    public function setFullName(?string $v): void { $this->full_name = $v; }
    public function getBirthday(): ?int { return isset($this->birthday) ? (int) $this->birthday : null; }
    public function setBirthday(?int $v): void { $this->birthday = $v; }
    public function getGender(): ?string { return $this->gender ?? null; }
    public function setGender(?string $v): void { $this->gender = $v; }
    public function getAvatarFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->avatar_file_id ?? null); }
    public function setAvatarFileId(?ObjectId $v): void { $this->avatar_file_id = $v; }
    public function getAddresses(): array { return $this->addresses ?? []; }
    public function setAddresses(array $v): void { $this->addresses = $v; }
    public function getCompanyInvoice(): array { return $this->company_invoice ?? []; }
    public function setCompanyInvoice(array $v): void { $this->company_invoice = $v; }
    public function getMembership(): array { return $this->membership ?? []; }
    public function setMembership(array $v): void { $this->membership = $v; }
    public function getZalo(): array { return $this->zalo ?? []; }
    public function setZalo(array $v): void { $this->zalo = $v; }
    public function getMarketingOptIn(): bool { return (bool) ($this->marketing_opt_in ?? false); }
    public function setMarketingOptIn(bool $v): void { $this->marketing_opt_in = $v; }
    public function getStats(): array { return $this->stats ?? ['order_count' => 0, 'total_spent' => 0]; }
    public function setStats(array $v): void { $this->stats = $v; }
    public function getTags(): array { return $this->tags ?? []; }
    public function setTags(array $v): void { $this->tags = $v; }
    public function getSource(): ?string { return $this->source ?? null; }
    public function setSource(?string $v): void { $this->source = $v; }
    public function getNote(): ?string { return $this->note ?? null; }
    public function setNote(?string $v): void { $this->note = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getLastLoginAt(): ?int { return isset($this->last_login_at) ? (int) $this->last_login_at : null; }
    public function setLastLoginAt(?int $v): void { $this->last_login_at = $v; }
    public function getDeletedAt(): ?int { return isset($this->deleted_at) ? (int) $this->deleted_at : null; }
    public function setDeletedAt(?int $v): void { $this->deleted_at = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
