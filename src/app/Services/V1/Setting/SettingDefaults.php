<?php

namespace App\Services\V1\Setting;

use App\Models\Setting;
use App\Repositories\SettingRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Default content cho singleton Setting (key='site').
 *
 * Giá trị khởi tạo lấy từ mockup zeno-admin.html + brand guidelines. Admin có
 * thể overwrite mọi field qua /v1/setting/<section>/update. Các field dùng
 * file (og_image_id, favicon_id, logo_id) để null để admin upload sau.
 */
class SettingDefaults
{
    private const SITE_META = [
        'canonical_url' => 'https://zenodigital.vn/',
        'og_image_id' => null,
        'og_image_alt' => 'Zeno Digital — Agency tăng trưởng TikTok Shop & Thương mại điện tử',
        'og_description' => 'Zeno Digital đồng hành cùng 2,300+ nhãn hàng tăng trưởng bền vững trên TikTok Shop, Shopee, Lazada và các nền tảng social commerce.',
        'twitter_site' => '@zenodigital',
        'twitter_creator' => '',
        'theme_color' => '#E63946',
        'theme_color_dark' => '#0B1F3A',
        'alternates' => [],
        'geo' => [
            'region' => 'VN-HN',
            'placename' => 'Hà Nội',
            'lat' => '20.9211',
            'lng' => '105.6957',
        ],
        'zalo_oa_id' => '',
        'linkedin_owner' => '',
        'favicon_id' => null,
        'apple_touch_icon_id' => null,
    ];

    private const SEO_DEFAULTS = [
        'site_name' => 'Zeno Digital',
        'title_template' => '{page} | Zeno Digital',
        'default_description' => 'Agency chuyên vận hành TikTok Shop, livestream, performance marketing và cross-border Việt–Trung cho doanh nghiệp Việt.',
        'default_og_image_id' => null,
        'locale' => 'vi_VN',
        'language' => 'vi',
    ];

    private const VERIFICATION = [
        'google' => '',
        'bing' => '',
        'facebook_domain' => '',
        'zalo_domain' => '',
    ];

    private const SCHEMA_ORG = [
        'name' => 'Zeno Digital',
        'alternate_name' => ['Zeno', 'Zeno Digital Agency'],
        'legal_name' => 'Công ty TNHH Zeno Digital',
        'url' => 'https://zenodigital.vn/',
        'description' => 'Agency tăng trưởng TikTok Shop, Shopee và thương mại điện tử cho doanh nghiệp Việt Nam.',
        'founding_date' => '2017',
        'founding_location' => 'Hà Nội, Việt Nam',
        'founder' => 'Tống Quang Chiểu',
        'founder_title' => 'CEO & Founder',
        'employees' => '200+',
        'tax_id' => '',
        'duns' => '',
        'license' => '',
        'copyright' => '© Zeno Digital',
        'logo_id' => null,
        'price_range' => '$$',
        'same_as' => [
            'https://www.facebook.com/zenodigital',
            'https://www.linkedin.com/company/zenodigital',
        ],
        'knows_about' => [
            'TikTok Shop Operations',
            'TikTok Ads',
            'Livestream Commerce',
            'E-commerce Marketing',
            'Cross-border Commerce',
        ],
        'awards' => [],
        'services' => [],
    ];

    private const SITEMAP = [
        'images' => true,
        'types' => [
            ['collection' => 'pages', 'include' => true, 'priority' => 0.9, 'changefreq' => 'weekly'],
            ['collection' => 'articles', 'include' => true, 'priority' => 0.8, 'changefreq' => 'daily'],
            ['collection' => 'service_packages', 'include' => true, 'priority' => 0.8, 'changefreq' => 'monthly'],
            ['collection' => 'videos', 'include' => true, 'priority' => 0.7, 'changefreq' => 'weekly'],
            ['collection' => 'series', 'include' => true, 'priority' => 0.7, 'changefreq' => 'monthly'],
            ['collection' => 'legal_documents', 'include' => true, 'priority' => 0.3, 'changefreq' => 'yearly'],
        ],
    ];

    private const SEO_FILES_ROBOTS_TXT = <<<'TXT'
# Robots.txt — Zeno Digital
# Cho phép Google/Bing đọc toàn bộ website
User-agent: *
Allow: /

# Chặn các path admin & api nội bộ
Disallow: /admin/
Disallow: /api/

Sitemap: https://zenodigital.vn/sitemap.xml
TXT;

    private const FORM_OPTIONS = [
        'services' => [
            ['value' => 'tiktok-ads', 'label' => 'TikTok Ads', 'short_label' => 'TikTok Ads', 'enabled' => true, 'service_id' => null],
            ['value' => 'tiktok-shop', 'label' => 'Vận hành TikTok Shop', 'short_label' => 'TikTok Shop', 'enabled' => true, 'service_id' => null],
            ['value' => 'livestream', 'label' => 'Livestream commerce', 'short_label' => 'Livestream', 'enabled' => true, 'service_id' => null],
            ['value' => 'performance', 'label' => 'Performance marketing', 'short_label' => 'Performance', 'enabled' => true, 'service_id' => null],
            ['value' => 'cross-border', 'label' => 'Cross-border Việt–Trung', 'short_label' => 'Cross-border', 'enabled' => true, 'service_id' => null],
            ['value' => 'other', 'label' => 'Dịch vụ khác / tư vấn', 'short_label' => 'Khác', 'enabled' => true, 'service_id' => null],
        ],
        'budgets' => [
            ['value' => 'under-20', 'label' => 'Dưới 20 triệu', 'enabled' => true],
            ['value' => '20-50', 'label' => '20 – 50 triệu', 'enabled' => true],
            ['value' => '50-100', 'label' => '50 – 100 triệu', 'enabled' => true],
            ['value' => '100-plus', 'label' => 'Trên 100 triệu', 'enabled' => true],
            ['value' => 'unsure', 'label' => 'Chưa xác định', 'enabled' => true],
        ],
        'timelines' => [
            ['value' => 'immediate', 'label' => 'Ngay lập tức', 'enabled' => true],
            ['value' => 'this-month', 'label' => 'Trong tháng này', 'enabled' => true],
            ['value' => 'next-month', 'label' => 'Tháng sau', 'enabled' => true],
            ['value' => 'next-quarter', 'label' => 'Quý tới', 'enabled' => true],
        ],
    ];

    private const WEBHOOK = [
        'url' => '',
        'secret' => '',
        'enabled' => false,
    ];

    private const PLATFORM_CATEGORIES = [
        ['key' => 'policy', 'label' => 'Chính sách nền tảng', 'short_label' => 'Chính sách', 'icon' => 'report', 'mat_icon' => 'report', 'color' => '#3B82F6', 'text_color' => '#1E40AF', 'bg' => 'rgba(59,130,246,0.1)'],
        ['key' => 'ads', 'label' => 'Quảng cáo & Ads', 'short_label' => 'Ads', 'icon' => 'ads_click', 'mat_icon' => 'ads_click', 'color' => '#B71D2E', 'text_color' => '#B71D2E', 'bg' => 'rgba(230,57,70,0.1)'],
        ['key' => 'feature', 'label' => 'Tính năng mới', 'short_label' => 'Tính năng', 'icon' => 'new_releases', 'mat_icon' => 'new_releases', 'color' => '#10B981', 'text_color' => '#047857', 'bg' => 'rgba(16,185,129,0.1)'],
        ['key' => 'event', 'label' => 'Sự kiện & chiến dịch', 'short_label' => 'Sự kiện', 'icon' => 'event', 'mat_icon' => 'event', 'color' => '#8B5CF6', 'text_color' => '#6D28D9', 'bg' => 'rgba(139,92,246,0.1)'],
        ['key' => 'compliance', 'label' => 'Pháp lý & Compliance', 'short_label' => 'Compliance', 'icon' => 'verified', 'mat_icon' => 'verified', 'color' => '#6366F1', 'text_color' => '#4338CA', 'bg' => 'rgba(99,102,241,0.1)'],
    ];

    /** @return array{inserted: int, skipped: int, failed: int} */
    public static function ensure(SettingRepositoryInterface $repo): array
    {
        $inserted = 0;
        $skipped = 0;
        $failed = 0;
        $now = Carbon::now()->getTimestamp();

        try {
            $existing = $repo->getByConditions(['key' => Setting::KEY_SITE]);
            if ($existing !== null) {
                return ['inserted' => 0, 'skipped' => 1, 'failed' => 0];
            }

            $payload = self::buildPayload($now);
            $created = $repo->create($payload);
            $created !== null ? $inserted++ : $failed++;
        } catch (Throwable $e) {
            $failed++;
            Log::warning('[SettingDefaults] ensure failed', ['error' => $e->getMessage()]);
        }

        return compact('inserted', 'skipped', 'failed');
    }

    private static function buildPayload(int $now): array
    {
        return [
            'key' => Setting::KEY_SITE,
            'site_meta' => self::SITE_META,
            'seo_defaults' => self::SEO_DEFAULTS,
            'verification' => self::VERIFICATION,
            'schema_org' => self::SCHEMA_ORG,
            'sitemap' => self::SITEMAP,
            'seo_files' => [
                'robots_txt' => self::SEO_FILES_ROBOTS_TXT,
                'block_ai_bots' => false,
                'custom_routes' => [],
                'manual_urls' => [],
                'saved_at' => $now,
            ],
            'form_options' => self::FORM_OPTIONS,
            'webhook' => self::WEBHOOK,
            'platform_categories' => self::PLATFORM_CATEGORIES,
            'version' => 0,
            'last_change_id' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
}
