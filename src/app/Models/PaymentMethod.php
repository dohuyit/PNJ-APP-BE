<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Phương thức thanh toán — COD, thẻ quốc tế, chuyển khoản, VNPay, MoMo, ZaloPay, trả góp 0%, QR...
 * config encrypted. max_amount để chặn vàng ≥ 5tr/ngày khi COD.
 */
class PaymentMethod extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'payment_methods';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',                     // cod | card_intl | bank_transfer | vnpay | momo | zalopay | installment_0 | qr
        'name',
        'description',
        'logo_file_id',
        'gateway',                  // vnpay | momo | zalopay | onepay | payoo | manual
        'config',                   // encrypted
        'min_amount',
        'max_amount',
        'allowed_fulfillment',      // [delivery, store_pickup]
        'notice_html',              // cảnh báo nghị định (vàng ≥ 5tr/ngày)
        'sort',
        'status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    protected $hidden = ['config'];

    public const CODE_COD = 'cod';
    public const CODE_CARD_INTL = 'card_intl';
    public const CODE_BANK_TRANSFER = 'bank_transfer';
    public const CODE_VNPAY = 'vnpay';
    public const CODE_MOMO = 'momo';
    public const CODE_ZALOPAY = 'zalopay';
    public const CODE_INSTALLMENT_0 = 'installment_0';
    public const CODE_QR = 'qr';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getDescription(): ?string { return $this->description ?? null; }
    public function setDescription(?string $v): void { $this->description = $v; }
    public function getLogoFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->logo_file_id ?? null); }
    public function setLogoFileId(?ObjectId $v): void { $this->logo_file_id = $v; }
    public function getGateway(): ?string { return $this->gateway ?? null; }
    public function setGateway(?string $v): void { $this->gateway = $v; }
    public function getConfig(): array { return $this->config ?? []; }
    public function setConfig(array $v): void { $this->config = $v; }
    public function getMinAmount(): ?int { return isset($this->min_amount) ? (int) $this->min_amount : null; }
    public function setMinAmount(?int $v): void { $this->min_amount = $v; }
    public function getMaxAmount(): ?int { return isset($this->max_amount) ? (int) $this->max_amount : null; }
    public function setMaxAmount(?int $v): void { $this->max_amount = $v; }
    public function getAllowedFulfillment(): array { return $this->allowed_fulfillment ?? []; }
    public function setAllowedFulfillment(array $v): void { $this->allowed_fulfillment = $v; }
    public function getNoticeHtml(): ?string { return $this->notice_html ?? null; }
    public function setNoticeHtml(?string $v): void { $this->notice_html = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->created_by ?? null); }
    public function setCreatedBy(?ObjectId $v): void { $this->created_by = $v; }
    public function getUpdatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->updated_by ?? null); }
    public function setUpdatedBy(?ObjectId $v): void { $this->updated_by = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
