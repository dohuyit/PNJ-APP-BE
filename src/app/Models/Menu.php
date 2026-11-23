<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Menu — 1 document / location. items[] là cây lồng nhau đến 3 cấp.
 * Cache Redis vì đọc thường xuyên, sửa hiếm.
 */
class Menu extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'menus';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'location',        // header_top | mega_female | mega_male | mega_kids | footer_about | footer_service | footer_policy | mobile
        'items',           // cây: {_id, label, icon, link_type, ref_id, url, column_group, display, badge, highlight_color, banner{file_id, url}, children[], sort, is_active}
        'created_at',
        'updated_at',
    ];

    public const LOCATION_HEADER_TOP = 'header_top';
    public const LOCATION_MEGA_FEMALE = 'mega_female';
    public const LOCATION_MEGA_MALE = 'mega_male';
    public const LOCATION_MEGA_KIDS = 'mega_kids';
    public const LOCATION_FOOTER_ABOUT = 'footer_about';
    public const LOCATION_FOOTER_SERVICE = 'footer_service';
    public const LOCATION_FOOTER_POLICY = 'footer_policy';
    public const LOCATION_MOBILE = 'mobile';

    public const LINK_CATEGORY = 'category';
    public const LINK_BRAND = 'brand';
    public const LINK_COLLECTION = 'collection';
    public const LINK_PAGE = 'page';
    public const LINK_POST_CATEGORY = 'post_category';
    public const LINK_URL = 'url';

    public static function getAllLocation(): array
    {
        return [
            self::LOCATION_HEADER_TOP => 'Top header',
            self::LOCATION_MEGA_FEMALE => 'Mega menu Nữ',
            self::LOCATION_MEGA_MALE => 'Mega menu Nam',
            self::LOCATION_MEGA_KIDS => 'Mega menu Trẻ em',
            self::LOCATION_FOOTER_ABOUT => 'Footer - Về chúng tôi',
            self::LOCATION_FOOTER_SERVICE => 'Footer - Dịch vụ',
            self::LOCATION_FOOTER_POLICY => 'Footer - Chính sách',
            self::LOCATION_MOBILE => 'Menu di động',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getLocation(): ?string { return $this->location ?? null; }
    public function setLocation(?string $v): void { $this->location = $v; }
    public function getItems(): array { return $this->items ?? []; }
    public function setItems(array $v): void { $this->items = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
