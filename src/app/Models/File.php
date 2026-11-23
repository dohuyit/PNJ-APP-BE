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
    public const SOURCE_USER = 'user'; // avatar hồ sơ cá nhân
    public const SOURCE_ARTICLE = 'article'; // ảnh bìa, ảnh trong bài viết
    public const SOURCE_AUTHOR = 'author'; // avatar tác giả
    public const SOURCE_SITE_CONTENT = 'site_content'; // hero slide, testimonial, logo đối tác, giải thưởng, lãnh đạo, văn phòng
    public const SOURCE_SERVICE = 'service';
    public const SOURCE_KNOWLEDGE = 'knowledge'; // lộ trình, chủ đề, tài liệu
    public const SOURCE_VIDEO = 'video'; // thumbnail
    public const SOURCE_WORKSHOP = 'workshop'; // ảnh bìa sự kiện
    public const SOURCE_CAMPAIGN = 'campaign';
    public const SOURCE_PLATFORM_UPDATE = 'platform_update';
    public const SOURCE_NEWSLETTER = 'newsletter';
    public const SOURCE_SEO = 'seo'; // og image, logo schema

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
            self::SOURCE_ARTICLE => "article",
            self::SOURCE_AUTHOR => "author",
            self::SOURCE_SITE_CONTENT => "site_content",
            self::SOURCE_SERVICE => "service",
            self::SOURCE_KNOWLEDGE => "knowledge",
            self::SOURCE_VIDEO => "video",
            self::SOURCE_WORKSHOP => "workshop",
            self::SOURCE_CAMPAIGN => "campaign",
            self::SOURCE_PLATFORM_UPDATE => "platform_update",
            self::SOURCE_NEWSLETTER => "newsletter",
            self::SOURCE_SEO => "seo",
        ];
        return $vals;
    }

    /**
     * Thư mục lưu file theo source (tối đa 3 cấp).
     */
    public static function getAllSourceFolder(): array
    {
        $vals = [
            self::SOURCE_USER => '/landing/users',
            self::SOURCE_ARTICLE => '/landing/articles',
            self::SOURCE_AUTHOR => '/landing/authors',
            self::SOURCE_SITE_CONTENT => '/landing/site-contents',
            self::SOURCE_SERVICE => '/landing/services',
            self::SOURCE_KNOWLEDGE => '/landing/knowledge',
            self::SOURCE_VIDEO => '/landing/videos',
            self::SOURCE_WORKSHOP => '/landing/workshops',
            self::SOURCE_CAMPAIGN => '/landing/campaigns',
            self::SOURCE_PLATFORM_UPDATE => '/landing/platform-updates',
            self::SOURCE_NEWSLETTER => '/landing/newsletters',
            self::SOURCE_SEO => '/landing/seo',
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
