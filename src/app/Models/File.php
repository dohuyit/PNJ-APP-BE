<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

class File extends Model
{
    protected $table = 'files';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'uploader_id',
        'status',
        'original_name',
        'mime_type',
        'size',
        'extension',
        'folder_level_1',
        'folder_level_2',
        'folder_level_3',
        'full_path',
        'source',
        'collection',
        'ref_id',
        'is_star',
        'service_code',
        ## image meta (Thư viện media)
        'media_type', // enum: cover, banner, slide, team, logo, avatar, document, other
        'width', // px
        'height', // px
        'alt_text', // mô tả ảnh (SEO / accessibility)
        'caption',
        'title',
        'used_in', // [{collection, doc_id, field}] nơi đang dùng file, ex: {site_blocks, testimonials, items.0.photo}
        'created_at',
        'updated_at',
    ];

    public const string SERVICE_CODE_LANDING ='landing';

    ## source = module dùng file (ảnh dùng chung cho nhiều module)
    public const SOURCE_USER = 'user'; // avatar admin/khách hàng
    public const SOURCE_AUTHOR = 'author'; // avatar tác giả blog
    public const SOURCE_SITE_CONTENT = 'site_content'; // hero slide, testimonial, logo đối tác CMS
    public const SOURCE_VIDEO = 'video'; // thumbnail video
    public const SOURCE_CAMPAIGN = 'campaign'; // ảnh campaign marketing
    public const SOURCE_SEO = 'seo'; // og image, logo schema
    public const SOURCE_PRODUCT = 'product'; // ảnh sản phẩm commerce + gallery
    public const SOURCE_BRAND = 'brand'; // logo + cover thương hiệu
    public const SOURCE_COLLECTION = 'collection'; // ảnh cover bộ sưu tập
    public const SOURCE_CATEGORY = 'category'; // ảnh thumbnail danh mục
    public const SOURCE_BANNER = 'banner'; // ảnh banner home/landing
    public const SOURCE_POST = 'post'; // ảnh bài viết blog
    public const SOURCE_STORE = 'store'; // ảnh cửa hàng

    ## media_type = loại ảnh để lọc ở Thư viện media
    public const MEDIA_TYPE_COVER = 'cover';
    public const MEDIA_TYPE_BANNER = 'banner';
    public const MEDIA_TYPE_SLIDE = 'slide';
    public const MEDIA_TYPE_TEAM = 'team';
    public const MEDIA_TYPE_LOGO = 'logo';
    public const MEDIA_TYPE_AVATAR = 'avatar';
    public const MEDIA_TYPE_DOCUMENT = 'document';
    public const MEDIA_TYPE_OTHER = 'other';

    public const STATUS_PENDING = 'pending';
    public const STATUS_SUCCESS = 'success';
    public const STATUS_ERROR = 'error';

    public static function getAllSource(): array
    {
        $vals = [
            self::SOURCE_USER => "user",
            self::SOURCE_AUTHOR => "author",
            self::SOURCE_SITE_CONTENT => "site_content",
            self::SOURCE_VIDEO => "video",
            self::SOURCE_CAMPAIGN => "campaign",
            self::SOURCE_SEO => "seo",
            self::SOURCE_PRODUCT => "product",
            self::SOURCE_BRAND => "brand",
            self::SOURCE_COLLECTION => "collection",
            self::SOURCE_CATEGORY => "category",
            self::SOURCE_BANNER => "banner",
            self::SOURCE_POST => "post",
            self::SOURCE_STORE => "store",
        ];
        return $vals;
    }

    /**
     * Thư mục lưu file theo source (tối đa 3 cấp).
     */
    public static function getAllSourceFolder(): array
    {
        $vals = [
            self::SOURCE_USER => '/users',
            self::SOURCE_AUTHOR => '/authors',
            self::SOURCE_SITE_CONTENT => '/site-contents',
            self::SOURCE_VIDEO => '/videos',
            self::SOURCE_CAMPAIGN => '/campaigns',
            self::SOURCE_SEO => '/seo',
            self::SOURCE_PRODUCT => '/commerce/products',
            self::SOURCE_BRAND => '/commerce/brands',
            self::SOURCE_COLLECTION => '/commerce/collections',
            self::SOURCE_CATEGORY => '/commerce/categories',
            self::SOURCE_BANNER => '/commerce/banners',
            self::SOURCE_POST => '/commerce/posts',
            self::SOURCE_STORE => '/commerce/stores',
        ];
        return $vals;
    }

    public static function getAllMediaType(): array
    {
        $vals = [
            self::MEDIA_TYPE_COVER => "Ảnh bìa",
            self::MEDIA_TYPE_BANNER => "Banner",
            self::MEDIA_TYPE_SLIDE => "Slide",
            self::MEDIA_TYPE_TEAM => "Nhân sự",
            self::MEDIA_TYPE_LOGO => "Logo",
            self::MEDIA_TYPE_AVATAR => "Avatar",
            self::MEDIA_TYPE_DOCUMENT => "Tài liệu",
            self::MEDIA_TYPE_OTHER => "Khác",
        ];
        return $vals;
    }

    public function getId(): ?ObjectId
    {
        return new ObjectId($this->_id);
    }

    // uploader_id
    public function getUploaderId(): ObjectId
    {
        return BaseTransformer::normalizeId($this->uploader_id);
    }
    public function setUploaderId($value)
    {
        $this->uploader_id = $value;
    }

    // status
    public function getStatus()
    {
        return $this->status;
    }
    public function setStatus($value)
    {
        $this->status = $value;
    }

    // original_name
    public function getOriginalName()
    {
        return $this->original_name;
    }
    public function setOriginalName($value)
    {
        $this->original_name = $value;
    }

    // mime_type
    public function getMimeType()
    {
        return $this->mime_type;
    }
    public function setMimeType($value)
    {
        $this->mime_type = $value;
    }

    // size
    public function getSize()
    {
        return $this->size;
    }
    public function setSize($value)
    {
        $this->size = $value;
    }

    // extension
    public function getExtension()
    {
        return $this->extension;
    }
    public function setExtension($value)
    {
        $this->extension = $value;
    }

    // folder_level_1
    public function getFolderLevel1()
    {
        return $this->folder_level_1;
    }
    public function setFolderLevel1($value)
    {
        $this->folder_level_1 = $value;
    }

    // folder_level_2
    public function getFolderLevel2()
    {
        return $this->folder_level_2;
    }
    public function setFolderLevel2($value)
    {
        $this->folder_level_2 = $value;
    }

    // folder_level_3
    public function getFolderLevel3()
    {
        return $this->folder_level_3;
    }
    public function setFolderLevel3($value)
    {
        $this->folder_level_3 = $value;
    }

    // full_path
    public function getFullPath()
    {
        return $this->full_path;
    }
    public function setFullPath($value)
    {
        $this->full_path = $value;
    }

    // collection
    public function getCollection()
    {
        return $this->collection;
    }
    public function setCollection($value)
    {
        $this->collection = $value;
    }

    // media_type
    public function getMediaType()
    {
        return $this->media_type;
    }
    public function setMediaType($value)
    {
        $this->media_type = $value;
    }

    // width
    public function getWidth()
    {
        return $this->width;
    }
    public function setWidth($value)
    {
        $this->width = $value;
    }

    // height
    public function getHeight()
    {
        return $this->height;
    }
    public function setHeight($value)
    {
        $this->height = $value;
    }

    // alt_text
    public function getAltText()
    {
        return $this->alt_text;
    }
    public function setAltText($value)
    {
        $this->alt_text = $value;
    }

    // caption
    public function getCaption()
    {
        return $this->caption;
    }
    public function setCaption($value)
    {
        $this->caption = $value;
    }

    // title
    public function getTitle()
    {
        return $this->title;
    }
    public function setTitle($value)
    {
        $this->title = $value;
    }

    // used_in
    public function getUsedIn(): array
    {
        return $this->used_in ?? [];
    }
    public function setUsedIn(array $value)
    {
        $this->used_in = $value;
    }

    // created_at
    public function getCreatedAt()
    {
        return $this->created_at;
    }
    public function setCreatedAt($value)
    {
        $this->created_at = $value;
    }

    // updated_at
    public function getUpdatedAt()
    {
        return $this->updated_at;
    }
    public function setUpdatedAt($value)
    {
        $this->updated_at = $value;
    }
}
