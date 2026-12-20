<?php

namespace App\Console\Commands;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\File;
use App\Models\Post;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use MongoDB\BSON\ObjectId;

/**
 * Tải ảnh thật từ pnj.com.vn → ghi vào `storage/app/private/pnj-scrape/`
 * + `files` → gán vào hero banners + thumbnail của post featured.
 * Idempotent: mỗi lần chạy xoá trước rồi làm lại.
 *   php artisan pnj:fill-media
 */
class FillPnjMediaCommand extends Command
{
    protected $signature = 'pnj:fill-media';
    protected $description = 'Scrape hero banners + blog thumbnails từ pnj.com.vn, link vào DB.';

    /** @var list<array{src:string,title:string,link:string}> */
    private array $heroes = [
        ['src' => 'https://cdn.pnj.io/images/promo/315/ctr-thang-12-26-1972x640_KPN.png',          'title' => 'Chương trình Trang sức tháng 12',       'link' => 'https://www.pnj.com.vn/trang-suc-thang-12'],
        ['src' => 'https://cdn.pnj.io/images/promo/315/hssv-t11-26-1972x640_CTA.png',              'title' => 'Đặc quyền Học sinh — Sinh viên',        'link' => 'https://www.pnj.com.vn/page/dacquyensinhvien'],
        ['src' => 'https://cdn.pnj.io/images/promo/314/BANNER_WEDDING__1972x640_CTA.png',          'title' => 'PNJ Wedding 2026',                      'link' => 'https://cw2026.pnj.com.vn/'],
        ['src' => 'https://cdn.pnj.io/images/promo/311/14092026-pqt-1972x640_CTA.png',             'title' => 'Phiếu quà tặng PNJ',                    'link' => 'https://www.pnj.com.vn/dich-vu/phieu-qua-tang/'],
        ['src' => 'https://cdn.pnj.io/images/promo/264/PNJ_fast_2025-_banner-1972x640-CTA.png',    'title' => 'PNJ Fast — Giao hàng nhanh 3h',         'link' => 'https://www.pnj.com.vn/dich-vu-giao-hang-nhanh-pnjfast/'],
    ];

    /** @var list<array{src:string,title:string}> */
    private array $blogThumbs = [
        ['src' => 'https://www.pnj.com.vn/blog/wp-content/uploads/2026/12/thumbnail1.jpg',                              'title' => 'Gợi ý quà Giáng sinh 2026 cho người thương: Top phụ kiện STYLE by PNJ trendy'],
        ['src' => 'https://www.pnj.com.vn/blog/wp-content/uploads/2026/11/thumbnail1-1.png',                            'title' => 'Gợi ý Trang sức nam MANCODE by PNJ — Điểm nhấn cho chú rể ngày cưới'],
        ['src' => 'https://www.pnj.com.vn/blog/wp-content/uploads/2026/02/thumbnail1-4.jpg',                            'title' => 'Quà tặng Vàng 2026 — Trao gửi tâm ý, đón năm vẹn tròn'],
        ['src' => 'https://www.pnj.com.vn/blog/wp-content/uploads/2026/02/thumbnail1-5.jpg',                            'title' => 'Khai niên 2026 rạng ngời cùng đồng Vàng may mắn PNJ × Hello Kitty'],
        ['src' => 'https://www.pnj.com.vn/blog/wp-content/uploads/2026/05/Thumbnail-1_-600-x-315-2.png',                'title' => 'PNJ ra mắt BST Vàng kỷ niệm 0.1 chỉ 99,99% Kim Bảo Ngũ Hành'],
        ['src' => 'https://www.pnj.com.vn/blog/wp-content/uploads/2025/08/thumbnail1-1.jpg',                            'title' => 'BST Lá Ngọc Cành Vàng từ PNJ — Điểm nhấn rực rỡ cho nàng đẹp'],
        ['src' => 'https://www.pnj.com.vn/blog/wp-content/uploads/2021/06/Meo-lam-sach-trang-suc-1-696x522.png',        'title' => '5 mẹo làm sạch trang sức tại nhà cực đơn giản'],
    ];

    /** @var list<array{src:string,title:string}> */
    private array $productThumbs = [
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/310/sp-gnxmxmy018751-nhan-vang-416-10k-dinh-da-cz-pnj-1.png', 'title' => 'Nhẫn Vàng 10K đính đá CZ'],
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/309/sp-gmxmxmy010502-mat-day-chuyen-vang-416-10k-dinh-da-ecz-pnj-1.png', 'title' => 'Mặt dây chuyền Vàng 10K đính đá ECZ'],
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/315/sp-gn0000y004492-nhan-vang-75-18k-pnj-10.png', 'title' => 'Nhẫn Vàng 18K PNJ'],
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/312/sp-gc0000y000679-day-co-vang-y-75-18k-pnj-1.png', 'title' => 'Dây cổ Vàng Ý 18K'],
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/312/sp-gb0000y004083-bong-tai-vang-y-75-18k-pnj-1.png', 'title' => 'Bông tai Vàng Ý 18K'],
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/312/sp-gl0000w001901-lac-tay-vang-trang-y-75-18k-pnj-1.png', 'title' => 'Lắc tay Vàng Trắng Ý 18K'],
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/312/sp-gb0000w003196-bong-tai-vang-trang-y-75-18k-pnj-1.png', 'title' => 'Bông tai Vàng Trắng Ý 18K'],
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/311/sp-sl0000w060407-lac-tay-tre-em-bac-pnjsilver-1.png', 'title' => 'Lắc tay trẻ em Bạc PNJSilver'],
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/291/sp-gb0000w002908-bong-tai-vang-trang-y-75-18k-pnj-10.png', 'title' => 'Bông tai Vàng Trắng Ý 18K'],
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/290/sp-glxm00w000543-lac-tay-vang-trang-y-75-18k-dinh-da-ecz-pnj-1.png', 'title' => 'Lắc tay Vàng Trắng Ý 18K đính đá ECZ'],
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/289/sp-gnxm00w002172-nhan-vang-trang-y-75-18k-dinh-da-ecz-pnj-1.png', 'title' => 'Nhẫn Vàng Trắng Ý 18K đính đá ECZ'],
        ['src' => 'https://cdn.pnj.io/images/thumbnails/485/485/detailed/291/sp-gm0000w001331-mat-day-chuyen-vang-trang-y-10k-pnj-1.png', 'title' => 'Mặt dây chuyền Vàng Trắng 10K Hello Kitty'],
    ];

    /** @var list<array{src:string,title:string}> */
    private array $brandLogos = [
        ['src' => 'https://cdn.pnj.io/images/promo/286/PNJ_Arta_Master_KV_square.png', 'title' => 'ARTA by PNJ'],
        ['src' => 'https://cdn.pnj.io/images/promo/253/brand-PNJ.png', 'title' => 'PNJ Gold'],
        ['src' => 'https://cdn.pnj.io/images/promo/314/mancode-t11-26-MMQO.jpg', 'title' => 'MANCODE by PNJ'],
        ['src' => 'https://cdn.pnj.io/images/promo/284/style-t1-26-Artboard3.jpg', 'title' => 'STYLE by PNJ'],
        ['src' => 'https://cdn.pnj.io/images/promo/283/banner_web-1x1_disney.jpg', 'title' => 'Disney | PNJ'],
        ['src' => 'https://cdn.pnj.io/images/promo/283/banner_web-1x1_hlkt.jpg', 'title' => 'Hello Kitty | PNJ'],
    ];

    public function handle(): int
    {
        $now = Carbon::now()->getTimestamp();

        $this->info('Dọn pnj-scrape cũ (disk + files)…');
        Storage::disk('local')->deleteDirectory('pnj-scrape');
        DB::table('files')->where('folder_level_1', 'pnj-scrape')->delete();

        $heroIds = $this->ingest($this->heroes, File::SOURCE_BANNER, 'hero-', $now);
        $blogIds = $this->ingest($this->blogThumbs, File::SOURCE_POST, 'blog-', $now);
        $productIds = $this->ingest($this->productThumbs, File::SOURCE_PRODUCT, 'prod-', $now);
        $brandIds = $this->ingest($this->brandLogos, File::SOURCE_BRAND, 'brand-', $now);

        if (!$heroIds) {
            $this->error('Không tải được hero banner nào — dừng.');
            return self::FAILURE;
        }

        ## 1. Hero banners — xoá cũ, ghi mới
        DB::table('banners')->where('position', Banner::POSITION_HOME_HERO)->delete();
        foreach ($this->heroes as $i => $h) {
            if (!isset($heroIds[$i])) continue;
            DB::table('banners')->insert([
                '_id' => new ObjectId(),
                'position' => Banner::POSITION_HOME_HERO,
                'title' => $h['title'],
                'image_desktop_file_id' => $heroIds[$i],
                'image_mobile_file_id' => $heroIds[$i],
                'link_url' => $h['link'],
                'target_ids' => [],
                'region_codes' => [],
                'sort' => $i + 1,
                'start_at' => null,
                'end_at' => null,
                'status' => 'active',
                'click_count' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $this->info('✓ ' . count($heroIds) . ' hero banners.');

        ## 2. Blog thumbnails — gán vào post featured trước, thiếu thì lấy post thường
        $target = Post::where('status', Post::STATUS_PUBLISHED)->where('is_featured', true)
            ->orderBy('published_at', 'desc')->limit(count($blogIds))->get();
        if ($target->count() < count($blogIds)) {
            $extra = Post::where('status', Post::STATUS_PUBLISHED)
                ->where('is_featured', '!=', true)
                ->orderBy('published_at', 'desc')
                ->limit(count($blogIds) - $target->count())->get();
            $target = $target->concat($extra);
        }
        $patched = 0;
        foreach ($target->values() as $i => $post) {
            if (!isset($blogIds[$i])) break;
            DB::table('posts')->where('_id', $post->_id)->update([
                'thumbnail_file_id' => $blogIds[$i],
                'updated_at' => $now,
            ]);
            $patched++;
        }
        $this->info("✓ {$patched} post thumbnails.");

        ## 3. Product media — round-robin tất cả product active
        if ($productIds) {
            $products = Product::where('status', Product::STATUS_ACTIVE)->get();
            $n = count($productIds);
            foreach ($products->values() as $i => $prod) {
                $fileId = $productIds[$i % $n];
                DB::table('products')->where('_id', $prod->_id)->update([
                    'media_file_ids' => [$fileId],
                    'updated_at' => $now,
                ]);
            }
            $this->info("✓ patched media cho {$products->count()} products.");
        }

        ## 4. Brand logos — round-robin
        if ($brandIds) {
            $brands = Brand::where('status', Brand::STATUS_ACTIVE)->get();
            $n = count($brandIds);
            foreach ($brands->values() as $i => $b) {
                $fileId = $brandIds[$i % $n];
                DB::table('brands')->where('_id', $b->_id)->update([
                    'logo_file_id' => $fileId,
                    'updated_at' => $now,
                ]);
            }
            $this->info("✓ patched logo cho {$brands->count()} brands.");
        }

        return self::SUCCESS;
    }

    /**
     * Download list URL → disk + `files`. Trả về map index → ObjectId.
     * @param list<array{src:string,title?:string}> $items
     * @return array<int, ObjectId>
     */
    private function ingest(array $items, string $source, string $prefix, int $now): array
    {
        $out = [];
        foreach ($items as $i => $item) {
            $src = $item['src'];
            try {
                $resp = Http::withHeaders(['User-Agent' => 'Mozilla/5.0 PNJ-Seeder/1.0'])
                    ->timeout(25)->get($src);
            } catch (\Throwable $e) {
                $this->warn("  ✗ {$src} — " . $e->getMessage());
                continue;
            }
            if (!$resp->ok()) {
                $this->warn("  ✗ {$src} — HTTP {$resp->status()}");
                continue;
            }
            $bin = $resp->body();
            $ext = strtolower(pathinfo(parse_url($src, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION)) ?: 'jpg';
            $mime = $resp->header('Content-Type') ?: match ($ext) {
                'png' => 'image/png',
                'webp' => 'image/webp',
                default => 'image/jpeg',
            };
            $hashedName = $prefix . Str::random(24) . '.' . $ext;
            $relPath = '/pnj-scrape/' . $hashedName;
            Storage::disk('local')->put('pnj-scrape/' . $hashedName, $bin, 'public');
            Storage::disk('local')->setVisibility('pnj-scrape', 'public');

            $id = new ObjectId();
            DB::table('files')->insert([
                '_id' => $id,
                'uploader_id' => null,
                'status' => File::STATUS_SUCCESS,
                'original_name' => basename(parse_url($src, PHP_URL_PATH) ?: $src),
                'mime_type' => $mime,
                'size' => strlen($bin),
                'extension' => $ext,
                'folder_level_1' => 'pnj-scrape',
                'folder_level_2' => null,
                'folder_level_3' => null,
                'full_path' => $relPath,
                'source' => $source,
                'collection' => $source,
                'service_code' => File::SERVICE_CODE_LANDING,
                'alt_text' => $item['title'] ?? null,
                'title' => $item['title'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $out[$i] = $id;
            $this->line('  ✓ ' . basename(parse_url($src, PHP_URL_PATH) ?: $src));
        }
        return $out;
    }
}
