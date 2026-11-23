<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Cửa hàng — Trung tâm kim hoàn / store / watch store / kiosk.
 * location là GeoJSON Point (index 2dsphere) để tìm cửa hàng gần nhất.
 * opening_hours[] mỗi dòng {day: 0-6, open: "09:00", close: "20:00"}.
 */
class Store extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'stores';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',
        'name',
        'type',               // jewelry_center | store | watch_store | kiosk
        'address',
        'province_code',
        'ward_code',
        'region_code',
        'location',           // GeoJSON Point: { type: "Point", coordinates: [lng, lat] }
        'phone',
        'email',
        'manager_admin_id',   // ref users
        'opening_hours',      // [{day, open, close}]
        'services',           // [pickup, buy_gold_raw, diamond_check, engraving, express_3h]
        'image_file_ids',     // [ObjectId]
        'map_url',
        'accept_store_order', // bool — hiện nút "Đặt đơn tại cửa hàng"
        'status',
        'sort',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public const TYPE_JEWELRY_CENTER = 'jewelry_center';
    public const TYPE_STORE = 'store';
    public const TYPE_WATCH_STORE = 'watch_store';
    public const TYPE_KIOSK = 'kiosk';

    public const SERVICE_PICKUP = 'pickup';
    public const SERVICE_BUY_GOLD_RAW = 'buy_gold_raw';
    public const SERVICE_DIAMOND_CHECK = 'diamond_check';
    public const SERVICE_ENGRAVING = 'engraving';
    public const SERVICE_EXPRESS_3H = 'express_3h';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_CLOSED = 'closed';

    public static function getAllType(): array
    {
        return [
            self::TYPE_JEWELRY_CENTER => 'Trung tâm kim hoàn',
            self::TYPE_STORE => 'Cửa hàng',
            self::TYPE_WATCH_STORE => 'Cửa hàng đồng hồ',
            self::TYPE_KIOSK => 'Kiosk',
        ];
    }

    public static function getAllService(): array
    {
        return [
            self::SERVICE_PICKUP => 'Nhận tại cửa hàng',
            self::SERVICE_BUY_GOLD_RAW => 'Mua vàng nguyên liệu',
            self::SERVICE_DIAMOND_CHECK => 'Kiểm tra kim cương',
            self::SERVICE_ENGRAVING => 'Khắc chữ',
            self::SERVICE_EXPRESS_3H => 'Giao 3H',
        ];
    }

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_ACTIVE => 'Đang hoạt động',
            self::STATUS_INACTIVE => 'Tạm ngưng',
            self::STATUS_CLOSED => 'Đã đóng',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getAddress(): ?string { return $this->address ?? null; }
    public function setAddress(?string $v): void { $this->address = $v; }
    public function getProvinceCode(): ?string { return $this->province_code ?? null; }
    public function setProvinceCode(?string $v): void { $this->province_code = $v; }
    public function getWardCode(): ?string { return $this->ward_code ?? null; }
    public function setWardCode(?string $v): void { $this->ward_code = $v; }
    public function getRegionCode(): ?string { return $this->region_code ?? null; }
    public function setRegionCode(?string $v): void { $this->region_code = $v; }
    public function getLocation(): array { return $this->location ?? []; }
    public function setLocation(array $v): void { $this->location = $v; }
    public function getPhone(): ?string { return $this->phone ?? null; }
    public function setPhone(?string $v): void { $this->phone = $v; }
    public function getEmail(): ?string { return $this->email ?? null; }
    public function setEmail(?string $v): void { $this->email = $v; }
    public function getManagerAdminId(): ?ObjectId { return BaseTransformer::normalizeId($this->manager_admin_id ?? null); }
    public function setManagerAdminId(?ObjectId $v): void { $this->manager_admin_id = $v; }
    public function getOpeningHours(): array { return $this->opening_hours ?? []; }
    public function setOpeningHours(array $v): void { $this->opening_hours = $v; }
    public function getServices(): array { return $this->services ?? []; }
    public function setServices(array $v): void { $this->services = $v; }
    public function getImageFileIds(): array { return $this->image_file_ids ?? []; }
    public function setImageFileIds(array $v): void { $this->image_file_ids = $v; }
    public function getMapUrl(): ?string { return $this->map_url ?? null; }
    public function setMapUrl(?string $v): void { $this->map_url = $v; }
    public function getAcceptStoreOrder(): bool { return (bool) ($this->accept_store_order ?? false); }
    public function setAcceptStoreOrder(bool $v): void { $this->accept_store_order = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getCreatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->created_by ?? null); }
    public function setCreatedBy(?ObjectId $v): void { $this->created_by = $v; }
    public function getUpdatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->updated_by ?? null); }
    public function setUpdatedBy(?ObjectId $v): void { $this->updated_by = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
