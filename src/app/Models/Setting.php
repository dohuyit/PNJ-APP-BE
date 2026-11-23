<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Cấu hình dùng chung. webhook và khoá bí mật chỉ đọc phía máy chủ, không trả về cho landing.
 * Mã theo dõi và JSON-LD schema tách thành collection riêng: scripts, schemas (UI cần CRUD, trạng thái, phiên bản).
 * platform_categories = [{key, label, short_label, icon, mat_icon, color, text_color, bg}]
 */
class Setting extends Model
{
    protected $table = 'settings';

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        '_id',
        'key', // duy nhất, = "site" (một document duy nhất)
        'site_meta', // {canonical_url, og_image_id → files, og_image_alt, og_description, twitter_site, twitter_creator, theme_color, theme_color_dark, alternates[{hreflang, href}], geo{region, placename, lat, lng}, zalo_oa_id, linkedin_owner, favicon_id → files, apple_touch_icon_id → files}
        'seo_defaults', // {site_name, title_template, default_description, default_og_image_id → files, locale, language}
        'verification', // {google, bing, facebook_domain, zalo_domain}
        'sitemap', // {images, types[{collection, include, priority, changefreq}]}
        'schema_org', // {name, alternate_name[], legal_name, url, description, founding_date, founding_location, founder, founder_title, employees, tax_id, duns, license, copyright, logo_id → files, price_range, same_as[], knows_about[], awards[], services[]}
        'form_options', // {services[{value, label, short_label, enabled, service_id}], budgets[{value, label, enabled}], timelines[{value, label, enabled}]}
        'webhook', // {url, secret, enabled} — chỉ phía máy chủ
        'seo_files', // {robots_txt, block_ai_bots, custom_routes, manual_urls[{id, url, changefreq, priority}], saved_at}
        'platform_categories', // danh mục của platform_updates
        'version',
        'last_change_id', // ref → users
        ## timestamps
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'webhook',
    ];

    public const string KEY_SITE = 'site';

    ## ---------------- Section (nhóm cài đặt, = tên field trong document "site") ----------------
    public const string SECTION_SITE_META = 'site_meta';
    public const string SECTION_SEO_DEFAULTS = 'seo_defaults';
    public const string SECTION_VERIFICATION = 'verification';
    public const string SECTION_SCHEMA_ORG = 'schema_org';
    public const string SECTION_SITEMAP = 'sitemap';
    public const string SECTION_SEO_FILES = 'seo_files';
    public const string SECTION_FORM_OPTIONS = 'form_options';
    public const string SECTION_WEBHOOK = 'webhook';
    public const string SECTION_PLATFORM_CATEGORIES = 'platform_categories';

    ## ---------------- Getters / Setters ----------------
    public function getId(): ?ObjectId
    {
        return new ObjectId($this->_id);
    }

    public function getSettingKey(): ?string
    {
        return $this->key ?? null;
    }

    public function setSettingKey(?string $key): void
    {
        $this->key = $key;
    }

    public function getSiteMeta(): array
    {
        return $this->site_meta ?? [];
    }

    public function setSiteMeta(array $site_meta): void
    {
        $this->site_meta = $site_meta;
    }

    public function getSeoDefaults(): array
    {
        return $this->seo_defaults ?? [];
    }

    public function setSeoDefaults(array $seo_defaults): void
    {
        $this->seo_defaults = $seo_defaults;
    }

    public function getVerification(): array
    {
        return $this->verification ?? [];
    }

    public function setVerification(array $verification): void
    {
        $this->verification = $verification;
    }

    public function getSitemap(): array
    {
        return $this->sitemap ?? [];
    }

    public function setSitemap(array $sitemap): void
    {
        $this->sitemap = $sitemap;
    }

    public function getSchemaOrg(): array
    {
        return $this->schema_org ?? [];
    }

    public function setSchemaOrg(array $schema_org): void
    {
        $this->schema_org = $schema_org;
    }

    public function getFormOptions(): array
    {
        return $this->form_options ?? [];
    }

    public function setFormOptions(array $form_options): void
    {
        $this->form_options = $form_options;
    }

    public function getWebhook(): array
    {
        return $this->webhook ?? [];
    }

    public function setWebhook(array $webhook): void
    {
        $this->webhook = $webhook;
    }

    public function getSeoFiles(): array
    {
        return $this->seo_files ?? [];
    }

    public function setSeoFiles(array $seo_files): void
    {
        $this->seo_files = $seo_files;
    }

    public function getPlatformCategories(): array
    {
        return $this->platform_categories ?? [];
    }

    public function setPlatformCategories(array $platform_categories): void
    {
        $this->platform_categories = $platform_categories;
    }

    public function getVersion(): int
    {
        return (int) ($this->version ?? 0);
    }

    public function setVersion(int $version): void
    {
        $this->version = $version;
    }

    public function getLastChangeId(): ?ObjectId
    {
        return BaseTransformer::normalizeId($this->last_change_id ?? null);
    }

    public function setLastChangeId(?ObjectId $last_change_id): void
    {
        $this->last_change_id = $last_change_id;
    }

    public function getCreatedAt(): ?int
    {
        return isset($this->created_at) ? (int) $this->created_at : null;
    }

    public function setCreatedAt($created_at): void
    {
        $this->created_at = $created_at;
    }

    public function getUpdatedAt(): ?int
    {
        return isset($this->updated_at) ? (int) $this->updated_at : null;
    }

    public function setUpdatedAt($updated_at): void
    {
        $this->updated_at = $updated_at;
    }
}
