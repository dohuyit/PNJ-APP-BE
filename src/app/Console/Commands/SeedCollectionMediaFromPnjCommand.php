<?php

namespace App\Console\Commands;

use App\Models\File;
use App\Models\ProductCollection;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use MongoDB\BSON\ObjectId;

class SeedCollectionMediaFromPnjCommand extends Command
{
    protected $signature = 'pnj:seed-collection-media';
    protected $description = 'Upsert 8 BST từ pnj.com.vn (scrape bằng Playwright): download cover, upsert theo slug.';

    private array $collections = [
        ['slug' => 'vang-thoi-trang',      'name' => 'Vàng Thời Trang',       'cover' => 'https://cdn.pnj.io/images/promo/310/vang-thoi-trang-1200x1200.png',       'sort' => 1],
        ['slug' => 'shine-on',             'name' => 'Shine On',               'cover' => 'https://cdn.pnj.io/images/promo/309/shine-on-t8-26--1200x1200.png',       'sort' => 2],
        ['slug' => 'cot-moc-vang-son',     'name' => 'Cột Mốc Vàng Son',      'cover' => 'https://cdn.pnj.io/images/promo/314/cmvs-t11-26-1x1.png',                 'sort' => 3],
        ['slug' => 'one-piece-pnj',        'name' => 'One Piece | PNJ',       'cover' => 'https://cdn.pnj.io/images/promo/315/OnePiece-PNJ-1200x1200_13.png',       'sort' => 4],
        ['slug' => 'my-little-pony-pnj',   'name' => 'My Little Pony | PNJ',  'cover' => 'https://cdn.pnj.io/images/promo/315/KV_MLP_1200x1200.png',                'sort' => 5],
        ['slug' => 'phu-the',              'name' => 'Phu Thê',                'cover' => 'https://cdn.pnj.io/images/promo/300/HOMEPAGE_PHU_THE-1-1.png',            'sort' => 6],
        ['slug' => 'la-ngoc-canh-vang',    'name' => 'Lá Ngọc Cành Vàng',     'cover' => 'https://cdn.pnj.io/images/promo/310/28-08-26-LNCV-KV_1x1.png',            'sort' => 7],
        ['slug' => 'nguyet-man-y-vien',    'name' => 'Nguyệt Mãn Ý Viên',     'cover' => 'https://cdn.pnj.io/images/promo/313/nguyet-man-y-vien-t10-26-1-1__1_.png', 'sort' => 8],
    ];

    public function handle(): int
    {
        $now = Carbon::now()->getTimestamp();
        $touched = 0;

        foreach ($this->collections as $cfg) {
            $coverId = $this->ingestOne($cfg['cover'], 'collection-cover-', $now);
            if (!$coverId) {
                $this->warn("  ↷ {$cfg['slug']} — download cover fail");
                continue;
            }

            $existing = ProductCollection::where('slug', $cfg['slug'])->first();
            if ($existing) {
                DB::table('collections')->where('_id', $existing->getId())->update([
                    'name' => $cfg['name'],
                    'cover_file_id' => $coverId,
                    'sort' => $cfg['sort'],
                    'status' => ProductCollection::STATUS_ACTIVE,
                    'updated_at' => $now,
                ]);
                $this->info("  ✓ upd {$cfg['slug']}");
            } else {
                DB::table('collections')->insert([
                    '_id' => new ObjectId(),
                    'name' => $cfg['name'],
                    'slug' => $cfg['slug'],
                    'brand_id' => null,
                    'description' => null,
                    'cover_file_id' => $coverId,
                    'banner_file_ids' => [],
                    'launch_date' => null,
                    'is_wedding' => false,
                    'is_new_badge' => true,
                    'sort' => $cfg['sort'],
                    'status' => ProductCollection::STATUS_ACTIVE,
                    'seo' => [],
                    'created_by' => null,
                    'updated_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $this->info("  + new {$cfg['slug']}");
            }
            $touched++;
        }

        $this->info("Done. {$touched} collection(s) upserted.");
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
        $folder = '/commerce/collections';
        $relPath = $folder . '/' . $hashedName;

        Storage::disk('local')->put('commerce/collections/' . $hashedName, $bin, 'public');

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
            'folder_level_2' => 'collections',
            'folder_level_3' => null,
            'full_path' => $relPath,
            'source' => File::SOURCE_COLLECTION,
            'collection' => File::SOURCE_COLLECTION,
            'service_code' => File::SERVICE_CODE_LANDING,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        return $id;
    }
}
