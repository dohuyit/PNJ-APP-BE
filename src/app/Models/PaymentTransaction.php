<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Giao dịch cổng — mỗi lần bấm thanh toán sinh 1 bản ghi.
 * gateway_txn_id unique để IPN/đối soát, signature_valid cờ chống giả mạo.
 */
class PaymentTransaction extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'payment_transactions';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'order_id',
        'order_no',
        'method_code',
        'gateway',
        'gateway_txn_id',           // unique
        'amount',
        'status',                   // init | success | failed | refunded
        'request_payload',
        'response_payload',
        'ipn_payload',
        'signature_valid',
        'created_at',
    ];

    public const STATUS_INIT = 'init';
    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED = 'failed';
    public const STATUS_REFUNDED = 'refunded';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getOrderId(): ?ObjectId { return BaseTransformer::normalizeId($this->order_id ?? null); }
    public function setOrderId(?ObjectId $v): void { $this->order_id = $v; }
    public function getOrderNo(): ?string { return $this->order_no ?? null; }
    public function setOrderNo(?string $v): void { $this->order_no = $v; }
    public function getMethodCode(): ?string { return $this->method_code ?? null; }
    public function setMethodCode(?string $v): void { $this->method_code = $v; }
    public function getGateway(): ?string { return $this->gateway ?? null; }
    public function setGateway(?string $v): void { $this->gateway = $v; }
    public function getGatewayTxnId(): ?string { return $this->gateway_txn_id ?? null; }
    public function setGatewayTxnId(?string $v): void { $this->gateway_txn_id = $v; }
    public function getAmount(): ?int { return isset($this->amount) ? (int) $this->amount : null; }
    public function setAmount(?int $v): void { $this->amount = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getRequestPayload(): array { return $this->request_payload ?? []; }
    public function setRequestPayload(array $v): void { $this->request_payload = $v; }
    public function getResponsePayload(): array { return $this->response_payload ?? []; }
    public function setResponsePayload(array $v): void { $this->response_payload = $v; }
    public function getIpnPayload(): array { return $this->ipn_payload ?? []; }
    public function setIpnPayload(array $v): void { $this->ipn_payload = $v; }
    public function getSignatureValid(): ?bool { return isset($this->signature_valid) ? (bool) $this->signature_valid : null; }
    public function setSignatureValid(?bool $v): void { $this->signature_valid = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
}
