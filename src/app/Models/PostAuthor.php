<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Tác giả bài viết blog (entity riêng thay vì nhúng vào Post).
 * Post.author_id = PostAuthor._id (hoặc author_admin_id vẫn link User với role nội bộ).
 */
class PostAuthor extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'post_authors';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'slug',
        'email',
        'avatar_file_id',
        'bio',
        'role',             // editor | contributor | admin
        'status',           // active | inactive
        'social_links',     // { facebook, linkedin, twitter, website }
        'sort',
        'created_at',
        'updated_at',
    ];

    public const ROLE_EDITOR = 'editor';
    public const ROLE_CONTRIBUTOR = 'contributor';
    public const ROLE_ADMIN = 'admin';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public static function getAllStatus(): array
    {
        return [self::STATUS_ACTIVE => 'Đang hoạt động', self::STATUS_INACTIVE => 'Ngưng hoạt động'];
    }

    public static function getAllRole(): array
    {
        return [
            self::ROLE_EDITOR => 'Biên tập viên',
            self::ROLE_CONTRIBUTOR => 'Cộng tác viên',
            self::ROLE_ADMIN => 'Quản trị',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getSlug(): ?string { return $this->slug ?? null; }
    public function setSlug(?string $v): void { $this->slug = $v; }
    public function getEmail(): ?string { return $this->email ?? null; }
    public function setEmail(?string $v): void { $this->email = $v; }
    public function getAvatarFileId(): ?string { return $this->avatar_file_id ?? null; }
    public function setAvatarFileId(?string $v): void { $this->avatar_file_id = $v; }
    public function getBio(): ?string { return $this->bio ?? null; }
    public function setBio(?string $v): void { $this->bio = $v; }
    public function getRole(): ?string { return $this->role ?? null; }
    public function setRole(?string $v): void { $this->role = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getSocialLinks(): array { return $this->social_links ?? []; }
    public function setSocialLinks(array $v): void { $this->social_links = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
