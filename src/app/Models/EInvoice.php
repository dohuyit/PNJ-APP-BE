<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Hoá đơn điện tử. Provider: misa | viettel | vnpt. pdf_url/xml_url trỏ S3/CDN.
 */
class EInvoice extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'e_invoices';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'order_id',
        'customer_id',
        'invoice_no',
        'series',
        'issued_at',
        'buyer_type',           // personal | company
        'company_name',
        'tax_code',
        'total',
        'vat_amount',
        'pdf_file_id',
        'xml_file_id',
        'provider',             // misa | viettel | vnpt
        'status',
        'created_at',
        'updated_at',
    ];

    public const BUYER_PERSONAL = 'personal';
    public const BUYER_COMPANY = 'company';

    public const PROVIDER_MISA = 'misa';
    public const PROVIDER_VIETTEL = 'viettel';
    public const PROVIDER_VNPT = 'vnpt';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getOrderId(): ?ObjectId { return BaseTransformer::normalizeId($this->order_id ?? null); }
    public function setOrderId(?ObjectId $v): void { $this->order_id = $v; }
    public function getCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->customer_id ?? null); }
    public function setCustomerId(?ObjectId $v): void { $this->customer_id = $v; }
    public function getInvoiceNo(): ?string { return $this->invoice_no ?? null; }
    public function setInvoiceNo(?string $v): void { $this->invoice_no = $v; }
    public function getSeries(): ?string { return $this->series ?? null; }
    public function setSeries(?string $v): void { $this->series = $v; }
    public function getIssuedAt(): ?int { return isset($this->issued_at) ? (int) $this->issued_at : null; }
    public function setIssuedAt(?int $v): void { $this->issued_at = $v; }
    public function getBuyerType(): ?string { return $this->buyer_type ?? null; }
    public function setBuyerType(?string $v): void { $this->buyer_type = $v; }
    public function getCompanyName(): ?string { return $this->company_name ?? null; }
    public function setCompanyName(?string $v): void { $this->company_name = $v; }
    public function getTaxCode(): ?string { return $this->tax_code ?? null; }
    public function setTaxCode(?string $v): void { $this->tax_code = $v; }
    public function getTotal(): ?int { return isset($this->total) ? (int) $this->total : null; }
    public function setTotal(?int $v): void { $this->total = $v; }
    public function getVatAmount(): ?int { return isset($this->vat_amount) ? (int) $this->vat_amount : null; }
    public function setVatAmount(?int $v): void { $this->vat_amount = $v; }
    public function getPdfFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->pdf_file_id ?? null); }
    public function setPdfFileId(?ObjectId $v): void { $this->pdf_file_id = $v; }
    public function getXmlFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->xml_file_id ?? null); }
    public function setXmlFileId(?ObjectId $v): void { $this->xml_file_id = $v; }
    public function getProvider(): ?string { return $this->provider ?? null; }
    public function setProvider(?string $v): void { $this->provider = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
