<?php

namespace App\Transformer;

use App\Models\File;
use App\Models\Setting;

class SettingRepositoryTransformer
{
    public static function getSettingDetail(Setting $setting, array $files = []): array
    {
        $siteMeta = (array) ($setting->getSiteMeta() ?? []);
        $siteMeta['og_image'] = self::convertFile($siteMeta['og_image_id'] ?? null, $files);
        $siteMeta['favicon'] = self::convertFile($siteMeta['favicon_id'] ?? null, $files);
        $siteMeta['apple_touch_icon'] = self::convertFile($siteMeta['apple_touch_icon_id'] ?? null, $files);

        $seoDefaults = (array) ($setting->getSeoDefaults() ?? []);
        $seoDefaults['default_og_image'] = self::convertFile($seoDefaults['default_og_image_id'] ?? null, $files);

        $schemaOrg = (array) ($setting->getSchemaOrg() ?? []);
        $schemaOrg['logo'] = self::convertFile($schemaOrg['logo_id'] ?? null, $files);

        $webhook = (array) ($setting->getWebhook() ?? []);
        if (!empty($webhook['secret'])) {
            $webhook['secret'] = substr((string) $webhook['secret'], 0, 6) . '***';
        }

        return [
            'site_meta' => $siteMeta,
            'seo_defaults' => $seoDefaults,
            'verification' => $setting->getVerification(),
            'sitemap' => $setting->getSitemap(),
            'schema_org' => $schemaOrg,
            'form_options' => $setting->getFormOptions(),
            'webhook' => $webhook,
            'seo_files' => $setting->getSeoFiles(),
            'platform_categories' => $setting->getPlatformCategories(),
            'version' => $setting->getVersion(),
            'updated_at' => $setting->getUpdatedAt(),
        ];
    }

    /** Lấy file theo id trong map rồi convert qua FileRepositoryTransformer; không có id / file đã xoá → null */
    private static function convertFile(mixed $fileId, array $files): ?array
    {
        $fileId = (string) $fileId;
        /** @var File|null $file */
        $file = $fileId !== '' ? ($files[$fileId] ?? null) : null;
        if (!$file) {
            return null;
        }
        return FileRepositoryTransformer::convertDetail($file);
    }
}
