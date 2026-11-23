<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Thuộc tính & bộ lọc — gold_karat, material, main_stone, ring_size, watch_movement...
 * options[]: giá trị chọn sẵn ({value, label, color_hex, icon, sort}).
 * is_filterable / is_visible_on_detail / is_variant_axis điều khiển UI khác nhau.
 */
class Attribute extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'attributes';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',                    // unique: gender, material, gold_karat, main_stone, ...
        'name',                    // "Tuổi vàng", "Color"
        'input_type',              // select | multiselect | number | decimal | text | boolean
        'unit',                    // "phân", "ly", "mm", "viên"
        'options',                 // [{value, label, color_hex, icon, sort}]
        'is_filterable',
        'is_visible_on_detail',
        'is_variant_axis',
        'filter_display',          // chip | color | range | rating
        'sort',
        'created_at',
        'updated_at',
    ];

    public const INPUT_SELECT = 'select';
    public const INPUT_MULTISELECT = 'multiselect';
    public const INPUT_NUMBER = 'number';
    public const INPUT_DECIMAL = 'decimal';
    public const INPUT_TEXT = 'text';
    public const INPUT_BOOLEAN = 'boolean';

    public const FILTER_CHIP = 'chip';
    public const FILTER_COLOR = 'color';
    public const FILTER_RANGE = 'range';
    public const FILTER_RATING = 'rating';

    public static function getAllInputType(): array
    {
        return [
            self::INPUT_SELECT => 'Chọn 1',
            self::INPUT_MULTISELECT => 'Chọn nhiều',
            self::INPUT_NUMBER => 'Số nguyên',
            self::INPUT_DECIMAL => 'Số thập phân',
            self::INPUT_TEXT => 'Text',
            self::INPUT_BOOLEAN => 'Có/Không',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getInputType(): ?string { return $this->input_type ?? null; }
    public function setInputType(?string $v): void { $this->input_type = $v; }
    public function getUnit(): ?string { return $this->unit ?? null; }
    public function setUnit(?string $v): void { $this->unit = $v; }
    public function getOptions(): array { return $this->options ?? []; }
    public function setOptions(array $v): void { $this->options = $v; }
    public function getIsFilterable(): bool { return (bool) ($this->is_filterable ?? false); }
    public function setIsFilterable(bool $v): void { $this->is_filterable = $v; }
    public function getIsVisibleOnDetail(): bool { return (bool) ($this->is_visible_on_detail ?? false); }
    public function setIsVisibleOnDetail(bool $v): void { $this->is_visible_on_detail = $v; }
    public function getIsVariantAxis(): bool { return (bool) ($this->is_variant_axis ?? false); }
    public function setIsVariantAxis(bool $v): void { $this->is_variant_axis = $v; }
    public function getFilterDisplay(): ?string { return $this->filter_display ?? null; }
    public function setFilterDisplay(?string $v): void { $this->filter_display = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
