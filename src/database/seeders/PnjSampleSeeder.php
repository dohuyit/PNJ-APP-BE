<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeSet;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Faq;
use App\Models\File;
use App\Models\GoldPrice;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\ProductLine;
use App\Models\Promotion;
use App\Models\Role;
use App\Models\Store;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use MongoDB\BSON\ObjectId;

/**
 * Seed sample data cho PNJ e-commerce.
 * Idempotent: xoá dữ liệu cũ trước khi insert (reset dev DB).
 * Chạy: php artisan db:seed
 */
class PnjSampleSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now()->getTimestamp();

        ## 0. Reset — xoá hết data mẫu cũ (giữ users+roles+settings nếu đã tạo)
        $tables = [
            'brands', 'categories', 'collections', 'product_lines', 'products',
            'attributes', 'attribute_sets', 'post_categories', 'posts', 'banners',
            'stores', 'faqs', 'pages', 'gold_prices', 'promotions', 'customers',
            'files',
        ];
        foreach ($tables as $t) {
            DB::table($t)->truncate();
        }

        ## 1. Admin user (role super_admin có sẵn sau khi login — ở đây seed trước)
        DB::table('roles')->where('key', Role::KEY_SUPER_ADMIN)->delete();
        $superRoleId = new ObjectId();
        DB::table('roles')->insert([
            '_id' => $superRoleId,
            'key' => Role::KEY_SUPER_ADMIN,
            'name' => 'Super Admin',
            'description' => 'Toàn quyền',
            'color' => 'red',
            'icon' => 'i-workspace-premium',
            'locked' => true,
            'permissions' => [],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('users')->where('email', 'admin@pnj.local')->delete();
        User::create([
            'name' => 'PNJ Admin',
            'email' => 'admin@pnj.local',
            'password' => Hash::make('password'),
            'role_id' => $superRoleId,
            'status' => User::STATUS_ACTIVE,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('users')->where('email', 'dohuy@pnj.com.vn')->delete();
        User::create([
            'name' => 'Do Huy',
            'email' => 'dohuy@pnj.com.vn',
            'password' => Hash::make('dohuy123'),
            'role_id' => $superRoleId,
            'status' => User::STATUS_ACTIVE,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        ## 2. Files — ảnh sample từ unsplash (CDN URL thật, FE hiện thị được)
        $filePresets = [
            ['name' => 'banner-hero-1', 'url' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=1600&q=80'],
            ['name' => 'banner-hero-2', 'url' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=1600&q=80'],
            ['name' => 'banner-promo-1', 'url' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=1200&q=80'],
            ['name' => 'brand-logo-pnj', 'url' => 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=400&q=80'],
            ['name' => 'brand-logo-style', 'url' => 'https://images.unsplash.com/photo-1588444837495-c6cfeb53f32d?w=400&q=80'],
            ['name' => 'brand-logo-disney', 'url' => 'https://images.unsplash.com/photo-1600721391776-b5cd0e0048f9?w=400&q=80'],
            ['name' => 'cat-nhan', 'url' => 'https://images.unsplash.com/photo-1603974372039-adc49044b6bd?w=600&q=80'],
            ['name' => 'cat-day-chuyen', 'url' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=600&q=80'],
            ['name' => 'cat-bong-tai', 'url' => 'https://images.unsplash.com/photo-1535556116002-6281ff3e9f36?w=600&q=80'],
            ['name' => 'cat-vong', 'url' => 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=600&q=80'],
            ['name' => 'col-wedding', 'url' => 'https://images.unsplash.com/photo-1544376664-80b17f09d399?w=1200&q=80'],
            ['name' => 'col-luna', 'url' => 'https://images.unsplash.com/photo-1507290439931-a861b5a38200?w=1200&q=80'],
            ['name' => 'prod-nhan-1', 'url' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=800&q=80'],
            ['name' => 'prod-nhan-2', 'url' => 'https://images.unsplash.com/photo-1603974372039-adc49044b6bd?w=800&q=80'],
            ['name' => 'prod-day-1', 'url' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=800&q=80'],
            ['name' => 'prod-day-2', 'url' => 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=800&q=80'],
            ['name' => 'prod-vong-1', 'url' => 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=800&q=80'],
            ['name' => 'prod-bong-1', 'url' => 'https://images.unsplash.com/photo-1535556116002-6281ff3e9f36?w=800&q=80'],
            ['name' => 'prod-mat-day-1', 'url' => 'https://images.unsplash.com/photo-1588444837495-c6cfeb53f32d?w=800&q=80'],
            ['name' => 'post-thumb-1', 'url' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=900&q=80'],
            ['name' => 'post-thumb-2', 'url' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=900&q=80'],
            ['name' => 'post-thumb-3', 'url' => 'https://images.unsplash.com/photo-1544376664-80b17f09d399?w=900&q=80'],
            ['name' => 'post-thumb-4', 'url' => 'https://images.unsplash.com/photo-1603974372039-adc49044b6bd?w=900&q=80'],
            ['name' => 'post-thumb-5', 'url' => 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=900&q=80'],
            ['name' => 'line-vangta', 'url' => 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=1200&q=80'],
            ['name' => 'line-kimcuong', 'url' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=1200&q=80'],
        ];
        $files = [];
        foreach ($filePresets as $f) {
            $id = new ObjectId();
            DB::table('files')->insert([
                '_id' => $id,
                'name' => $f['name'],
                'original_name' => $f['name'] . '.jpg',
                'folder' => 'seed',
                'kind' => 'image',
                'url' => $f['url'],
                'thumbnail_url' => $f['url'],
                'mime_type' => 'image/jpeg',
                'size_bytes' => 100000,
                'width' => 1600,
                'height' => 1200,
                'tags' => ['seed'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $files[$f['name']] = $id;
        }

        ## 3. Brands
        $brandPresets = [
            ['name' => 'PNJ Gold', 'slug' => 'pnj-gold', 'group' => Brand::GROUP_PRODUCT, 'origin' => null, 'is_featured' => true, 'is_new_badge' => false, 'sort' => 1, 'logo' => 'brand-logo-pnj'],
            ['name' => 'STYLE by PNJ', 'slug' => 'style-by-pnj', 'group' => Brand::GROUP_PRODUCT, 'origin' => Brand::ORIGIN_FASHION, 'is_featured' => true, 'is_new_badge' => true, 'sort' => 2, 'logo' => 'brand-logo-style'],
            ['name' => 'Disney | PNJ', 'slug' => 'disney-pnj', 'group' => Brand::GROUP_PARTNERSHIP, 'origin' => null, 'is_featured' => true, 'is_new_badge' => false, 'sort' => 3, 'logo' => 'brand-logo-disney'],
            ['name' => 'Sanrio | PNJ', 'slug' => 'sanrio-pnj', 'group' => Brand::GROUP_PARTNERSHIP, 'origin' => Brand::ORIGIN_JAPAN, 'is_featured' => true, 'is_new_badge' => true, 'sort' => 4, 'logo' => 'brand-logo-style'],
            ['name' => 'Rado', 'slug' => 'rado', 'group' => Brand::GROUP_WATCH_MAKER, 'origin' => Brand::ORIGIN_SWISS, 'is_featured' => false, 'is_new_badge' => false, 'sort' => 5, 'logo' => 'brand-logo-pnj'],
            ['name' => 'Citizen', 'slug' => 'citizen', 'group' => Brand::GROUP_WATCH_MAKER, 'origin' => Brand::ORIGIN_JAPAN, 'is_featured' => false, 'is_new_badge' => false, 'sort' => 6, 'logo' => 'brand-logo-pnj'],
        ];
        $brands = [];
        foreach ($brandPresets as $b) {
            $id = new ObjectId();
            DB::table('brands')->insert([
                '_id' => $id,
                'name' => $b['name'],
                'slug' => $b['slug'],
                'logo_file_id' => $files[$b['logo']] ?? null,
                'description' => 'Thương hiệu ' . $b['name'],
                'group' => $b['group'],
                'origin' => $b['origin'],
                'is_new_badge' => $b['is_new_badge'],
                'is_featured' => $b['is_featured'],
                'sort' => $b['sort'],
                'status' => Brand::STATUS_ACTIVE,
                'seo' => ['title' => $b['name'] . ' - PNJ', 'description' => 'Khám phá ' . $b['name']],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $brands[$b['slug']] = ['id' => $id, 'name' => $b['name'], 'slug' => $b['slug']];
        }

        ## 4. Categories — flat (no tree depth for simplicity), đủ các loại chính
        $categoryPresets = [
            ['name' => 'Nhẫn', 'slug' => 'nhan', 'type' => Category::TYPE_JEWELRY, 'audiences' => ['female', 'male'], 'is_featured' => true, 'sort' => 1, 'thumbnail' => 'cat-nhan'],
            ['name' => 'Dây chuyền', 'slug' => 'day-chuyen', 'type' => Category::TYPE_JEWELRY, 'audiences' => ['female'], 'is_featured' => true, 'sort' => 2, 'thumbnail' => 'cat-day-chuyen'],
            ['name' => 'Bông tai', 'slug' => 'bong-tai', 'type' => Category::TYPE_JEWELRY, 'audiences' => ['female'], 'is_featured' => true, 'sort' => 3, 'thumbnail' => 'cat-bong-tai'],
            ['name' => 'Vòng - Lắc', 'slug' => 'vong-lac', 'type' => Category::TYPE_JEWELRY, 'audiences' => ['female', 'male'], 'is_featured' => true, 'sort' => 4, 'thumbnail' => 'cat-vong'],
            ['name' => 'Mặt dây', 'slug' => 'mat-day', 'type' => Category::TYPE_JEWELRY, 'audiences' => ['female'], 'is_featured' => false, 'sort' => 5, 'thumbnail' => 'cat-day-chuyen'],
            ['name' => 'Kim cương viên', 'slug' => 'kim-cuong-vien', 'type' => Category::TYPE_DIAMOND, 'audiences' => ['unisex'], 'is_featured' => true, 'sort' => 6, 'thumbnail' => 'cat-nhan'],
            ['name' => 'Đồng hồ', 'slug' => 'dong-ho', 'type' => Category::TYPE_WATCH, 'audiences' => ['male', 'female'], 'is_featured' => false, 'sort' => 7, 'thumbnail' => 'cat-vong'],
            ['name' => 'Quà tặng', 'slug' => 'qua-tang', 'type' => Category::TYPE_GIFT, 'audiences' => ['unisex'], 'is_featured' => false, 'sort' => 8, 'thumbnail' => 'cat-bong-tai'],
        ];
        $categories = [];
        foreach ($categoryPresets as $c) {
            $id = new ObjectId();
            DB::table('categories')->insert([
                '_id' => $id,
                'name' => $c['name'],
                'slug' => $c['slug'],
                'parent_id' => null,
                'ancestors' => [],
                'path' => '/' . $c['slug'],
                'type' => $c['type'],
                'audiences' => $c['audiences'],
                'thumbnail_file_id' => $files[$c['thumbnail']] ?? null,
                'banner_file_ids' => [$files['banner-hero-1']],
                'description' => 'Bộ sưu tập ' . $c['name'] . ' PNJ chính hãng.',
                'filter_codes' => ['material', 'gold_karat', 'main_stone'],
                'default_sort' => Category::SORT_BEST_SELLING,
                'sort' => $c['sort'],
                'status' => Category::STATUS_ACTIVE,
                'is_featured' => $c['is_featured'],
                'seo' => ['title' => $c['name'] . ' PNJ', 'description' => 'Khám phá ' . $c['name']],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $categories[$c['slug']] = ['id' => $id, 'name' => $c['name'], 'slug' => $c['slug']];
        }

        ## 5. Collections
        $collectionPresets = [
            ['name' => 'True Love Wedding', 'slug' => 'true-love-wedding', 'brand' => 'pnj-gold', 'is_wedding' => true, 'is_new_badge' => false, 'cover' => 'col-wedding', 'sort' => 1],
            ['name' => 'Luna Moonlight', 'slug' => 'luna-moonlight', 'brand' => 'style-by-pnj', 'is_wedding' => false, 'is_new_badge' => true, 'cover' => 'col-luna', 'sort' => 2],
            ['name' => 'Golden Blossom', 'slug' => 'golden-blossom', 'brand' => 'pnj-gold', 'is_wedding' => false, 'is_new_badge' => true, 'cover' => 'col-wedding', 'sort' => 3],
            ['name' => 'Disney Princess', 'slug' => 'disney-princess', 'brand' => 'disney-pnj', 'is_wedding' => false, 'is_new_badge' => false, 'cover' => 'col-luna', 'sort' => 4],
        ];
        $collections = [];
        foreach ($collectionPresets as $c) {
            $id = new ObjectId();
            DB::table('collections')->insert([
                '_id' => $id,
                'name' => $c['name'],
                'slug' => $c['slug'],
                'brand_id' => $brands[$c['brand']]['id'] ?? null,
                'description' => 'Bộ sưu tập ' . $c['name'],
                'cover_file_id' => $files[$c['cover']] ?? null,
                'banner_file_ids' => [$files['banner-hero-2']],
                'launch_date' => $now - (86400 * 30),
                'is_wedding' => $c['is_wedding'],
                'is_new_badge' => $c['is_new_badge'],
                'sort' => $c['sort'],
                'status' => ProductCollection::STATUS_ACTIVE,
                'seo' => ['title' => $c['name']],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $collections[$c['slug']] = $id;
        }

        ## 6. Product Lines
        $linePresets = [
            ['name' => 'Vàng ta 24K', 'slug' => 'vang-ta-24k', 'short' => 'Vàng nguyên chất 9999, giữ giá theo thời gian.', 'is_featured_home' => true, 'sort' => 1, 'banner' => 'line-vangta'],
            ['name' => 'Kim cương GIA', 'slug' => 'kim-cuong-gia', 'short' => 'Viên kim cương cao cấp kiểm định GIA chứng nhận.', 'is_featured_home' => true, 'sort' => 2, 'banner' => 'line-kimcuong'],
            ['name' => 'Trang sức Ý', 'slug' => 'trang-suc-y', 'short' => 'Thiết kế tinh xảo cảm hứng từ Phục Hưng.', 'is_featured_home' => true, 'sort' => 3, 'banner' => 'line-vangta'],
            ['name' => 'Ngọc trai', 'slug' => 'ngoc-trai', 'short' => 'Ngọc trai biển cao cấp.', 'is_featured_home' => false, 'sort' => 4, 'banner' => 'line-vangta'],
        ];
        $lines = [];
        foreach ($linePresets as $l) {
            $id = new ObjectId();
            DB::table('product_lines')->insert([
                '_id' => $id,
                'name' => $l['name'],
                'slug' => $l['slug'],
                'short_description' => $l['short'],
                'banner_file_id' => $files[$l['banner']] ?? null,
                'is_featured_home' => $l['is_featured_home'],
                'sort' => $l['sort'],
                'status' => ProductLine::STATUS_ACTIVE,
                'seo' => ['title' => $l['name']],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $lines[$l['slug']] = ['id' => $id, 'name' => $l['name'], 'slug' => $l['slug']];
        }

        ## 7. Attributes
        $attrPresets = [
            ['code' => 'material', 'name' => 'Chất liệu', 'input_type' => Attribute::INPUT_SELECT, 'options' => [['value' => 'gold', 'label' => 'Vàng', 'color_hex' => '#D4AF37'], ['value' => 'silver', 'label' => 'Bạc', 'color_hex' => '#C0C0C0'], ['value' => 'platinum', 'label' => 'Bạch kim', 'color_hex' => '#E5E4E2']], 'filter_display' => Attribute::FILTER_COLOR, 'sort' => 1],
            ['code' => 'gold_karat', 'name' => 'Tuổi vàng', 'input_type' => Attribute::INPUT_SELECT, 'options' => [['value' => '24k', 'label' => '24K'], ['value' => '18k', 'label' => '18K'], ['value' => '14k', 'label' => '14K'], ['value' => '10k', 'label' => '10K']], 'filter_display' => Attribute::FILTER_CHIP, 'sort' => 2],
            ['code' => 'main_stone', 'name' => 'Đá chính', 'input_type' => Attribute::INPUT_SELECT, 'options' => [['value' => 'diamond', 'label' => 'Kim cương'], ['value' => 'ruby', 'label' => 'Ruby'], ['value' => 'sapphire', 'label' => 'Sapphire'], ['value' => 'pearl', 'label' => 'Ngọc trai']], 'filter_display' => Attribute::FILTER_CHIP, 'sort' => 3],
            ['code' => 'ring_size', 'name' => 'Size nhẫn', 'input_type' => Attribute::INPUT_SELECT, 'options' => array_map(fn($s) => ['value' => (string) $s, 'label' => 'Size ' . $s], range(5, 13)), 'filter_display' => Attribute::FILTER_CHIP, 'sort' => 4, 'is_variant_axis' => true],
        ];
        $attrs = [];
        foreach ($attrPresets as $a) {
            $id = new ObjectId();
            DB::table('attributes')->insert([
                '_id' => $id,
                'code' => $a['code'],
                'name' => $a['name'],
                'input_type' => $a['input_type'],
                'unit' => null,
                'options' => $a['options'],
                'is_filterable' => true,
                'is_visible_on_detail' => true,
                'is_variant_axis' => $a['is_variant_axis'] ?? false,
                'filter_display' => $a['filter_display'],
                'sort' => $a['sort'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $attrs[$a['code']] = $id;
        }

        ## 8. AttributeSet — "Trang sức cơ bản"
        $asId = new ObjectId();
        DB::table('attribute_sets')->insert([
            '_id' => $asId,
            'name' => 'Trang sức cơ bản',
            'attributes' => [
                ['attribute_id' => $attrs['material'], 'code' => 'material', 'required' => true, 'sort' => 1],
                ['attribute_id' => $attrs['gold_karat'], 'code' => 'gold_karat', 'required' => false, 'sort' => 2],
                ['attribute_id' => $attrs['main_stone'], 'code' => 'main_stone', 'required' => false, 'sort' => 3],
                ['attribute_id' => $attrs['ring_size'], 'code' => 'ring_size', 'required' => false, 'sort' => 4],
            ],
            'sort' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        ## 9. Products — 16 sản phẩm phủ các flag (featured/bestseller/new/on-sale)
        $productPresets = [
            ## Nhẫn
            ['code' => 'GNV0001', 'name' => 'Nhẫn vàng 18K đính kim cương Luna', 'slug' => 'nhan-vang-18k-luna', 'category' => 'nhan', 'brand' => 'style-by-pnj', 'line' => 'kim-cuong-gia', 'collection' => 'luna-moonlight', 'audiences' => ['female'], 'price_min' => 8500000, 'price_max' => 12800000, 'media' => ['prod-nhan-1', 'prod-nhan-2'], 'flags' => ['is_featured' => true, 'is_best_seller' => true, 'is_new' => false], 'attrs' => [['k' => 'material', 'v' => 'gold'], ['k' => 'gold_karat', 'v' => '18k'], ['k' => 'main_stone', 'v' => 'diamond']]],
            ['code' => 'GNV0002', 'name' => 'Nhẫn cưới PNJ True Love vàng 18K', 'slug' => 'nhan-cuoi-true-love-18k', 'category' => 'nhan', 'brand' => 'pnj-gold', 'line' => 'kim-cuong-gia', 'collection' => 'true-love-wedding', 'audiences' => ['female', 'male'], 'price_min' => 6900000, 'price_max' => 9500000, 'media' => ['prod-nhan-2'], 'flags' => ['is_featured' => true, 'is_best_seller' => false, 'is_new' => false], 'attrs' => [['k' => 'material', 'v' => 'gold'], ['k' => 'gold_karat', 'v' => '18k']]],
            ['code' => 'GNV0003', 'name' => 'Nhẫn vàng ta 24K trơn Golden', 'slug' => 'nhan-vang-ta-24k-tron', 'category' => 'nhan', 'brand' => 'pnj-gold', 'line' => 'vang-ta-24k', 'collection' => null, 'audiences' => ['female', 'male', 'unisex'], 'price_min' => 5200000, 'price_max' => 7800000, 'media' => ['prod-nhan-1'], 'flags' => ['is_featured' => false, 'is_best_seller' => true, 'is_new' => false], 'attrs' => [['k' => 'material', 'v' => 'gold'], ['k' => 'gold_karat', 'v' => '24k']]],

            ## Dây chuyền
            ['code' => 'DCV0001', 'name' => 'Dây chuyền Disney Princess Belle', 'slug' => 'day-chuyen-disney-princess-belle', 'category' => 'day-chuyen', 'brand' => 'disney-pnj', 'line' => 'kim-cuong-gia', 'collection' => 'disney-princess', 'audiences' => ['female'], 'price_min' => 4500000, 'price_max' => 5900000, 'media' => ['prod-day-1', 'prod-day-2'], 'flags' => ['is_featured' => true, 'is_best_seller' => false, 'is_new' => true], 'attrs' => [['k' => 'material', 'v' => 'gold'], ['k' => 'gold_karat', 'v' => '18k'], ['k' => 'main_stone', 'v' => 'diamond']]],
            ['code' => 'DCV0002', 'name' => 'Dây chuyền vàng 18K hoa đào', 'slug' => 'day-chuyen-18k-hoa-dao', 'category' => 'day-chuyen', 'brand' => 'style-by-pnj', 'line' => 'kim-cuong-gia', 'collection' => 'golden-blossom', 'audiences' => ['female'], 'price_min' => 3200000, 'price_max' => 4500000, 'media' => ['prod-day-2'], 'flags' => ['is_featured' => false, 'is_best_seller' => true, 'is_new' => true], 'attrs' => [['k' => 'material', 'v' => 'gold'], ['k' => 'gold_karat', 'v' => '18k']]],
            ['code' => 'DCV0003', 'name' => 'Dây chuyền Sanrio Hello Kitty', 'slug' => 'day-chuyen-sanrio-hello-kitty', 'category' => 'day-chuyen', 'brand' => 'sanrio-pnj', 'line' => 'trang-suc-y', 'collection' => null, 'audiences' => ['female'], 'price_min' => 2900000, 'price_max' => 3500000, 'media' => ['prod-day-1'], 'flags' => ['is_featured' => true, 'is_best_seller' => false, 'is_new' => true], 'attrs' => [['k' => 'material', 'v' => 'gold'], ['k' => 'gold_karat', 'v' => '14k']]],

            ## Bông tai
            ['code' => 'BTV0001', 'name' => 'Bông tai vàng 14K ngọc trai', 'slug' => 'bong-tai-14k-ngoc-trai', 'category' => 'bong-tai', 'brand' => 'style-by-pnj', 'line' => 'ngoc-trai', 'collection' => null, 'audiences' => ['female'], 'price_min' => 1800000, 'price_max' => 2400000, 'media' => ['prod-bong-1'], 'flags' => ['is_featured' => false, 'is_best_seller' => true, 'is_new' => false], 'attrs' => [['k' => 'material', 'v' => 'gold'], ['k' => 'gold_karat', 'v' => '14k'], ['k' => 'main_stone', 'v' => 'pearl']]],
            ['code' => 'BTV0002', 'name' => 'Bông tai kim cương Luna', 'slug' => 'bong-tai-kim-cuong-luna', 'category' => 'bong-tai', 'brand' => 'style-by-pnj', 'line' => 'kim-cuong-gia', 'collection' => 'luna-moonlight', 'audiences' => ['female'], 'price_min' => 7900000, 'price_max' => 9500000, 'media' => ['prod-bong-1', 'prod-nhan-1'], 'flags' => ['is_featured' => true, 'is_best_seller' => false, 'is_new' => true], 'attrs' => [['k' => 'material', 'v' => 'gold'], ['k' => 'gold_karat', 'v' => '18k'], ['k' => 'main_stone', 'v' => 'diamond']]],

            ## Vòng - Lắc
            ['code' => 'VLV0001', 'name' => 'Vòng tay vàng 24K trơn', 'slug' => 'vong-tay-24k-tron', 'category' => 'vong-lac', 'brand' => 'pnj-gold', 'line' => 'vang-ta-24k', 'collection' => null, 'audiences' => ['female'], 'price_min' => 12500000, 'price_max' => 18900000, 'media' => ['prod-vong-1'], 'flags' => ['is_featured' => true, 'is_best_seller' => true, 'is_new' => false], 'attrs' => [['k' => 'material', 'v' => 'gold'], ['k' => 'gold_karat', 'v' => '24k']]],
            ['code' => 'VLV0002', 'name' => 'Lắc tay bạc 925 kim cương', 'slug' => 'lac-tay-bac-925-kim-cuong', 'category' => 'vong-lac', 'brand' => 'style-by-pnj', 'line' => 'kim-cuong-gia', 'collection' => 'luna-moonlight', 'audiences' => ['female'], 'price_min' => 2400000, 'price_max' => 2900000, 'media' => ['prod-vong-1'], 'flags' => ['is_featured' => false, 'is_best_seller' => true, 'is_new' => true], 'attrs' => [['k' => 'material', 'v' => 'silver']]],

            ## Mặt dây
            ['code' => 'MDV0001', 'name' => 'Mặt dây kim cương Rose Gold', 'slug' => 'mat-day-kim-cuong-rose-gold', 'category' => 'mat-day', 'brand' => 'style-by-pnj', 'line' => 'kim-cuong-gia', 'collection' => null, 'audiences' => ['female'], 'price_min' => 5500000, 'price_max' => 6900000, 'media' => ['prod-mat-day-1'], 'flags' => ['is_featured' => true, 'is_best_seller' => false, 'is_new' => true], 'attrs' => [['k' => 'material', 'v' => 'gold'], ['k' => 'main_stone', 'v' => 'diamond']]],

            ## Kim cương
            ['code' => 'KCV0001', 'name' => 'Kim cương viên 0.3ct GIA', 'slug' => 'kim-cuong-vien-03ct-gia', 'category' => 'kim-cuong-vien', 'brand' => 'pnj-gold', 'line' => 'kim-cuong-gia', 'collection' => null, 'audiences' => ['unisex'], 'price_min' => 28000000, 'price_max' => 28000000, 'media' => ['prod-nhan-2'], 'flags' => ['is_featured' => true, 'is_best_seller' => false, 'is_new' => false], 'attrs' => [['k' => 'main_stone', 'v' => 'diamond']]],
        ];

        foreach ($productPresets as $p) {
            $cat = $categories[$p['category']] ?? null;
            $brand = $brands[$p['brand']] ?? null;
            $line = $lines[$p['line']] ?? null;
            if (!$cat || !$brand || !$line) {
                continue;
            }
            $id = new ObjectId();
            $variants = [];
            if ($p['category'] === 'nhan') {
                foreach ([6, 7, 8, 9, 10] as $i => $s) {
                    $variants[] = [
                        '_id' => new ObjectId(),
                        'sku' => $p['code'] . '-S' . $s,
                        'size' => (string) $s,
                        'gold_weight' => 3.5 + $i * 0.3,
                        'stone_weight' => null,
                        'price' => $p['price_min'] + $i * 300000,
                        'compare_at_price' => $p['price_max'],
                        'is_default' => $i === 2,
                        'status' => 'active',
                        'total_stock' => 10,
                    ];
                }
            } else {
                $variants[] = [
                    '_id' => new ObjectId(),
                    'sku' => $p['code'] . '-DEFAULT',
                    'size' => null,
                    'gold_weight' => 4.0,
                    'stone_weight' => null,
                    'price' => $p['price_min'],
                    'compare_at_price' => $p['price_max'],
                    'is_default' => true,
                    'status' => 'active',
                    'total_stock' => 20,
                ];
            }

            DB::table('products')->insert([
                '_id' => $id,
                'code' => $p['code'],
                'display_code' => 'GV' . $p['code'],
                'name' => $p['name'],
                'slug' => $p['slug'],
                'type' => Product::TYPE_JEWELRY,
                'status' => Product::STATUS_ACTIVE,
                'category_id' => $cat['id'],
                'category_ids' => [$cat['id']],
                'brand_id' => $brand['id'],
                'product_line_id' => $line['id'],
                'collection_ids' => $p['collection'] && isset($collections[$p['collection']]) ? [$collections[$p['collection']]] : [],
                'attribute_set_id' => $asId,
                'audiences' => $p['audiences'],
                'brand' => ['name' => $brand['name'], 'slug' => $brand['slug']],
                'category' => ['name' => $cat['name'], 'slug' => $cat['slug']],
                'product_line' => ['name' => $line['name'], 'slug' => $line['slug']],
                'attrs' => $p['attrs'],
                'specs_display' => [
                    ['label' => 'Chất liệu', 'value' => 'Vàng 18K'],
                    ['label' => 'Bảo hành', 'value' => 'Trọn đời'],
                ],
                'variant_axis' => $p['category'] === 'nhan' ? 'ring_size' : null,
                'variants' => $variants,
                'price_min' => $p['price_min'],
                'price_max' => $p['price_max'],
                'pricing_mode' => Product::PRICING_FIXED,
                'pricing' => [],
                'price_note' => 'Giá có thể thay đổi theo trọng lượng vàng và đá.',
                'card_note' => null,
                'media_file_ids' => array_values(array_filter(array_map(fn($m) => $files[$m] ?? null, $p['media']))),
                'short_description' => $p['name'] . ' - thiết kế tinh tế, chế tác thủ công.',
                'description_html' => '<p>' . $p['name'] . ' được PNJ chế tác thủ công từ vàng chất lượng cao, phù hợp cho mọi dịp đặc biệt.</p><ul><li>Bảo hành trọn đời</li><li>Thu đổi sau 48h</li><li>Giao hàng toàn quốc</li></ul>',
                'faq_ids' => [],
                'related_product_ids' => [],
                'set_product_ids' => [],
                'flags' => array_merge(['is_featured' => false, 'is_best_seller' => false, 'is_new' => false, 'fast_delivery_3h' => false, 'installment_0' => true, 'online_only' => false, 'store_order_enabled' => true, 'requires_size' => $p['category'] === 'nhan'], $p['flags']),
                'promo_badges' => [],
                'rating' => ['avg' => 4.5 + random_int(0, 5) / 10, 'count' => random_int(10, 150), 'dist' => [1 => 0, 2 => 1, 3 => 3, 4 => 15, 5 => 50]],
                'stats' => ['sold_count' => random_int(100, 2000), 'view_count' => random_int(500, 5000), 'wishlist_count' => random_int(20, 300)],
                'certificate' => [],
                'published_at' => $now - random_int(86400, 86400 * 30),
                'seo' => ['title' => $p['name'] . ' | PNJ', 'description' => $p['name']],
                'created_at' => $now - random_int(86400, 86400 * 60),
                'updated_at' => $now,
            ]);
        }

        ## 10. PostCategories
        $postCatPresets = [
            ['name' => 'Cẩm nang', 'slug' => 'cam-nang', 'sort' => 1],
            ['name' => 'Xu hướng', 'slug' => 'xu-huong', 'sort' => 2],
            ['name' => 'Cưới hỏi', 'slug' => 'cuoi-hoi', 'sort' => 3],
            ['name' => 'Tin PNJ', 'slug' => 'tin-pnj', 'sort' => 4],
        ];
        $postCats = [];
        foreach ($postCatPresets as $pc) {
            $id = new ObjectId();
            DB::table('post_categories')->insert([
                '_id' => $id,
                'name' => $pc['name'],
                'slug' => $pc['slug'],
                'parent_id' => null,
                'ancestors' => [],
                'path' => '/blog/' . $pc['slug'],
                'description' => 'Chuyên mục ' . $pc['name'],
                'sort' => $pc['sort'],
                'seo' => ['title' => $pc['name']],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $postCats[$pc['slug']] = ['id' => $id, 'name' => $pc['name'], 'slug' => $pc['slug']];
        }

        ## 11. Posts
        $postPresets = [
            ['title' => 'Xu hướng trang sức cưới 2026 — Tinh tế trong từng chi tiết', 'slug' => 'xu-huong-trang-suc-cuoi-2026', 'cat' => 'cuoi-hoi', 'is_featured' => true, 'thumb' => 'post-thumb-1', 'excerpt' => 'Khám phá những thiết kế nhẫn cưới nổi bật năm 2026 với phong cách tối giản, hiện đại nhưng vẫn giữ nét truyền thống.'],
            ['title' => 'Cách bảo quản trang sức vàng bền đẹp theo năm tháng', 'slug' => 'bao-quan-trang-suc-vang-ben-dep', 'cat' => 'cam-nang', 'is_featured' => true, 'thumb' => 'post-thumb-2', 'excerpt' => 'Hướng dẫn chi tiết cách vệ sinh, bảo quản để trang sức vàng luôn mới sau nhiều năm sử dụng.'],
            ['title' => 'Hướng dẫn đo size nhẫn chính xác tại nhà', 'slug' => 'huong-dan-do-size-nhan', 'cat' => 'cam-nang', 'is_featured' => true, 'thumb' => 'post-thumb-3', 'excerpt' => '3 cách đo size nhẫn phổ biến nhất bằng sợi chỉ, dây giấy, và bảng quy đổi tiêu chuẩn.'],
            ['title' => 'Ý nghĩa của vàng ta 24K trong văn hoá cưới hỏi Việt', 'slug' => 'y-nghia-vang-ta-cuoi-hoi', 'cat' => 'cuoi-hoi', 'is_featured' => false, 'thumb' => 'post-thumb-4', 'excerpt' => 'Lắc vàng, kiềng vàng không chỉ là trang sức mà còn là lời chúc phúc cho cô dâu.'],
            ['title' => 'PNJ ra mắt bộ sưu tập Luna Moonlight', 'slug' => 'pnj-ra-mat-luna-moonlight', 'cat' => 'tin-pnj', 'is_featured' => true, 'thumb' => 'post-thumb-5', 'excerpt' => 'Bộ sưu tập mới lấy cảm hứng từ ánh trăng, chính thức ra mắt tháng này.'],
            ['title' => 'Kim cương GIA là gì? Tiêu chuẩn 4C cần biết', 'slug' => 'kim-cuong-gia-la-gi-4c', 'cat' => 'cam-nang', 'is_featured' => false, 'thumb' => 'post-thumb-1', 'excerpt' => 'Tìm hiểu về giấy chứng nhận GIA và tiêu chuẩn 4C (Cut, Carat, Color, Clarity) khi mua kim cương.'],
            ['title' => 'Top 5 mẫu dây chuyền hot nhất mùa lễ 2026', 'slug' => 'top-5-day-chuyen-hot-nhat-2026', 'cat' => 'xu-huong', 'is_featured' => false, 'thumb' => 'post-thumb-2', 'excerpt' => 'Những thiết kế dây chuyền được yêu thích nhất cho mùa quà tặng cuối năm.'],
        ];
        foreach ($postPresets as $p) {
            $cat = $postCats[$p['cat']];
            DB::table('posts')->insert([
                '_id' => new ObjectId(),
                'title' => $p['title'],
                'slug' => $p['slug'],
                'excerpt' => $p['excerpt'],
                'content_html' => '<p>' . $p['excerpt'] . '</p><h2>Nội dung bài viết</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut vitae lectus vel enim malesuada feugiat.</p><p>Bài viết chi tiết đang được chuẩn bị.</p>',
                'thumbnail_file_id' => $files[$p['thumb']] ?? null,
                'category_id' => $cat['id'],
                'category_ids' => [$cat['id']],
                'category' => ['name' => $cat['name'], 'slug' => $cat['slug']],
                'tags' => ['pnj', 'trang-suc'],
                'author_admin_id' => null,
                'related_product_ids' => [],
                'is_featured' => $p['is_featured'],
                'view_count' => random_int(100, 3000),
                'published_at' => $now - random_int(86400, 86400 * 30),
                'status' => Post::STATUS_PUBLISHED,
                'seo' => ['title' => $p['title'], 'description' => $p['excerpt']],
                'created_at' => $now - random_int(86400, 86400 * 30),
                'updated_at' => $now,
            ]);
        }

        ## 12. Banners — home_hero + promo_page
        $bannerPresets = [
            ['position' => Banner::POSITION_HOME_HERO, 'title' => 'Bộ sưu tập cưới True Love', 'link' => '/collection/true-love-wedding', 'img_d' => 'banner-hero-1', 'img_m' => 'banner-hero-1', 'sort' => 1],
            ['position' => Banner::POSITION_HOME_HERO, 'title' => 'Luna Moonlight — Ngôn ngữ của ánh trăng', 'link' => '/collection/luna-moonlight', 'img_d' => 'banner-hero-2', 'img_m' => 'banner-hero-2', 'sort' => 2],
            ['position' => Banner::POSITION_HOME_HERO, 'title' => 'Vàng ta 24K — Giữ giá theo thời gian', 'link' => '/category/jewelry/kim-cuong-vien', 'img_d' => 'banner-hero-1', 'img_m' => 'banner-hero-1', 'sort' => 3],
            ['position' => Banner::POSITION_PROMO_PAGE, 'title' => 'Ưu đãi Tết Giáp Thìn', 'link' => '/promo', 'img_d' => 'banner-promo-1', 'img_m' => 'banner-promo-1', 'sort' => 1],
            ['position' => Banner::POSITION_PROMO_PAGE, 'title' => 'Mua kèm quà tặng', 'link' => '/promo', 'img_d' => 'banner-promo-1', 'img_m' => 'banner-promo-1', 'sort' => 2],
        ];
        foreach ($bannerPresets as $b) {
            DB::table('banners')->insert([
                '_id' => new ObjectId(),
                'position' => $b['position'],
                'title' => $b['title'],
                'image_desktop_file_id' => $files[$b['img_d']] ?? null,
                'image_mobile_file_id' => $files[$b['img_m']] ?? null,
                'link_url' => $b['link'],
                'target_ids' => [],
                'region_codes' => [],
                'sort' => $b['sort'],
                'start_at' => null,
                'end_at' => null,
                'status' => 'active',
                'click_count' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        ## 13. Stores
        $storePresets = [
            ['code' => 'PNJ-HCM-01', 'name' => 'PNJ Nguyễn Huệ', 'type' => Store::TYPE_JEWELRY_CENTER, 'address' => '52 Nguyễn Huệ, Phường Bến Nghé, Quận 1, TP.HCM', 'province_code' => 'HCM', 'phone' => '028 3829 3329', 'services' => [Store::SERVICE_PICKUP, Store::SERVICE_ENGRAVING, Store::SERVICE_EXPRESS_3H]],
            ['code' => 'PNJ-HCM-02', 'name' => 'PNJ Phan Xích Long', 'type' => Store::TYPE_STORE, 'address' => '201 Phan Xích Long, Phường 2, Quận Phú Nhuận, TP.HCM', 'province_code' => 'HCM', 'phone' => '028 3517 7799', 'services' => [Store::SERVICE_PICKUP, Store::SERVICE_DIAMOND_CHECK]],
            ['code' => 'PNJ-HN-01', 'name' => 'PNJ Tràng Tiền', 'type' => Store::TYPE_JEWELRY_CENTER, 'address' => '24 Tràng Tiền, Phường Tràng Tiền, Quận Hoàn Kiếm, Hà Nội', 'province_code' => 'HN', 'phone' => '024 3828 5588', 'services' => [Store::SERVICE_PICKUP, Store::SERVICE_ENGRAVING, Store::SERVICE_EXPRESS_3H, Store::SERVICE_BUY_GOLD_RAW]],
            ['code' => 'PNJ-HN-02', 'name' => 'PNJ Cầu Giấy', 'type' => Store::TYPE_STORE, 'address' => '152 Cầu Giấy, Phường Quan Hoa, Quận Cầu Giấy, Hà Nội', 'province_code' => 'HN', 'phone' => '024 3767 8899', 'services' => [Store::SERVICE_PICKUP]],
            ['code' => 'PNJ-DN-01', 'name' => 'PNJ Hùng Vương', 'type' => Store::TYPE_STORE, 'address' => '234 Hùng Vương, Phường Hải Châu 1, Quận Hải Châu, TP. Đà Nẵng', 'province_code' => 'DN', 'phone' => '0236 3821 999', 'services' => [Store::SERVICE_PICKUP, Store::SERVICE_DIAMOND_CHECK]],
        ];
        foreach ($storePresets as $i => $s) {
            DB::table('stores')->insert([
                '_id' => new ObjectId(),
                'code' => $s['code'],
                'name' => $s['name'],
                'type' => $s['type'],
                'address' => $s['address'],
                'province_code' => $s['province_code'],
                'ward_code' => null,
                'region_code' => null,
                'location' => ['type' => 'Point', 'coordinates' => [106.7 + $i * 0.1, 10.77 + $i * 0.05]],
                'phone' => $s['phone'],
                'email' => null,
                'manager_admin_id' => null,
                'opening_hours' => [
                    ['day' => 0, 'open' => '09:00', 'close' => '21:00'],
                    ['day' => 1, 'open' => '09:00', 'close' => '21:00'],
                    ['day' => 2, 'open' => '09:00', 'close' => '21:00'],
                    ['day' => 3, 'open' => '09:00', 'close' => '21:00'],
                    ['day' => 4, 'open' => '09:00', 'close' => '21:00'],
                    ['day' => 5, 'open' => '09:00', 'close' => '21:00'],
                    ['day' => 6, 'open' => '09:00', 'close' => '21:00'],
                ],
                'services' => $s['services'],
                'image_file_ids' => [],
                'map_url' => 'https://maps.google.com/?q=' . urlencode($s['address']),
                'accept_store_order' => true,
                'status' => Store::STATUS_ACTIVE,
                'sort' => $i + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        ## 14. FAQs
        $faqPresets = [
            ['q' => 'PNJ bảo hành trang sức trong bao lâu?', 'group' => Faq::GROUP_WARRANTY, 'a' => '<p>PNJ bảo hành <strong>trọn đời</strong> cho toàn bộ sản phẩm trang sức vàng, kim cương chính hãng PNJ.</p>'],
            ['q' => 'Chính sách đổi trả hoạt động như thế nào?', 'group' => Faq::GROUP_WARRANTY, 'a' => '<p>Khách hàng được <strong>thu đổi 48 giờ</strong> không mất phí nếu sản phẩm còn nguyên tem mác và chưa qua sử dụng.</p>'],
            ['q' => 'Thời gian giao hàng là bao lâu?', 'group' => Faq::GROUP_SHIPPING, 'a' => '<p>Đơn hàng online thường được giao trong <strong>1-3 ngày</strong> tuỳ khu vực. Nhận tại cửa hàng trong <strong>3 giờ</strong> với dịch vụ giao nhanh.</p>'],
            ['q' => 'Phí vận chuyển bao nhiêu?', 'group' => Faq::GROUP_SHIPPING, 'a' => '<p>Miễn phí vận chuyển cho đơn hàng từ 1.000.000đ. Dưới mức này phí ship là 30.000đ.</p>'],
            ['q' => 'PNJ hỗ trợ thanh toán bằng những hình thức nào?', 'group' => Faq::GROUP_PAYMENT, 'a' => '<p>Tiền mặt, chuyển khoản, thẻ ATM nội địa, thẻ Visa/MasterCard, ví MoMo, ZaloPay, trả góp 0% qua ngân hàng đối tác.</p>'],
            ['q' => 'Có hỗ trợ trả góp không?', 'group' => Faq::GROUP_PAYMENT, 'a' => '<p>Có — trả góp <strong>0% lãi suất</strong> qua thẻ tín dụng của các ngân hàng Vietcombank, Techcombank, ACB, Sacombank...</p>'],
            ['q' => 'Làm sao phân biệt vàng thật và giả?', 'group' => Faq::GROUP_PRODUCT_GENERAL, 'a' => '<p>Mọi sản phẩm PNJ đều có <strong>mã số seri</strong>, tem bảo hành PNJ, giấy chứng nhận chất lượng. Khi có nghi ngờ hãy mang đến cửa hàng PNJ để kiểm định miễn phí.</p>'],
            ['q' => 'PNJ có thu đổi vàng cũ không?', 'group' => Faq::GROUP_PRODUCT_GENERAL, 'a' => '<p>Có. Khách hàng có thể mang vàng cũ (của PNJ hoặc hãng khác) đến cửa hàng để được thu mua theo giá thị trường hiện tại.</p>'],
        ];
        foreach ($faqPresets as $i => $f) {
            DB::table('faqs')->insert([
                '_id' => new ObjectId(),
                'question' => $f['q'],
                'answer_html' => $f['a'],
                'group' => $f['group'],
                'category_ids' => [],
                'sort' => $i + 1,
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        ## 15. Pages — policy
        $pagePresets = [
            ['slug' => 'about', 'title' => 'Về PNJ', 'type' => Page::TYPE_ABOUT, 'content' => '<h1>Về PNJ</h1><p>Công ty Cổ phần Vàng bạc Đá quý Phú Nhuận (PNJ) được thành lập năm 1988, là nhà bán lẻ trang sức hàng đầu Việt Nam.</p>'],
            ['slug' => 'contact', 'title' => 'Liên hệ PNJ', 'type' => Page::TYPE_SERVICE, 'content' => '<h1>Liên hệ</h1><p>Hotline CSKH: <strong>1800 54 54 57</strong> (miễn phí, 8h-21h hàng ngày).</p><p>Email: cskh@pnj.com.vn</p>'],
            ['slug' => 'warranty', 'title' => 'Chính sách bảo hành', 'type' => Page::TYPE_POLICY, 'content' => '<h1>Chính sách bảo hành</h1><p>PNJ bảo hành trọn đời cho trang sức vàng và kim cương chính hãng.</p>'],
            ['slug' => 'return', 'title' => 'Chính sách đổi trả', 'type' => Page::TYPE_POLICY, 'content' => '<h1>Chính sách đổi trả</h1><p>Thu đổi 48h miễn phí cho sản phẩm còn nguyên tem.</p>'],
            ['slug' => 'shipping', 'title' => 'Chính sách vận chuyển', 'type' => Page::TYPE_POLICY, 'content' => '<h1>Chính sách vận chuyển</h1><p>Miễn phí ship đơn từ 1 triệu. Nhận tại cửa hàng trong 3h.</p>'],
            ['slug' => 'privacy', 'title' => 'Chính sách bảo mật', 'type' => Page::TYPE_POLICY, 'content' => '<h1>Chính sách bảo mật</h1><p>PNJ cam kết bảo mật thông tin khách hàng theo quy định pháp luật Việt Nam.</p>'],
            ['slug' => 'terms', 'title' => 'Điều khoản dịch vụ', 'type' => Page::TYPE_POLICY, 'content' => '<h1>Điều khoản dịch vụ</h1><p>Khi sử dụng dịch vụ PNJ, quý khách đồng ý tuân thủ các điều khoản sau.</p>'],
        ];
        foreach ($pagePresets as $i => $p) {
            DB::table('pages')->insert([
                '_id' => new ObjectId(),
                'slug' => $p['slug'],
                'title' => $p['title'],
                'type' => $p['type'],
                'content_html' => $p['content'],
                'attachment_file_ids' => [],
                'seo' => ['title' => $p['title']],
                'sort' => $i + 1,
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        ## 16. Gold Prices — current snapshot HCM + HN
        foreach (['HCM', 'HN'] as $region) {
            foreach (['24k' => [7500000, 7620000], '18k' => [5620000, 5750000], 'silver' => [25000, 27000]] as $type => [$buy, $sell]) {
                DB::table('gold_prices')->insert([
                    '_id' => new ObjectId(),
                    'ts' => $now,
                    'meta' => ['region_code' => $region, 'gold_type_code' => $type],
                    'buy' => $buy,
                    'sell' => $sell,
                    'unit' => 'chi',
                ]);
            }
        }

        ## 17. Promotions
        $promoPresets = [
            ['name' => 'Giảm 10% toàn bộ nhẫn cưới', 'code' => 'WEDDING10', 'type' => Promotion::TYPE_COUPON, 'discount_type' => 'percent', 'discount_value' => 10, 'max_discount' => 2000000, 'min_order' => 5000000, 'badge' => ['text' => '-10%', 'style' => Promotion::BADGE_STYLE_DISCOUNT]],
            ['name' => 'Giảm 500K cho đơn từ 10 triệu', 'code' => 'PNJ500K', 'type' => Promotion::TYPE_COUPON, 'discount_type' => 'fixed', 'discount_value' => 500000, 'max_discount' => 0, 'min_order' => 10000000, 'badge' => ['text' => '-500K', 'style' => Promotion::BADGE_STYLE_DISCOUNT]],
            ['name' => 'Tặng hộp quà xuân cho đơn từ 3 triệu', 'code' => null, 'type' => Promotion::TYPE_ORDER_THRESHOLD_GIFT, 'discount_type' => 'fixed', 'discount_value' => 0, 'max_discount' => 0, 'min_order' => 3000000, 'badge' => ['text' => 'Quà tặng', 'style' => Promotion::BADGE_STYLE_GIFT]],
        ];
        foreach ($promoPresets as $i => $pr) {
            DB::table('promotions')->insert([
                '_id' => new ObjectId(),
                'name' => $pr['name'],
                'code' => $pr['code'],
                'description_html' => '<p>' . $pr['name'] . '</p>',
                'terms_url' => null,
                'type' => $pr['type'],
                'scope' => ['all_products' => true],
                'conditions' => ['min_order_amount' => $pr['min_order']],
                'actions' => array_filter(['discount_type' => $pr['discount_type'], 'discount_value' => $pr['discount_value'], 'max_discount' => $pr['max_discount']]),
                'badge' => array_merge($pr['badge'], ['show_on_card' => true, 'show_on_detail' => true]),
                'priority' => 10 - $i,
                'stackable' => false,
                'usage_limit' => 1000,
                'used_count' => random_int(10, 200),
                'start_at' => $now - 86400,
                'end_at' => $now + 86400 * 30,
                'status' => Promotion::STATUS_RUNNING,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        ## 18. Customers test
        $customerPresets = [
            ['email' => 'khachhang1@pnj.local', 'full_name' => 'Nguyễn Thị Lan', 'phone' => '0901234567'],
            ['email' => 'khachhang2@pnj.local', 'full_name' => 'Trần Văn Nam', 'phone' => '0907654321'],
            ['email' => 'khachhang3@pnj.local', 'full_name' => 'Lê Thị Hoa', 'phone' => '0912345678'],
        ];
        foreach ($customerPresets as $i => $c) {
            DB::table('customers')->insert([
                '_id' => new ObjectId(),
                'code' => 'KH' . str_pad((string) ($i + 1), 6, '0', STR_PAD_LEFT),
                'email' => $c['email'],
                'password' => Hash::make('password'),
                'phone' => $c['phone'],
                'salutation' => $i === 1 ? Customer::SALUTATION_MR : Customer::SALUTATION_MS,
                'full_name' => $c['full_name'],
                'birthday' => '1995-' . str_pad((string) random_int(1, 12), 2, '0', STR_PAD_LEFT) . '-15',
                'gender' => $i === 1 ? Customer::GENDER_MALE : Customer::GENDER_FEMALE,
                'addresses' => [],
                'membership' => ['tier_code' => 'silver', 'points' => random_int(100, 5000), 'lifetime_spent' => random_int(5000000, 50000000)],
                'marketing_opt_in' => true,
                'stats' => ['order_count' => random_int(1, 10), 'total_spent' => random_int(5000000, 50000000), 'last_order_at' => $now - random_int(86400, 86400 * 30)],
                'tags' => ['vip'],
                'source' => Customer::SOURCE_WEB,
                'status' => Customer::STATUS_ACTIVE,
                'created_at' => $now - random_int(86400 * 30, 86400 * 365),
                'updated_at' => $now,
            ]);
        }

        $this->command->info('Seeded PNJ sample data successfully.');
        $this->command->info('Admin login: admin@pnj.local / password');
        $this->command->info('Customer login: khachhang1@pnj.local / password');
    }
}
