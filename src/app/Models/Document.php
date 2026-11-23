<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Quan hệ cổ đông & giấy tờ — AGM, báo cáo tài chính, công bố, giấy phép.
 * Footer link giấy phép kinh doanh cũng ref ở đây.
 */
class Document extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'documents';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'title',
        'group',            // agm | financial_report | disclosure | license
        'year',
        'file_id',          // file PDF
        'published_at',
        'status',
        'created_at',
        'updated_at',
    ];

    public const GROUP_AGM = 'agm';
    public const GROUP_FINANCIAL_REPORT = 'financial_report';
    public const GROUP_DISCLOSURE = 'disclosure';
    public const GROUP_LICENSE = 'license';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getTitle(): ?string { return $this->title ?? null; }
    public function setTitle(?string $v): void { $this->title = $v; }
    public function getGroup(): ?string { return $this->group ?? null; }
    public function setGroup(?string $v): void { $this->group = $v; }
    public function getYear(): ?int { return isset($this->year) ? (int) $this->year : null; }
    public function setYear(?int $v): void { $this->year = $v; }
    public function getFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->file_id ?? null); }
    public function setFileId(?ObjectId $v): void { $this->file_id = $v; }
    public function getPublishedAt(): ?int { return isset($this->published_at) ? (int) $this->published_at : null; }
    public function setPublishedAt(?int $v): void { $this->published_at = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
