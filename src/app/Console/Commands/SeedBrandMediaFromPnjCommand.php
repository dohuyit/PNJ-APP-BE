<?php

namespace App\Console\Commands;

use App\Models\Brand;
use App\Models\File;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use MongoDB\BSON\ObjectId;

class SeedBrandMediaFromPnjCommand extends Command
{
    protected $signature = 'pnj:seed-brand-media';
    protected $description = 'Tải logo + showcase + banner từ pnj.com.vn (đã scrape bằng Playwright), upload vào files, gán theo slug brand.';

    private array $sharedBanners = [
        'https://cdn.pnj.io/images/2026/11/MArvel-1200x450-CTA.png',
        'https://cdn.pnj.io/images/2026/08/10-U35-CAMPAIGN-18-08-26-1200X450KPN.jpg',
        'https://cdn.pnj.io/images/2026/12/1200x450_CTA_Son_Suong_Ngu_Phong_459.png',
        'https://cdn.pnj.io/images/2026/12/KV_OP_FEEDBACK_NGANG_WEB_newpng.png',
        'https://cdn.pnj.io/images/2026/12/MLP KV_1200X450_CTA.png',
    ];

    private array $brandMap = [
        'arta-by-pnj' => [
            'logo'     => 'https://cdn.pnj.io/images/2026/02/LOGO-ARTA-02-1.png',
            'showcase' => 'https://cdn.pnj.io/images/promo/286/PNJ_Arta_Master_KV_square.png',
            'banners'  => [
                'https://cdn.pnj.io/images/promo/287/arta-by-pnj-1200x450.png',
                'https://cdn.pnj.io/images/promo/315/1200x450_CTA_Son_Suong_Ngu_Phong_459.png',
                'https://cdn.pnj.io/images/promo/314/cmvs-t11-26-1200X450_CTA.png',
                'https://cdn.pnj.io/images/promo/313/nguyet-man-y-vien-t10-26-1200x450_CTA__2_.png',
            ],
        ],
        'pnj-gold' => [
            'logo'     => 'https://cdn.pnj.io/images/logo/pnj.com.vn.png',
            'showcase' => 'https://cdn.pnj.io/images/promo/253/brand-PNJ.png',
            'banners'  => [
                'https://cdn.pnj.io/images/promo/307/BST-Trau-cau-t7-26.jpg',
                'https://cdn.pnj.io/images/promo/307/Magnetique.pdf-t7-1200x450_c.png',
                'https://cdn.pnj.io/images/promo/307/BANNER_LDP_tohong-t7_CTA_-_2.png',
            ],
        ],
        'mancode-by-pnj' => [
            'logo'     => 'https://cdn.pnj.io/images/2023/brand-search-bar/Mancode_Logo1.svg',
            'showcase' => 'https://cdn.pnj.io/images/promo/314/mancode-t11-26-MMQO.jpg',
            'banners'  => [
                'https://cdn.pnj.io/images/promo/314/mancode-t11-26-COVER.jpg',
            ],
        ],
        'style-by-pnj' => [
            'logo'     => 'https://cdn.pnj.io/images/image-update/2021/tab-sale-v2/style-logo_1.svg',
            'showcase' => 'https://cdn.pnj.io/images/promo/284/style-t1-26-Artboard3.jpg',
            'banners'  => [
                'https://cdn.pnj.io/images/promo/271/BANNER_WEB_STYLE_1200X450_CTA.png',
                'https://cdn.pnj.io/images/promo/310/vang-thoi-trang-1200_x450_CTAab.png',
                'https://cdn.pnj.io/images/promo/286/lavau-1200_x_450.png',
                'https://cdn.pnj.io/images/promo/309/shine-on-t8-26-1200_x450_CTA.png',
                'https://cdn.pnj.io/images/promo/286/1200_x_450_-_Berry_Boo_-_CTA.png',
                'https://cdn.pnj.io/images/promo/283/BST_bloomie-15-01-26-1200_x_450_-_CTA_v1.png',
            ],
        ],
        'disney-pnj' => [
            'logo'     => 'https://cdn.pnj.io/images/image-update/2021/tab-sale-v2/pnj disney-01.png',
            'showcase' => 'https://cdn.pnj.io/images/promo/283/banner_web-1x1_disney.jpg',
            'banners'  => [
                'https://cdn.pnj.io/images/promo/303/BST_Toy_Story_KV_ngang_1200x450.png',
                'https://cdn.pnj.io/images/promo/286/BST_The_Jewel_of_My_HeartPost1_1200x450CTA.png',
                'https://cdn.pnj.io/images/promo/283/Mickey_1200x450px_CTA_-15-01-26.png',
            ],
        ],
        'sanrio-pnj' => [
            'logo'     => 'https://cdn.pnj.io/images/2023/04/hello-kitty/sanrio1.svg',
            'showcase' => 'https://cdn.pnj.io/images/promo/283/banner_web-1x1_hlkt.jpg',
            'banners'  => [
                'https://cdn.pnj.io/images/promo/299/sanrio-FRAME13_1200x450_CTA_.png',
                'https://cdn.pnj.io/images/promo/274/10-11-25-HELLO_KITTY_SIZE_NGANG_CTA_0611.jpg',
                'https://cdn.pnj.io/images/promo/285/HelloKitty_1200x450pxCTA-30-01-26.png',
            ],
        ],
    ];

    public function handle(): int
    {
        $now = Carbon::now()->getTimestamp();
        $touched = 0;

        foreach ($this->brandMap as $slug => $cfg) {
            $brand = Brand::where('slug', $slug)->first();
            if (!$brand) {
                $this->warn("  ↷ bỏ qua: không tìm thấy brand slug={$slug}");
                continue;
            }

            $logoId = $this->ingestOne($cfg['logo'] ?? null, 'brand-logo-', $now);
            $showcaseId = $this->ingestOne($cfg['showcase'] ?? null, 'brand-showcase-', $now);
            $allBanners = array_merge($cfg['banners'] ?? [], $this->sharedBanners);
            $bannerIds = [];
            foreach ($allBanners as $banner) {
                $bid = $this->ingestOne($banner, 'brand-banner-', $now);
                if ($bid) { $bannerIds[] = $bid; }
            }

            $update = ['updated_at' => $now];
            if ($logoId) { $update['logo_file_id'] = $logoId; }
            if ($showcaseId) { $update['showcase_image_file_id'] = $showcaseId; }
            if ($bannerIds) { $update['cover_file_ids'] = $bannerIds; }

            if (count($update) > 1) {
                DB::table('brands')->where('_id', $brand->_id)->update($update);
                $touched++;
                $this->info("  ✓ {$slug} — logo:" . ($logoId ? 'Y' : '-') . " showcase:" . ($showcaseId ? 'Y' : '-') . " banners:" . count($bannerIds));
            } else {
                $this->warn("  ↷ {$slug} — không có ảnh nào download được");
            }
        }

        $this->info("Done. {$touched} brand(s) updated.");
        return self::SUCCESS;
    }

    private function ingestOne(?string $src, string $prefix, int $now): ?ObjectId
    {
        if (!$src) { return null; }
        try {
            $resp = Http::withHeaders(['User-Agent' => 'Mozilla/5.0 PNJ-Seeder/1.0'])
                ->timeout(30)->get($src);
        } catch (\Throwable $e) {
            $this->warn("    ✗ {$src} — " . $e->getMessage());
            return null;
        }
        if (!$resp->ok()) {
            $this->warn("    ✗ {$src} — HTTP {$resp->status()}");
            return null;
        }

        $bin = $resp->body();
        $ext = strtolower(pathinfo(parse_url($src, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION)) ?: 'jpg';
        $mime = $resp->header('Content-Type') ?: match ($ext) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            default => 'image/jpeg',
        };
        $hashedName = $prefix . Str::random(24) . '.' . $ext;
        $folder = '/commerce/brands';
        $relPath = $folder . '/' . $hashedName;

        Storage::disk('local')->put('commerce/brands/' . $hashedName, $bin, 'public');

        $id = new ObjectId();
        DB::table('files')->insert([
            '_id' => $id,
            'uploader_id' => null,
            'status' => File::STATUS_SUCCESS,
            'original_name' => basename(parse_url($src, PHP_URL_PATH) ?: $src),
            'mime_type' => $mime,
            'size' => strlen($bin),
            'extension' => $ext,
            'folder_level_1' => 'commerce',
            'folder_level_2' => 'brands',
            'folder_level_3' => null,
            'full_path' => $relPath,
            'source' => File::SOURCE_BRAND,
            'collection' => File::SOURCE_BRAND,
            'service_code' => File::SERVICE_CODE_LANDING,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        return $id;
    }
}
