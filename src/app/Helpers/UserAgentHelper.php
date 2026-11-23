<?php

namespace App\Helpers;

/**
 * Parse User-Agent + Client Hints để lấy {browser, os, kind, name} cho trang Phiên đăng nhập.
 *
 * Ưu tiên Client Hints (`sec-ch-ua*`) vì browser tự khai báo chính xác, không bị fake/UA Reduction.
 * Fallback regex `User-Agent` khi browser cũ không gửi Client Hints (Safari <16, Firefox).
 */
class UserAgentHelper
{
    /**
     * @param array $hints {ua: string, brands: string|null, platform: string|null, mobile: bool|null}
     * @return array {browser: string, os: string, kind: string, name: string}
     */
    public static function parse(array $hints): array
    {
        $ua = (string) ($hints['ua'] ?? '');
        $brands = (string) ($hints['brands'] ?? '');
        $platform = (string) ($hints['platform'] ?? '');
        $mobile = isset($hints['mobile']) ? (bool) $hints['mobile'] : null;

        $browser = self::detectBrowser($brands, $ua);
        $os = self::detectOs($platform, $ua);
        $kind = self::detectKind($mobile, $ua);
        $name = self::composeName($os, $browser, $kind);

        return compact('browser', 'os', 'kind', 'name');
    }

    /**
     * sec-ch-ua: "Chromium";v="154", "Google Chrome";v="154", "Not A(Brand";v="99"
     * → chọn brand có version thật, bỏ "Not A Brand" / "Chromium" (chọn brand sau).
     */
    private static function detectBrowser(string $brands, string $ua): string
    {
        if ($brands !== '') {
            preg_match_all('/"([^"]+)";v="([^"]+)"/', $brands, $matches, PREG_SET_ORDER);
            $candidates = [];
            foreach ($matches as $m) {
                $name = trim($m[1]);
                if (stripos($name, 'Not') !== false && stripos($name, 'Brand') !== false) {
                    continue;
                }
                $candidates[$name] = $m[2];
            }
            ## ưu tiên brand cụ thể (Google Chrome / Microsoft Edge / Opera) hơn Chromium
            foreach (['Google Chrome', 'Microsoft Edge', 'Opera', 'Brave', 'Vivaldi', 'Arc'] as $preferred) {
                if (isset($candidates[$preferred])) {
                    return $preferred . ' ' . $candidates[$preferred];
                }
            }
            if (!empty($candidates)) {
                $name = array_key_first($candidates);
                return $name . ' ' . $candidates[$name];
            }
        }

        ## Fallback regex UA (Safari / Firefox / Edge / Chrome)
        if (preg_match('/Edg\/([\d.]+)/', $ua, $m)) {
            return 'Microsoft Edge ' . self::major($m[1]);
        }
        if (preg_match('/OPR\/([\d.]+)/', $ua, $m)) {
            return 'Opera ' . self::major($m[1]);
        }
        if (preg_match('/Firefox\/([\d.]+)/', $ua, $m)) {
            return 'Firefox ' . self::major($m[1]);
        }
        if (preg_match('/Chrome\/([\d.]+)/', $ua, $m)) {
            return 'Chrome ' . self::major($m[1]);
        }
        if (preg_match('/Version\/([\d.]+).*Safari/', $ua, $m)) {
            return 'Safari ' . self::major($m[1]);
        }
        return 'Unknown';
    }

    /**
     * sec-ch-ua-platform: "macOS" | "Windows" | "Linux" | "Android" | "iOS" | "Chrome OS"
     * Fallback: regex UA.
     */
    private static function detectOs(string $platform, string $ua): string
    {
        $platform = trim($platform, " \t\"'");
        if ($platform !== '') {
            return $platform; // đã chuẩn hoá: macOS, Windows, iOS, Android, Linux, Chrome OS
        }
        if (preg_match('/Windows NT ([\d.]+)/', $ua, $m)) {
            $win = ['10.0' => '10/11', '6.3' => '8.1', '6.2' => '8', '6.1' => '7'];
            return 'Windows ' . ($win[$m[1]] ?? $m[1]);
        }
        if (preg_match('/Mac OS X ([\d_.]+)/', $ua, $m)) {
            return 'macOS ' . str_replace('_', '.', $m[1]);
        }
        if (stripos($ua, 'Android') !== false) {
            if (preg_match('/Android ([\d.]+)/', $ua, $m)) return 'Android ' . $m[1];
            return 'Android';
        }
        if (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false) {
            if (preg_match('/OS ([\d_]+)/', $ua, $m)) return 'iOS ' . str_replace('_', '.', $m[1]);
            return 'iOS';
        }
        if (stripos($ua, 'Linux') !== false) return 'Linux';
        return 'Unknown';
    }

    /**
     * sec-ch-ua-mobile: `?1` = mobile, `?0` = desktop
     * Fallback: UA chứa Mobile/iPhone/Android+Mobile.
     * Tablet (iPad / Android no Mobile) → 'tablet'.
     */
    private static function detectKind(?bool $mobile, string $ua): string
    {
        if (stripos($ua, 'iPad') !== false) return 'tablet';
        if (stripos($ua, 'Android') !== false && stripos($ua, 'Mobile') === false) return 'tablet';
        if ($mobile === true) return 'mobile';
        if ($mobile === false) return 'desktop';
        if (stripos($ua, 'Mobile') !== false || stripos($ua, 'iPhone') !== false) return 'mobile';
        return 'desktop';
    }

    /**
     * Ghép tên ngắn kiểu "Mac Chrome", "iPhone Safari", "Windows Edge".
     */
    private static function composeName(string $os, string $browser, string $kind): string
    {
        $osShort = match (true) {
            str_starts_with($os, 'macOS') => 'Mac',
            str_starts_with($os, 'Windows') => 'Windows',
            str_starts_with($os, 'iOS') => $kind === 'tablet' ? 'iPad' : 'iPhone',
            str_starts_with($os, 'Android') => $kind === 'tablet' ? 'Android Tablet' : 'Android',
            str_starts_with($os, 'Linux') => 'Linux',
            str_starts_with($os, 'Chrome OS') => 'Chromebook',
            default => $os,
        };
        $browserShort = preg_replace('/\s+[\d.]+$/', '', $browser);
        return trim($osShort . ' ' . $browserShort);
    }

    private static function major(string $version): string
    {
        return explode('.', $version)[0] ?? $version;
    }
}
