# Thiết kế Database MongoDB – Trang quản trị website trang sức (tham chiếu PNJ)

Nov 12, 2026 · @Someone

## 1. Tổng quan & phạm vi

Thiết kế gồm **56 collection MongoDB** chia 4 nhóm lớn, đủ để trang quản trị điều khiển mọi thứ hiển thị trên site tham chiếu (pnj.com.vn): catalog có biến thể theo size và trọng lượng vàng, bộ lọc 20+ thuộc tính, tồn kho theo cửa hàng, giá vàng theo khu vực, checkout có thiệp điện tử, xuất hoá đơn công ty, 8 phương thức thanh toán, khuyến mãi nhiều kiểu, e-gift, blog và CMS.

| Hạng mục | Lựa chọn |
| --- | --- |
| Backend | Laravel 11/12 + package chính thức `mongodb/laravel-mongodb` (v5) |
| Database | MongoDB 7+ (replica set — bắt buộc để dùng transaction khi đặt hàng, trừ kho, dùng voucher) |
| Tìm kiếm | MongoDB Atlas Search hoặc Meilisearch/Elasticsearch đồng bộ từ `products` |
| Cache / queue | Redis (giỏ hàng khách vãng lai, OTP rate-limit, queue gửi SMS/Zalo ZNS) |
| Lưu ảnh | S3/CDN; DB chỉ lưu đường dẫn + metadata |

**Lưu ý pháp lý:** cấu trúc và chức năng có thể làm giống, nhưng tên thương hiệu PNJ, logo, ảnh sản phẩm, banner và bài viết là tài sản của PNJ. Bản clone dùng cho thương mại cần thương hiệu, hình ảnh và nội dung riêng; mọi giá trị đó trong thiết kế này đều do admin nhập, không hard-code.

Phạm vi khảo sát ngày 12/11/2026: trang chủ, mega menu (Nữ / Nam / Trẻ em), trang danh mục + bộ lọc, chi tiết sản phẩm (trang sức, kim cương, đồng hồ), giỏ hàng, checkout, giá vàng, hệ thống cửa hàng, đăng nhập myPNJ, khuyến mãi, phiếu quà tặng, trả góp, blog, tìm kiếm nhanh, footer. Khu vực tài khoản sau đăng nhập (cần OTP thật) được suy ra từ các quyền lợi trang đăng nhập nêu: hạng thẻ, lịch sử giao dịch, hoá đơn điện tử, ưu đãi riêng.

## 2. Phân tích chức năng website

Mỗi dòng dưới đây là một trang/khối quan sát được, chi tiết dữ liệu nó cần, và collection chịu trách nhiệm. Admin phải quản lý được toàn bộ cột giữa.

| Trang / khối | Dữ liệu quan sát được | Collection |
| --- | --- | --- |
| Header | Top-links (Câu chuyện, IR, Cửa hàng, Tuyển dụng), hotline 1800…, tài khoản, giỏ hàng có badge số lượng, ô tìm kiếm nhanh | `menus`, `settings`, `carts` |
| Mega menu | 3 tab Nữ / Nam / Trẻ em; cột trái: Thương hiệu, Hàng mới, Trang sức, Trang sức cưới, Đồng hồ, Khuyến mãi, Dịch vụ, Blog; panel phải gồm nhóm cột (Chủng loại, Dòng hàng, Chất liệu, Xu hướng, Theo mục đích, Bộ sưu tập cưới, Đồng hồ Thụy Sĩ/Nhật/Thời trang, Bộ máy), logo thương hiệu, banner cuối panel, nhãn NEW | `menus` (cây lồng), `brands`, `banners` |
| Trang chủ | Slider hero; 3 USP (Giao 3H, 24/7, Thu đổi 48H); “Bạn đang tìm gì” (12 icon danh mục); Thương hiệu nổi bật (carousel); tab Sản phẩm mới / Bán chạy; Bộ sưu tập mới; Dòng hàng nổi bật (10 tab, mỗi tab có đoạn mô tả + list SP); Tin tức | `home_sections`, `banners`, `categories`, `product_lines`, `collections`, `posts` |
| Thẻ sản phẩm (card) | Ảnh, nhãn NEW, nhãn “0% trả góp”, tên, giá, giá gốc gạch + %, ghi chú “Chưa kèm Vòng/Lắc”, dòng ưu đãi (“Quà tặng trang sức đến 1 triệu”, “Ưu đãi đến 9%”, “Mua càng nhiều giá càng yêu”), sao đánh giá | `products` (trường denormalize), `promotions` |
| Danh mục / landing | Breadcrumb, banner, ô tìm trong danh mục, sắp xếp (mới nhất…), “Xem 5506 kết quả”, phân trang “Xem thêm”. URL kiểu `/trang-suc-vang/`, `/trang-suc-cuoi/nhan/`, `/dong-ho/dong-ho-kim-cuong/`, landing thương hiệu `/disneypnj/`, `/sanrio/` | `categories`, `brands`, `collections`, `landing_pages`, `url_redirects` |
| Bộ lọc (modal) | Đánh giá 1–5 sao; cờ Khuyến mãi / Giao 3H / Hàng mới; Giới tính; Chủng loại; Dòng hàng; Chất liệu; Màu chất liệu; Tuổi vàng (8K–24K); Loại đá chính (25+ loại); Color & Clarity kim cương; Ổ hột; Kích thước đá chính; Size ni nhẫn / lắc / dây chuyền / vòng; Thương hiệu; Bộ sưu tập (60+) | `attributes` + `products.attrs` (attribute pattern) |
| Chi tiết sản phẩm | Gallery ảnh/video; tên, mã (GV0000Y001642), sao + số đánh giá; giá + “chỉ cần trả Xđ/tháng”; ghi chú giá theo trọng lượng; chọn size bắt buộc + link “Cách đo size”; khối ưu đãi; USP; nút Mua ngay / Thêm giỏ / Gọi ngay; “Xem cửa hàng còn hàng” theo Tỉnh + Phường và size, nút “Đặt đơn tại cửa hàng”; 3 tab Chính sách hậu mãi / Mô tả (bảng thông số + HTML) / FAQ; Sản phẩm tương tự; Đánh giá (lọc có ảnh/video, viết đánh giá) | `products`, `inventories`, `stores`, `size_guides`, `faqs`, `reviews`, `promotions`, `installment_plans` |
| Thông số theo loại | Trang sức: dòng hàng, trọng lượng (phân), hàm lượng (4160 = 41,6%), ổ hột, đá chính/phụ, số viên đá phụ, phong cách. Đồng hồ: loại máy, chất liệu dây/vỏ, màu mặt, kích thước mặt, đá gắn kèm | `attributes`, `attribute_sets` |
| Tìm kiếm nhanh | Gõ → popup gợi ý SP (ảnh, tên, giá, sao) | `products` + search index, `search_logs` |
| Giỏ hàng | Chọn từng dòng bằng checkbox, đổi size ngay trong giỏ, +/− số lượng, xoá; Tạm tính / Giảm giá / Tổng (đã gồm VAT) | `carts` |
| Checkout | Danh xưng Anh/Chị, họ tên, SĐT, email, ngày sinh; đăng nhập myPNJ; **thiệp điện tử qua SMS** (SĐT người nhận, gửi ngay hoặc hẹn giờ, 11 chủ đề thiệp, mẫu, lời chúc, xem trước); giao tận nơi hoặc nhận tại cửa hàng (Tỉnh → Phường → Cửa hàng); địa chỉ 2 cấp sau sáp nhập; đồng ý marketing; **xuất hoá đơn công ty** (tên, MST, SĐT, địa chỉ); đồng ý xử lý dữ liệu cá nhân; 8 phương thức thanh toán; cảnh báo giao dịch vàng ≥ 5 triệu/ngày phải không dùng tiền mặt; mã ưu đãi / chọn ưu đãi có sẵn; ghi chú | `orders`, `ecard_templates`, `locations`, `stores`, `payment_methods`, `coupons`, `consents` |
| Đăng nhập myPNJ | Chỉ bằng SĐT + OTP qua Zalo hoặc SMS; quyền lợi: hạng thẻ thành viên, lịch sử giao dịch, hoá đơn điện tử, ưu đãi riêng | `customers`, `otp_codes`, `membership_tiers`, `loyalty_transactions`, `e_invoices` |
| Giá vàng | Chọn khu vực; bảng \~20 loại vàng (mua/bán, đơn vị 1.000đ/chỉ); thời điểm cập nhật; ghi chú (\*) | `gold_types`, `gold_price_regions`, `gold_prices` |
| Hệ thống cửa hàng | Lọc Tỉnh/Thành + Phường/Xã; tên, địa chỉ, giờ mở/đóng; khối tư vấn hotline | `stores`, `locations` |
| Khuyến mãi | List SP giảm giá (giá mới, giá cũ, −45%); ưu đãi theo 6 vùng (HCM, Miền Bắc, Miền Trung, Tây Nguyên, Đông Nam Bộ, Miền Tây) | `promotions`, `regions` |
| Phiếu quà tặng (E-Gift) | 6 mệnh giá 100K–5 triệu, có đánh giá | `products` (type `egift`), `gift_cards` |
| Trả góp | 0% qua thẻ tín dụng 20+ ngân hàng, đối tác Payoo, list SP áp dụng | `installment_plans`, `banks` |
| Blog | Cây danh mục 2 cấp (Mix & Match → Cẩm nang cưới…, Kiến thức trang sức, Cung – Mệnh, Tin tức, Giá vàng, Dịch vụ); bài có ngày, sapo, ảnh | `post_categories`, `posts` |
| Trang tĩnh & chính sách | Câu chuyện PNJ, hướng dẫn (đo size, mua hàng, tra cứu giá, kiểm tra chứng nhận kim cương, cẩm nang), 6 chính sách (hoàn tiền, giao hàng, bảo hành thu đổi, khách hàng thân thiết, bảo mật, dữ liệu cá nhân), Quan hệ cổ đông (file PDF) | `pages`, `documents` |
| Lead & liên hệ | “Gọi ngay (miễn phí)”, Quà tặng doanh nghiệp, đặt đơn tại cửa hàng, nút Zalo nổi | `leads` |
| Footer | Thông tin công ty, giấy phép, tổng đài theo phím, 4 cột link, mạng xã hội, Zalo OA, logo phương thức thanh toán, chứng nhận Bộ Công Thương | `settings`, `menus` |

## 3. Nguyên tắc thiết kế MongoDB

Quy tắc chọn: **nhúng (embed)** khi dữ liệu con luôn đọc cùng cha và có giới hạn số lượng; **tham chiếu (ObjectId)** khi dữ liệu dùng chung, tăng không giới hạn hoặc cập nhật độc lập; **snapshot** khi cần lưu trạng thái tại thời điểm giao dịch (đơn hàng không được thay đổi khi sản phẩm đổi giá).

| Quan hệ | Cách làm | Lý do |
| --- | --- | --- |
| Sản phẩm → biến thể size, ảnh, thông số | Embed mảng `variants`, `media`, `attrs` | Luôn hiển thị cùng nhau, số lượng nhỏ (< 30 size) |
| Sản phẩm → danh mục, thương hiệu, BST, dòng hàng | Ref `*_id` / `*_ids` + denormalize `name`, `slug` | Dùng chung, admin sửa độc lập; denormalize để khỏi `$lookup` khi render card |
| Tồn kho theo cửa hàng | Collection riêng `inventories` | 300+ cửa hàng × nhiều size → mảng quá lớn nếu nhúng |
| Đơn hàng → items, địa chỉ, lịch sử trạng thái | Embed (snapshot) | Bất biến sau khi đặt, đọc một lần |
| Đơn hàng → giao dịch thanh toán | Collection riêng `payment_transactions` | Nhiều lần thử, log IPN/webhook lớn |
| Khách hàng → địa chỉ | Embed (tối đa 10) | Luôn đọc cùng khách |
| Khách hàng → điểm, đơn, đánh giá, yêu thích | Collection riêng | Tăng không giới hạn |
| Danh mục / menu / blog category | Tree: `parent_id` + `ancestors[]` + `path` | Truy vấn breadcrumb và toàn bộ nhánh con bằng 1 query |
| Giá vàng theo thời gian | MongoDB **time series collection** | Ghi nhiều lần/ngày, nén tốt, truy vấn theo khoảng thời gian |

**Quy ước chung**

- Tên collection: số nhiều, `snake_case` (đúng mặc định Eloquent). Tên field: `snake_case`, tiếng Anh.
- Khoá chính `_id` ObjectId; khoá ngoại `xxx_id` ObjectId (không lưu dạng string). Mã nghiệp vụ (`sku`, `code`, `order_no`) là string có unique index.
- **Tiền VND: số nguyên Int64** (đơn vị đồng), tuyệt đối không dùng float. Trọng lượng vàng (phân, 4 số lẻ), carat, hàm lượng: **Decimal128**.
- Đa ngôn ngữ (nếu cần): field dạng object `{ "vi": "…", "en": "…" }`; mặc định thiết kế này dùng string tiếng Việt.
- Mọi collection có `created_at`, `updated_at` (Date, UTC); collection admin sửa được thêm `created_by`, `updated_by` (ref `admins`); xóa mềm bằng `deleted_at` cho products, categories, posts, customers, orders.
- `status` dùng string enum (vd `draft | active | inactive`), validate bằng `$jsonSchema` trên MongoDB + FormRequest bên Laravel.
- Khối SEO dùng chung (embed): `seo: { title, description, keywords, canonical, og_image, noindex }`.
- Khối ảnh dùng chung (embed): `{ url, alt, width, height, type: image|video, sort }`.

## 4. Sơ đồ quan hệ tổng thể

```mermaid
flowchart LR
  subgraph CAT["Catalog & Giá vàng · 12"]
    products["products<br/>variants · attrs · media"]
    cat["categories · brands · collections · product_lines<br/>attributes · attribute_sets · size_guides"]
    inv["inventories"]
    gold["gold_types · gold_price_regions · gold_prices"]
  end
  subgraph SALE["Khách hàng & Bán hàng · 14"]
    orders["orders<br/>items · giao/nhận · thiệp · hoá đơn"]
    cust["customers · otp_codes · wishlists · membership_tiers · loyalty_transactions"]
    pay["carts · reviews · return_requests · payment_methods · payment_transactions · banks · installment_plans · e_invoices"]
  end
  subgraph CONT["Khuyến mãi, Cửa hàng & Nội dung · 21"]
    promo["promotions · coupons · coupon_usages · gift_cards · ecard_*"]
    stores["stores · locations · regions"]
    cms["menus · banners · home_sections · landing_pages · pages · posts · post_categories · faqs · documents · leads · consents · search_logs"]
  end
  subgraph SYS["Quản trị & Hệ thống · 9"]
    adm["admins · roles · permissions · activity_logs · settings · url_redirects · notification_* · media"]
  end
  cat --> products
  products -- items --> orders
  cust --> orders
  promo -- promotions_applied --> orders
  stores -- pickup_store_id --> orders
  stores -- tồn kho --> inv
  inv --> products
  gold -- by_gold_rate --> products
  adm -. created_by / updated_by .-> CAT
```

`products` và `orders` là hai trục: đơn hàng chụp lại sản phẩm, cửa hàng cấp tồn kho và điểm nhận hàng, khuyến mãi và coupon được ghi vào `orders.promotions_applied`, còn nhóm hệ thống ghi dấu người tạo/sửa trên mọi collection.

## 5. Nhóm Catalog & Giá vàng (12 collection)

`products` là trung tâm: mỗi sản phẩm nhúng biến thể size (mỗi size có SKU, trọng lượng và giá riêng — vì site ghi “giá thay đổi tùy trọng lượng vàng và đá”), và mảng `attrs` dùng chung cho bộ lọc lẫn bảng thông số.

### 5.1 `categories` — Chủng loại / danh mục cây

| Field | Kiểu | Ghi chú |
| --- | --- | --- |
| name, slug | string | slug unique, dùng cho URL `/trang-suc-cuoi/nhan/` |
| parent\_id | ObjectId \| null | cây nhiều cấp |
| ancestors | \[{\_id, name, slug}\] | breadcrumb không cần query đệ quy |
| path | string | `/trang-suc-cuoi/nhan` — index prefix để lấy cả nhánh |
| type | enum | `jewelry \| watch \| diamond \| gift \| egift \| collectible` |
| audiences | \[enum\] | `female, male, kids, unisex` — để hiện trong tab Nữ/Nam/Trẻ em |
| icon, thumbnail, banners\[\] | media | icon “Bạn đang tìm gì”, banner đầu trang |
| description, content\_html | string | đoạn SEO cuối trang |
| attribute\_set\_id | ObjectId | bộ thuộc tính/bộ lọc áp dụng |
| filter\_codes | \[string\] | thứ tự nhóm lọc hiển thị trong modal |
| default\_sort | enum | `newest \| best_selling \| price_asc \| price_desc \| featured` |
| size\_guide\_id | ObjectId | link “Cách đo size” |
| sort, status, is\_featured, seo, deleted\_at |  |  |

### 5.2 `brands` — Thương hiệu

| Field | Kiểu | Ghi chú |
| --- | --- | --- |
| name, slug, logo, cover, description |  | landing `/disneypnj/`, `/sanrio/` |
| group | enum | `product` (PNJ, STYLE, ARTA) \| `retail` (PNJ Watch) \| `partnership` (Disney, Hello Kitty, Doraemon…) \| `watch_maker` (Rado, Citizen…) |
| origin | enum | `swiss \| japan \| fashion` — nhóm Đồng hồ Thụy Sĩ/Nhật/Thời trang |
| is\_new\_badge, is\_featured, sort, status, seo |  | nhãn NEW trong menu, carousel “Thương hiệu nổi bật” |

### 5.3 `collections` — Bộ sưu tập

name, slug, brand\_id, description, banners\[\], cover, launch\_date, is\_wedding (BST cưới trong mega menu), is\_new\_badge, sort, status, seo. Sản phẩm trỏ ngược bằng `products.collection_ids`.

### 5.4 `product_lines` — Dòng hàng

name (Trang sức Ý, ECZ, CZ, Kim cương, Đá màu, Ngọc trai, Vỏ, Bạc…), slug, short\_description (đoạn văn hiện trong tab “Dòng hàng nổi bật”), banner, is\_featured\_home, sort, status, seo.

### 5.5 `attributes` — Thuộc tính & bộ lọc

| Field | Kiểu | Ghi chú |
| --- | --- | --- |
| code | string unique | `gender, material, material_color, gold_karat, main_stone, diamond_color, diamond_clarity, setting_size, main_stone_size, ring_size, bracelet_size, necklace_size, bangle_size, watch_movement, strap_material, case_material, dial_color, dial_size, style, weight, purity, side_stone, side_stone_count…` |
| name | string | “Tuổi vàng”, “Color (Màu sắc/Nước kim cương)” |
| input\_type | enum | `select \| multiselect \| number \| decimal \| text \| boolean` |
| unit | string | `phân`, `ly`, `mm`, `viên` |
| options | \[{value, label, color\_hex, icon, sort}\] | giá trị chọn sẵn (Vang 10K, 14K…) |
| is\_filterable, is\_visible\_on\_detail, is\_variant\_axis | bool | có trong bộ lọc? bảng thông số? là trục chọn size? |
| filter\_display | enum | `chip \| color \| range \| rating` |
| sort | int |  |

### 5.6 `attribute_sets`

name (Trang sức, Kim cương viên, Đồng hồ, E-gift), `attributes: [{attribute_id, code, required, sort}]`. Admin form sản phẩm sinh field động từ đây.

### 5.7 `products` — Sản phẩm (document mẫu)

```javascript
{
  _id: ObjectId,
  code: "0000Y001642",              // mã thiết kế, unique
  display_code: "GV0000Y001642",     // "Mã:" hiển thị
  name: "Vòng tay Vàng 41,6% (10K) …",
  slug: "vong-tay-vang-10k-0000y001642",
  type: "jewelry",                   // jewelry | watch | diamond | gift | egift | collectible
  status: "active",                  // draft | active | inactive | out_of_stock
  category_id: ObjectId, category_ids: [ObjectId],   // chính + phụ (kèm ancestors)
  brand_id: ObjectId, product_line_id: ObjectId, collection_ids: [ObjectId],
  attribute_set_id: ObjectId,
  audiences: ["female"],             // Nữ / Nam / Trẻ em / Unisex
  // --- dữ liệu denormalize cho card & bộ lọc ---
  brand: { name, slug }, product_line: { name, slug }, category: { name, slug },
  attrs: [                           // attribute pattern – 1 index dùng cho mọi bộ lọc
    { k: "material", v: "gold" }, { k: "gold_karat", v: "10k" },
    { k: "material_color", v: "yellow" }, { k: "main_stone", v: "none" },
    { k: "purity", v: "4160" }, { k: "style", v: "fashion" }
  ],
  specs_display: [ { label: "Trọng lượng tham khảo", value: "4.6241 phân" } ], // thứ tự bảng thông số
  variant_axis: "bangle_size",       // null nếu không có size
  variants: [{
    _id: ObjectId, sku: "GV0000Y001642-51", size: "51",
    gold_weight: Decimal128("4.6241"), stone_weight: Decimal128("0"),
    price: 3516000, compare_at_price: null,     // VND Int64
    is_default: true, status: "active", total_stock: 1
  }],
  price_min: 3516000, price_max: 3602000,       // tính lại khi lưu
  pricing_mode: "fixed",             // fixed | by_gold_rate (giá = trọng lượng × giá vàng + công + đá)
  pricing: { gold_type_id: ObjectId, labor_cost: 450000, stone_cost: 0, markup_pct: Decimal128 },
  price_note: "Giá sản phẩm thay đổi tùy trọng lượng vàng và đá",
  card_note: "Chưa kèm Vòng / Lắc", // ghi chú xám trên card
  media: [ { url, alt, type: "image", sort: 0 }, { url, type: "video", sort: 5 } ],
  short_description: "…", description_html: "…",
  after_sales_policy_id: ObjectId,   // tab "Chính sách hậu mãi" (ref pages)
  faq_ids: [ObjectId],               // tab "Câu hỏi thường gặp"
  size_guide_id: ObjectId,
  related_product_ids: [ObjectId],   // "Sản phẩm tương tự" (thủ công, rỗng = tự gợi ý cùng category + line)
  set_product_ids: [ObjectId],       // sản phẩm theo bộ
  flags: { is_new: true, is_best_seller: false, is_featured: false,
           fast_delivery_3h: true, installment_0: true, online_only: false,
           store_order_enabled: true, requires_size: true },
  promo_badges: [ { promotion_id, text: "Quà tặng trang sức đến 1 triệu", style: "gift" } ], // cache do job tính
  rating: { avg: Decimal128("0"), count: 0, dist: { 1:0, 2:0, 3:0, 4:0, 5:0 } },
  stats: { sold_count: 0, view_count: 0, wishlist_count: 0 },
  certificate: { lab: "GIA", number: "…", file_url: "…" }, // kim cương viên
  published_at: ISODate, seo: { … },
  created_by, updated_by, created_at, updated_at, deleted_at
}
```

Kim cương viên dùng thêm các `attrs`: `carat`, `shape`, `cut`, `diamond_color`, `diamond_clarity`, `fluorescence`; đồng hồ dùng `watch_movement`, `strap_material`, `case_material`, `dial_color`, `dial_size`, `water_resistance`. Không cần collection riêng.

### 5.8 `inventories` — Tồn kho theo cửa hàng

| Field | Kiểu | Ghi chú |
| --- | --- | --- |
| product\_id, variant\_id, sku | ObjectId / string |  |
| store\_id | ObjectId | `null` = kho online |
| province\_code, ward\_code | string | denormalize từ store — phục vụ “Xem cửa hàng còn hàng” |
| qty\_on\_hand, qty\_reserved | int | `available = on_hand − reserved` |
| updated\_at, synced\_from |  | đồng bộ từ POS/ERP |

Unique index `{sku, store_id}`. Khi đặt hàng: transaction tăng `qty_reserved`; khi giao xong giảm `qty_on_hand`. Job cập nhật lại `products.variants.total_stock`.

### 5.9 `size_guides`

name (Đo size nhẫn, vòng tay, lắc, dây chuyền), content\_html, images\[\], `size_table: [{size, circumference_mm, diameter_mm}]`.

### 5.10 `gold_types` — Loại vàng

code (`SJC_9999`, `NHAN_TRON_9999`, `NT_750`…), name (“Vàng 750 (18K)”), purity Decimal128, karat\_label, group (`bar | ring | jewelry | raw_material`), buy\_only (bool — dòng “nguyên liệu mua ngoài” chỉ có giá mua), footnote, sort, status.

### 5.11 `gold_price_regions`

code, name (Hồ Chí Minh, Hà Nội, Đà Nẵng, Miền Tây, Tây Nguyên, Đông Nam Bộ), province\_codes\[\], sort, is\_default.

### 5.12 `gold_prices` — time series

```javascript
db.createCollection("gold_prices", { timeseries: { timeField: "ts", metaField: "meta", granularity: "minutes" } })
{ ts: ISODate("2026-11-12T08:54:30Z"), meta: { region_code: "HCM", gold_type_code: "NT_750" },
  buy: 9220000, sell: 9820000, unit: "chi", updated_by: ObjectId }  // lưu đồng/chỉ, hiển thị chia 1.000
```

Trang giá vàng lấy bản ghi mới nhất mỗi `gold_type_code` theo vùng; cùng dữ liệu này vẽ biểu đồ lịch sử và cấp giá cho sản phẩm `pricing_mode = by_gold_rate`.

## 6. Nhóm Khách hàng, Bán hàng & Thanh toán (14 collection)

Khách hàng đăng nhập bằng **số điện thoại + OTP** (không mật khẩu), nên `phone` là khoá định danh. Đơn hàng là snapshot đầy đủ để không phụ thuộc dữ liệu sản phẩm/khuyến mãi về sau.

### 6.1 `customers`

| Field | Kiểu | Ghi chú |
| --- | --- | --- |
| code | string unique | mã KH (đồng bộ CRM/POS) |
| phone | string unique | chuẩn hoá `0xxxxxxxxx` |
| salutation | enum | `mr \| ms` (Anh/Chị) |
| full\_name, email, birthday, gender |  | birthday dùng cho ưu đãi sinh nhật |
| avatar | string |  |
| addresses | \[{\_id, full\_name, phone, province\_code, province\_name, ward\_code, ward\_name, street, is\_default}\] | tối đa 10; địa chỉ 2 cấp sau sáp nhập |
| company\_invoice | {company\_name, tax\_code, phone, address, province\_code, ward\_code} | gợi ý lại cho lần sau |
| membership | {tier\_id, tier\_code, points, lifetime\_spent, tier\_expires\_at} | hạng thẻ myPNJ |
| zalo | {user\_id, follow\_oa: bool} | gửi OTP/ZNS qua Zalo |
| marketing\_opt\_in | bool | checkbox “Đồng ý nhận thông tin…” |
| stats | {order\_count, total\_spent, last\_order\_at} |  |
| tags, source, note |  | phân khúc, nguồn (web, app, store) |
| status | enum | `active \| blocked` |
| last\_login\_at, created\_at, updated\_at, deleted\_at |  |  |

### 6.2 `otp_codes`

phone, channel (`zalo / sms`), code\_hash, purpose (`login / verify_phone`), attempts, ip, expires\_at (**TTL index** `expireAfterSeconds: 0`), used\_at. Rate-limit theo phone + IP bằng Redis.

### 6.3 `wishlists`

customer\_id, product\_id, variant\_id, created\_at. Unique `{customer_id, product_id}`.

### 6.4 `membership_tiers`

code, name, min\_spent (VND), point\_rate (điểm / 1.000đ), benefits\_html, discount\_pct, card\_image, sort.

### 6.5 `loyalty_transactions`

customer\_id, type (`earn / redeem / adjust / expire`), points (+/−), balance\_after, order\_id, reason, created\_by, created\_at.

### 6.6 `carts`

| Field | Kiểu | Ghi chú |
| --- | --- | --- |
| customer\_id \| session\_id | ObjectId / string | khách vãng lai dùng session; merge khi đăng nhập |
| items | \[{\_id, product\_id, variant\_id, sku, size, qty, selected: bool, price\_snapshot, added\_at}\] | `selected` = checkbox từng dòng trong giỏ |
| coupon\_codes | \[string\] |  |
| expires\_at | Date | TTL 30 ngày cho giỏ khách vãng lai |

Giá trong giỏ luôn tính lại từ `products` khi hiển thị; `price_snapshot` chỉ để cảnh báo “giá đã thay đổi”.

### 6.7 `orders` (document mẫu)

```javascript
{
  _id, order_no: "PNJ261112000123",            // unique, sinh theo ngày
  channel: "web",                               // web | app | store_order | hotline
  customer_id: ObjectId | null,
  buyer: { salutation: "ms", full_name, phone, email, birthday },
  items: [{
    product_id, variant_id, sku, code, name, image, size, qty,
    unit_price: 3516000, compare_at_price, discount: 0, line_total: 3516000,
    gold_weight: Decimal128, attrs_snapshot: { gold_karat: "10k" },
    gifts: [ { product_id, name, value } ]       // quà tặng kèm từ khuyến mãi
  }],
  fulfillment: {
    method: "delivery",                          // delivery | store_pickup
    shipping_address: { full_name, phone, province_code, province_name, ward_code, ward_name, street },
    pickup_store_id: ObjectId | null, pickup_store_snapshot: { name, address },
    express_3h: true, shipping_fee: 0, carrier: "pnjfast", tracking_no, delivered_at
  },
  ecard: {                                       // thiệp điện tử qua SMS
    enabled: true, recipient_phone, send_mode: "on_delivered", // on_delivered | scheduled
    scheduled_at, template_id, category_code: "tang_me", message, sent_at, sms_status
  },
  company_invoice: { requested: true, company_name, tax_code, phone, address, province_code, ward_code },
  consents: { marketing: true, personal_data: true, consent_version: "2026-07" },
  payment: {
    method_code: "vnpay",                        // cod | card_intl | bank_transfer | vnpay | momo | zalopay | installment_0 | qr
    status: "pending",                           // pending | paid | partially_paid | failed | refunded
    installment: { plan_id, bank_code, months: 6, monthly_amount: 290167 },
    paid_amount: 0, paid_at
  },
  promotions_applied: [ { promotion_id, coupon_code, name, type, discount_amount } ],
  amounts: { subtotal: 3516000, discount: 0, shipping_fee: 0, points_redeemed_value: 0, grand_total: 3516000, vat_included: true },
  loyalty: { points_earned, points_redeemed },
  note: "…", admin_note: "…",
  status: "pending",   // pending | confirmed | processing | ready_for_pickup | shipping | delivered | completed | cancelled | returned
  status_history: [ { from, to, at, by_admin_id, by: "system", note } ],
  assigned_store_id, assigned_admin_id,
  cancel_reason, cancelled_at, completed_at,
  e_invoice_id, source: { utm_source, utm_campaign, referrer, ip, user_agent },
  created_at, updated_at
}
```

### 6.8 `payment_methods`

code, name, description (“Chỉ thanh toán trực tiếp sau khi nhận và đồng kiểm”), logo, gateway (`vnpay / momo / zalopay / onepay / payoo / manual`), config (encrypted: merchant\_id, secret…), min\_amount, max\_amount (COD bị chặn khi vàng ≥ 5 triệu/ngày theo quy định), allowed\_fulfillment\[\], notice\_html (cảnh báo nghị định), sort, status.

### 6.9 `payment_transactions`

order\_id, order\_no, method\_code, gateway, gateway\_txn\_id (unique), amount, status (`init / success / failed / refunded`), request\_payload, response\_payload, ipn\_payload, signature\_valid, created\_at. Mỗi lần khách bấm thanh toán = 1 bản ghi.

### 6.10 `banks`

code, name, short\_name, logo, supports\_installment, sort.

### 6.11 `installment_plans`

provider (`payoo`), bank\_code, months \[3, 6, 9, 12\], interest\_rate (0), fee\_pct, min\_order\_amount, applies\_to (`jewelry, watch`), excluded\_category\_ids, start\_at, end\_at, status. Dùng để tính “Chỉ cần trả Xđ/tháng” và nhãn 0%.

### 6.12 `e_invoices`

order\_id, customer\_id, invoice\_no, series, issued\_at, buyer\_type (`personal / company`), company\_name, tax\_code, total, vat\_amount, pdf\_url, xml\_url, provider (`misa / viettel / vnpt`), status.

### 6.13 `return_requests` — Thu đổi 48h / hoàn tiền

order\_id, customer\_id, items\[{sku, qty, reason}\], type (`exchange / refund / warranty`), media\[\], status (`requested / approved / rejected / received / refunded / closed`), refund\_amount, refund\_method, handled\_by, history\[\], created\_at.

### 6.14 `reviews`

| Field | Kiểu | Ghi chú |
| --- | --- | --- |
| product\_id, variant\_id, order\_id, customer\_id | ObjectId | order\_id → gắn nhãn “đã mua hàng” |
| author\_name, author\_phone\_masked | string |  |
| rating | int 1–5 |  |
| content | string |  |
| media | \[{url, type: image\|video}\] | bộ lọc “Có hình ảnh/video” → thêm field `has_media` |
| status | enum | `pending \| approved \| rejected \| hidden` — admin duyệt |
| reply | {content, admin\_id, replied\_at} | phản hồi của shop |
| helpful\_count, created\_at |  |  |

Khi duyệt/xoá review: job cập nhật lại `products.rating`.

## 7. Nhóm Khuyến mãi, Cửa hàng & Nội dung (21 collection)

Site có ít nhất 6 kiểu ưu đãi khác nhau (giảm %, tặng quà theo giá trị sản phẩm, mua nhiều giảm nhiều, tặng quà theo hoá đơn, giảm theo ví thanh toán, mã coupon) và ưu đãi theo 6 vùng, nên `promotions` dùng một engine “điều kiện + hành động” thay vì mỗi kiểu một bảng.

### 7.1 `promotions`

| Field | Kiểu | Ghi chú |
| --- | --- | --- |
| name, code, description\_html, terms\_url |  | link “Xem chi tiết” |
| type | enum | `product_discount` (−45%, ưu đãi đến 9%) · `gift_with_purchase` (quà tặng đến 1 triệu) · `tiered_quantity` (mua càng nhiều giá càng yêu) · `order_threshold_gift` (tặng tranh cho hoá đơn từ 25 triệu) · `payment_method` (Zalopay giảm đến 100K) · `coupon` |
| scope | {product\_ids, category\_ids, brand\_ids, collection\_ids, product\_line\_ids, exclude\_product\_ids, all\_products: bool} | sản phẩm áp dụng |
| conditions | {min\_order\_amount, min\_qty, payment\_method\_codes\[\], customer\_tier\_codes\[\], channels\[\], region\_codes\[\], first\_order\_only} |  |
| actions | {discount\_type: `percent` / `fixed`, discount\_value, max\_discount, tiers: \[{min\_qty, percent}\], gifts: \[{product\_id, qty, max\_value}\]} |  |
| badge | {text, style: gift / discount / star, show\_on\_card, show\_on\_detail} | chữ hiển trên card và khối “Ưu đãi:” |
| priority, stackable | int / bool | giải quyết khi nhiều khuyến mãi trùng |
| usage\_limit, used\_count | int |  |
| start\_at, end\_at, status |  | `draft / scheduled / running / paused / ended` |

### 7.2 `coupons`

code (unique, upper-case), promotion\_id, type (`public` dùng chung, `personal` gán `customer_id`), usage\_limit\_total, usage\_limit\_per\_customer, used\_count, start\_at, end\_at, status. Hiển trong “Chọn ưu đãi có sẵn” khi `is_listed = true`.

### 7.3 `coupon_usages`

coupon\_id, code, customer\_id, phone, order\_id, discount\_amount, used\_at. Unique `{coupon_id, order_id}`; đếm lượt theo khách bằng index `{coupon_id, customer_id}`.

### 7.4 `gift_cards` — Phiếu quà tặng điện tử

Mệnh giá bán là sản phẩm `type: egift` trong `products` (Diamond 5 triệu … Silver 100K). Khi đơn thanh toán xong, phát hành thẻ: code (unique, mã hoá), pin\_hash, product\_id, order\_id, face\_value, balance, purchaser\_customer\_id, recipient {name, phone, email, message}, issued\_at, expires\_at, status (`active / redeemed / expired / void`), redemptions \[{order\_id, amount, at}\]. Không áp dụng cho đơn xuất hoá đơn công ty (quy tắc checkout).

### 7.5 `ecard_categories` và 7.6 `ecard_templates` — Thiệp điện tử

`ecard_categories`: code, name (Tặng mẹ yêu, Thả thính, Cảm ơn, Chúc mừng, Xin lỗi, Đám cưới, Ngày gia đình, Vu lan, 20/10, Nhà giáo, Giáng Sinh), sort, active\_from/active\_to (hiện theo mùa), status.

`ecard_templates`: category\_id, name, image\_url, default\_message, sms\_template (nội dung SMS có biến `{sender}`, `{link}`), sort, status. Link thiệp trỏ tới trang xem thiệp dùng `orders.ecard`.

### 7.7 `regions` — Vùng kinh doanh

code, name (Hồ Chí Minh, Miền Bắc, Miền Trung, Tây Nguyên, Đông Nam Bộ, Miền Tây), province\_codes\[\], banner, sort. Dùng cho khuyến mãi theo vùng; khác với `gold_price_regions` vì chia vùng khác nhau.

### 7.8 `locations` — Tỉnh/thành & phường/xã

code (mã hành chính), name, full\_name, level (`province / ward`), parent\_code, old\_codes\[\] (mapping trước sáp nhập — phục vụ “Tra cứu nhanh địa chỉ sau sáp nhập”), shipping\_zone, express\_3h\_available (bool), sort. Index `{level, parent_code}`.

### 7.9 `stores` — Cửa hàng

| Field | Kiểu | Ghi chú |
| --- | --- | --- |
| code, name | string | “Trung Tâm Kim Hoàn … 1044 Hùng Vương” |
| type | enum | `jewelry_center / store / watch_store / kiosk` |
| address, province\_code, ward\_code, region\_code |  |  |
| location | GeoJSON Point | **2dsphere** — tìm cửa hàng gần nhất, bản đồ |
| phone, email, manager\_admin\_id |  |  |
| opening\_hours | \[{day: 0–6, open: "09:00", close: "20:00"}\] | “Mở cửa 09h00; Đóng cửa 20h00” |
| services | \[enum\] | `pickup, buy_gold_raw, diamond_check, engraving, express_3h` |
| images, map\_url |  |  |
| accept\_store\_order, status, sort |  | nút “Đặt đơn tại cửa hàng”, lựa chọn “Nhận tại cửa hàng” |

### 7.10 `menus`

location (`header_top / mega_female / mega_male / mega_kids / footer_about / footer_service / footer_policy / mobile`), `items` là cây lồng nhau đến 3 cấp: {\_id, label, icon, link\_type (`category / brand / collection / page / post_category / url`), ref\_id, url, column\_group (Chủng loại, Dòng hàng, Chất liệu…), display (`text / logo`), badge (`NEW`), highlight\_color (mục Khuyến mãi màu đỏ), banner {image, url}, children\[\], sort, is\_active}. Một document mỗi location — đọc 1 lần, cache Redis.

### 7.11 `banners`

position (`home_hero / home_brand_carousel / category_top / mega_menu / popup / promo_page / store_page`), title, image\_desktop, image\_mobile, link\_url, target\_ids (category/brand đính kèm), region\_codes, sort, start\_at, end\_at, status, click\_count.

### 7.12 `home_sections`

type (`hero_slider / usp / category_icons / brand_carousel / product_tabs / collection_products / product_line_tabs / post_list / html`), title, sort, status, `config`: ví dụ `product_tabs` = \[{label: "Sản phẩm mới", source: "newest"}, {label: "Sản phẩm bán chạy", source: "best\_selling"}\], limit, `product_line_tabs` = \[product\_line\_id…\], `category_icons` = \[{category\_id, icon}\], `usp` = \[{icon, title, subtitle, url}\]. Admin kéo thả để sắp xếp trang chủ.

### 7.13 `landing_pages`

slug (`/disneypnj/`, `/trang-suc-thang-11`), title, blocks \[{type, config}\] (cùng cấu trúc home\_sections), product\_query {category\_ids, brand\_ids, collection\_ids, attrs}, seo, start\_at, end\_at, status.

### 7.14 `pages` — Trang tĩnh, hướng dẫn, chính sách

slug, title, type (`about / guide / policy / service`), content\_html, attachments\[\], seo, sort, status. Chính sách hậu mãi ở trang sản phẩm ref vào đây.

### 7.15 `post_categories` và 7.16 `posts` — Blog

`post_categories`: name, slug, parent\_id, ancestors, path (`/blog/thoi-trang/cam-nang-cuoi/`), description, sort, seo.

`posts`: title, slug, excerpt (sapo), content\_html, thumbnail, category\_id, category\_ids, tags\[\], author\_admin\_id, related\_product\_ids (gắn SP trong bài), is\_featured, view\_count, published\_at, status (`draft / scheduled / published`), seo, deleted\_at. Text index `{title, excerpt}`.

### 7.17 `faqs`

question, answer\_html, group (`product_general / payment / shipping / warranty`), category\_ids (áp cho loại SP nào), sort, status. Tab FAQ chi tiết sản phẩm = `products.faq_ids` hoặc tự lấy theo category.

### 7.18 `documents` — Quan hệ cổ đông & giấy tờ

title, group (`agm / financial_report / disclosure / license`), year, file\_url, file\_size, published\_at, status. Footer link giấy phép kinh doanh cũng ref ở đây.

### 7.19 `leads` — Yêu cầu tư vấn

type (`callback` nút Gọi ngay, `store_order`, `corporate_gift`, `wholesale`), full\_name, phone, email, company, product\_id, store\_id, message, status (`new / contacted / converted / closed`), assigned\_admin\_id, notes \[{admin\_id, content, at}\], source\_url, created\_at.

### 7.20 `consents` — Nhật ký đồng ý dữ liệu cá nhân

customer\_id, phone, type (`marketing / personal_data`), granted (bool), policy\_version, source (`checkout / register / account`), order\_id, ip, user\_agent, created\_at. Chỉ thêm, không sửa — bằng chứng tuân thủ quy định bảo vệ dữ liệu cá nhân.

### 7.21 `search_logs`

keyword, normalized, result\_count, customer\_id, session\_id, clicked\_product\_id, created\_at (TTL 180 ngày). Dùng cho báo cáo “từ khoá không có kết quả” và gợi ý tìm kiếm.

## 8. Nhóm Quản trị & Hệ thống (9 collection)

Tài khoản admin tách hẳn khỏi `customers` (guard `admin` riêng trong Laravel), phân quyền theo vai trò + giới hạn theo cửa hàng/vùng để nhân viên cửa hàng chỉ thấy đơn “nhận tại cửa hàng” của mình.

### 8.1 `admins`

| Field | Kiểu | Ghi chú |
| --- | --- | --- |
| name, email (unique), phone, avatar |  |  |
| password | string | bcrypt/argon2 |
| role\_ids | \[ObjectId\] |  |
| permissions\_extra | \[string\] | quyền cộng thêm ngoài role |
| scope | {store\_ids: \[\], region\_codes: \[\]} | rỗng = toàn hệ thống |
| two\_factor | {enabled, secret\_encrypted, recovery\_codes\_hash\[\]} | bắt buộc cho role có quyền thanh toán |
| status, last\_login\_at, last\_login\_ip |  |  |

### 8.2 `roles` và 8.3 `permissions`

`roles`: name (Super Admin, Quản lý sản phẩm, Marketing, CSKH, Kế toán, Nhân viên cửa hàng, Biên tập blog), slug, permissions: \[string\], is\_system.

`permissions`: name dạng `module.action` (vd `products.create`, `orders.update_status`, `gold_prices.update`, `promotions.publish`), module, description. Nếu dùng `spatie/laravel-permission` thì theo schema của package (hỗ trợ MongoDB qua model override).

### 8.4 `activity_logs` — Nhật ký thao tác

admin\_id, action (`create / update / delete / login / export`), subject\_type (`products`…), subject\_id, changes {before, after} (chỉ field đổi), ip, user\_agent, created\_at (TTL tuỳ chọn 1–2 năm). Bắt buộc ghi cho đổi giá, đổi trạng thái đơn, hoàn tiền, cập nhật giá vàng.

### 8.5 `settings`

key-value theo group: `general` (tên công ty, địa chỉ, MST, giấy phép), `contact` (hotline, phím 1/2, giờ tổng đài, email), `social` (Facebook, Instagram, YouTube, Zalo OA), `checkout` (ngưỡng không dùng tiền mặt 5.000.000, câu thông báo nghị định, phí ship), `usp` (Giao 3H, 24/7, Thu đổi 48H), `seo` (meta mặc định, robots), `integrations` (khoá API mã hoá). Document: {group, key, value, type, is\_public}.

### 8.6 `url_redirects`

from\_path (unique), to\_path, code (301/302), hit\_count, is\_active. Cần vì site dùng nhiều kiểu URL (`/site/san-pham/...html`, `/trang-suc-vang/`, `/blog/...`) — đổi slug không mất SEO.

### 8.7 `notification_templates`

code (`otp_login`, `order_placed`, `order_shipping`, `order_delivered`, `ecard_send`, `egift_issued`), channel (`sms / zalo_zns / email / push`), subject, body (biến `{order_no}`, `{name}`…), zns\_template\_id, status.

### 8.8 `notification_logs`

template\_code, channel, recipient, payload, provider\_message\_id, status (`queued / sent / failed / delivered`), error, related {type, id}, sent\_at. TTL 180 ngày.

### 8.9 `media`

path, url, disk, mime, size, width, height, alt, folder, uploaded\_by, used\_in \[{type, id}\]. Thư viện ảnh dùng chung cho mọi màn hình admin.

### Bản đồ menu trang quản trị → collection

| Menu admin | Chức năng | Collection |
| --- | --- | --- |
| Dashboard | Doanh thu, đơn mới, top sản phẩm, từ khoá không kết quả | aggregate `orders`, `search_logs` |
| Sản phẩm | CRUD, biến thể size, import/export Excel, gán BST, nhãn | `products`, `media` |
| Danh mục · Thương hiệu · BST · Dòng hàng | Cây kéo thả, banner, SEO | `categories`, `brands`, `collections`, `product_lines` |
| Thuộc tính & bộ lọc | Tạo thuộc tính, option, bộ thuộc tính | `attributes`, `attribute_sets`, `size_guides` |
| Tồn kho | Theo cửa hàng, đồng bộ POS | `inventories` |
| Giá vàng | Nhập giá theo vùng, lịch sử, biểu đồ | `gold_types`, `gold_price_regions`, `gold_prices` |
| Đơn hàng | Danh sách lọc theo trạng thái/cửa hàng, đổi trạng thái, in, hoàn tiền, thu đổi | `orders`, `payment_transactions`, `return_requests`, `e_invoices` |
| Khách hàng | Hồ sơ, hạng thẻ, điểm, đơn | `customers`, `membership_tiers`, `loyalty_transactions`, `wishlists` |
| Khuyến mãi | Chương trình, mã giảm, e-gift, thiệp | `promotions`, `coupons`, `coupon_usages`, `gift_cards`, `ecard_*` |
| Thanh toán & trả góp | Bật/tắt cổng, cấu hình, ngân hàng | `payment_methods`, `banks`, `installment_plans` |
| Cửa hàng | CRUD, giờ mở cửa, bản đồ, dịch vụ | `stores`, `locations`, `regions` |
| Nội dung | Menu, banner, trang chủ, landing, trang tĩnh, FAQ, IR | `menus`, `banners`, `home_sections`, `landing_pages`, `pages`, `faqs`, `documents` |
| Blog | Bài viết, chuyên mục | `posts`, `post_categories` |
| Đánh giá | Duyệt, trả lời | `reviews` |
| Lead / CSKH | Yêu cầu gọi lại, quà doanh nghiệp | `leads`, `consents` |
| Hệ thống | Admin, phân quyền, cấu hình, redirect, mẫu thông báo, nhật ký | `admins`, `roles`, `permissions`, `settings`, `url_redirects`, `notification_*`, `activity_logs` |

## 9. Index, hiệu năng và triển khai Laravel

Bộ lọc danh mục (“Xem 5506 kết quả”) là truy vấn nặng nhất; nó chạy trên 1 compound index nhờ attribute pattern `attrs.k / attrs.v`. Các index bắt buộc:

| Collection | Index | Phục vụ |
| --- | --- | --- |
| products | `{slug: 1}` unique · `{code: 1}` unique · `{"variants.sku": 1}` unique | trang chi tiết, giỏ hàng |
| products | `{status: 1, category_ids: 1, published_at: -1}` | danh mục + sắp xếp mới nhất |
| products | `{status: 1, category_ids: 1, price_min: 1}` · `{status: 1, "stats.sold_count": -1}` | sắp theo giá, bán chạy |
| products | `{"attrs.k": 1, "attrs.v": 1, status: 1}` | mọi bộ lọc (dùng `$elemMatch`) |
| products | `{brand_id: 1}` · `{collection_ids: 1}` · `{product_line_id: 1}` | landing thương hiệu, BST, dòng hàng |
| products | Atlas Search index trên `name, code, display_code` (analyzer `lucene.vietnamese` hoặc bỏ dấu) | tìm kiếm nhanh |
| inventories | `{sku: 1, store_id: 1}` unique · `{product_id: 1, province_code: 1, ward_code: 1}` | xem cửa hàng còn hàng |
| stores | `{location: "2dsphere"}` · `{province_code: 1, ward_code: 1, status: 1}` | cửa hàng gần nhất, lọc địa chỉ |
| categories, post\_categories | `{slug: 1}` unique · `{path: 1}` · `{parent_id: 1, sort: 1}` | cây, breadcrumb |
| customers | `{phone: 1}` unique · `{email: 1}` sparse · `{"membership.tier_code": 1}` | đăng nhập, phân khúc |
| otp\_codes | `{expires_at: 1}` TTL 0 · `{phone: 1, purpose: 1}` | OTP |
| carts | `{customer_id: 1}` unique sparse · `{session_id: 1}` · `{expires_at: 1}` TTL | giỏ hàng |
| orders | `{order_no: 1}` unique · `{customer_id: 1, created_at: -1}` · `{status: 1, created_at: -1}` · `{"buyer.phone": 1}` · `{"fulfillment.pickup_store_id": 1, status: 1}` | tra cứu, admin lọc |
| payment\_transactions | `{gateway_txn_id: 1}` unique · `{order_id: 1}` | IPN, đối soát |
| reviews | `{product_id: 1, status: 1, created_at: -1}` · `{product_id: 1, has_media: 1}` | tab đánh giá |
| promotions | `{status: 1, start_at: 1, end_at: 1}` | engine khuyến mãi |
| coupons | `{code: 1}` unique | áp mã |
| gold\_prices | time series, metaField `meta` | giá hiện tại + lịch sử |
| posts | `{slug: 1}` unique · `{status: 1, published_at: -1}` · `{category_ids: 1, published_at: -1}` | blog |
| url\_redirects | `{from_path: 1}` unique | middleware redirect |

**Truy vấn bộ lọc mẫu** (Chất liệu Vàng + Tuổi vàng 10K hoặc 14K + Giới tính Nữ):

```javascript
db.products.find({
  status: "active", category_ids: catId,
  $and: [
    { attrs: { $elemMatch: { k: "material", v: "gold" } } },
    { attrs: { $elemMatch: { k: "gold_karat", v: { $in: ["10k", "14k"] } } } }
  ],
  audiences: "female"
}).sort({ published_at: -1 }).limit(20)
```

Số đếm mỗi option trong modal (facet) dùng `$facet` hoặc Atlas Search `facet`; cache Redis 5 phút theo `category + filter hash`.

### Triển khai Laravel + MongoDB

1. `composer require mongodb/laravel-mongodb` (cần PHP extension `mongodb`); cấu hình connection `mongodb` trong `config/database.php` với DSN replica set.
2. Model kế thừa `MongoDB\Laravel\Eloquent\Model`, khai báo `$connection = 'mongodb'`, `$collection = 'products'`; quan hệ dùng `belongsTo`, `hasMany`, `belongsToMany` (lưu mảng ID), dữ liệu nhúng dùng `embedsMany` / `embedsOne` hoặc cast `array`.
3. Cast tiền về `int`; tạo cast riêng `Decimal128Cast` cho trọng lượng, carat.
4. Migration chỉ dùng để tạo index, TTL, time series và `$jsonSchema` validator (`Schema::create(..., fn($c) => $c->unique('slug'))`).
5. Đặt hàng chạy trong `DB::connection('mongodb')->transaction(...)`: tạo order → giữ kho (`inventories.qty_reserved`) → ghi `coupon_usages` → xoá dòng đã chọn khỏi giỏ.
6. Job/queue: cập nhật `products.promo_badges`, `rating`, `variants.total_stock`, `price_min/max`; tính lại giá SP `by_gold_rate` mỗi khi có giá vàng mới; gửi OTP, ZNS, SMS thiệp điện tử theo `scheduled_at`.
7. Observer ghi `activity_logs` cho model admin sửa; policy theo `permissions` + `admins.scope`.
8. Admin panel: Filament (có hỗ trợ MongoDB qua package trên) hoặc Laravel + Inertia/Vue tự xây theo bản đồ menu ở mục 8.

## 10. Thiết lập giao diện FE (đo từ CSS thật của site)

Các giá trị dưới đây lấy bằng `getComputedStyle` trên trang chủ và trang chi tiết sản phẩm ngày 12/11/2026, viewport desktop 1456px. Site dùng **Roboto** làm font chủ đạo, màu chủ đạo **xanh navy #003468**, giá màu **vàng đồng #C48C46**, chữ thường **xám #5A5A5A**.

**Về font thương hiệu:** CSS có khai báo `PNJ`, `PNJBold`, `PNJItalic` (font riêng đặt làm, dùng cho slogan/banner) — đây là tài sản của PNJ, không được tải về dùng. Thay bằng font serif miễn phí gần phong cách: *Playfair Display* hoặc *Cormorant Garamond* (Google Fonts, hỗ trợ tiếng Việt). Logo và ảnh cũng cần làm mới.

### 10.1 Font

| Vai trò | Font trên site | Dùng cho bản clone |
| --- | --- | --- |
| Chữ chính (\~90% text) | Roboto 400 / 600 / 700 | Roboto (Google Fonts), weight 300, 400, 500, 600, 700 |
| Chữ mảnh (nhãn ưu đãi, copyright) | Robotolight | Roboto 300 |
| Tiêu đề cột footer | Open Sans 700 | Open Sans 700 |
| Serif phụ | Robotoserif | Roboto Serif (Google Fonts) |
| Slogan / banner thương hiệu | PNJ, PNJBold, PNJItalic (độc quyền) | Playfair Display / Cormorant Garamond |
| Icon | PrimeIcons, swiper-icons, slick | PrimeIcons hoặc Lucide |

### 10.2 Bảng màu

| Token | Mã màu | Dùng ở đâu |
| --- | --- | --- |
| `primary` | #003468 | Tiêu đề section, tên SP trang chi tiết, giá trang chi tiết, hotline, USP, size đang chọn |
| `primary-dark` | #143765 | Nền tab đang chọn (Sản phẩm mới / Bán chạy) |
| `secondary` | #202E65 | Nút “Gọi ngay” (nền), viền + chữ nút “Thêm vào giỏ hàng” |
| `cta-red` | #AD2A36 | Nút “Mua ngay” |
| `gold` | #C48C46 | Giá trên card sản phẩm |
| `sale-red` | #DC2626 | Dòng ưu đãi trên card, % giảm, mục Khuyến mãi trong menu |
| `link` | #1D4ED8 | Link “Xem chi tiết” trong nội dung |
| `text` | #5A5A5A | Chữ thường, tên SP trên card, nhãn danh mục |
| `text-strong` | #282828 | Tiêu đề footer, copyright |
| `text-heading-alt` | #212B36 | Tab chưa chọn |
| `text-muted` | #4D4D4D / #4C4C4C | Top-bar, link footer, mã sản phẩm, viền chip size |
| `text-disabled` | #9B9B9B | Placeholder |
| `bg` | #FFFFFF | Nền trang |
| `bg-soft` | #EEEFF3 | Nền khối xám xanh (giỏ hàng, checkout) |
| `bg-blue-soft` | #ECF3FB | Nền section đầy sản phẩm |
| `bg-gray` | #F2F2F2 | Khối “Ưu đãi:”, card USP |
| `bg-gray-2` | #F5F6F8 / #EDEDED | Nền ảnh card, dòng bảng thông số xen kẽ |
| `overlay` | rgba(0,0,0,.35) | Nền mờ sau modal bộ lọc |

### 10.3 Thang chữ (font-size / weight / line-height)

| Thành phần | Size / weight / line-height | Màu |
| --- | --- | --- |
| Tiêu đề section (“Bạn đang tìm gì hôm nay?”, “Tin tức”) | 20 / 700 / 30, căn giữa, margin-bottom 24–40 | primary |
| Tab sản phẩm | 20 / 600 (đang chọn) – 400, padding 5×10, bo 6 | trắng trên primary-dark / text-heading-alt |
| Giá trang chi tiết | 20 / 400 | primary |
| Tên SP (h1) trang chi tiết | 18 / 400 / 27 | primary |
| USP (“MIỄN PHÍ”) | 18 / 700 / 27 | primary |
| Giá trên card | 16 / 600 / 24 | gold |
| Nhãn icon danh mục | 16 / 600 / 24 | text |
| Body, input, nút “Xem thêm” | 16 / 400 / 24 | text |
| Chip size | 15 / 400 / 22.5 | text; chọn: trắng trên primary |
| Tên SP trên card, menu Nữ/Nam/Trẻ em | 14 / 400 / 21 | text / đen |
| Top-bar, link footer, mã SP, chữ nút CTA | 13 / 400 / 19.5 (nút: 700) | text-muted |
| Tiêu đề cột footer | 13 / 700 / 28, Open Sans, chữ hoa | text-strong |
| Chữ nhỏ (ghi chú) | 11.5 / 400 / 18–24 | text-muted |
| Dòng ưu đãi trên card | 10 / 300 / 12 | sale-red |

### 10.4 Thành phần giao diện

| Thành phần | Thông số |
| --- | --- |
| Container | max-width **1152px** (một số khối 1200 / 1300px), banner full 1920px |
| Header | top-bar cao \~45px; thanh menu + ô tìm kiếm bo tròn nền xám bên phải |
| Nút “Mua ngay” | nền #AD2A36, cao 40, bo 8, full width, 2 dòng chữ (13/700 + dòng phụ nghiêng nhỏ) |
| Nút “Thêm vào giỏ” | outline 1px #202E65, chữ #202E65 13/700, cao 40, bo 8, chiếm 1/2 |
| Nút “Gọi ngay” | nền #202E65, chữ trắng, cao 40, bo 8, chiếm 1/2 |
| Chip size | 32×32, viền 1px #4C4C4C, bo 6, padding 4×8; đang chọn nền #003468 chữ trắng |
| Khối “Ưu đãi:” | header nền #F2F2F2 bo 8 8 0 0, padding 0×10; danh sách có icon tick tròn navy |
| Card sản phẩm | không viền, không bóng, ảnh nền xám nhạt, nội dung căn giữa, nhãn “NEW” góc trên phải, nhãn “0% Trả góp” góc dưới phải ảnh |
| Nút “Xem thêm” | nền trắng 50%, bo 8, padding 2×8 |
| Bo góc chung | 6px (chip, tab), 8px (nút, hộp), full (ô tìm kiếm, nút nổi Zalo/gọi) |
| Nút nổi | Zalo + gọi điện, góc phải dưới, tròn \~48px |
| Thư viện UI đang dùng | Swiper / Slick (slider), PrimeIcons, lớp tiện ích kiểu Tailwind |

### 10.5 Breakpoint

Các mốc xuất hiện nhiều nhất trong CSS: **480, 600, 768, 1024/1025, 1280, 1500px**. Đề xuất: `sm 480`, `md 768`, `lg 1025`, `xl 1280`, `2xl 1500`. Mobile: card 2 cột; desktop: 4 cột (card \~192px trong carousel, \~265px trong lưới danh mục).

### 10.6 Cấu hình dùng ngay

```css
:root {
  --font-sans: "Roboto", system-ui, sans-serif;
  --font-display: "Playfair Display", Georgia, serif;   /* thay cho font PNJ độc quyền */
  --font-footer: "Open Sans", "Roboto", sans-serif;
  --c-primary: #003468; --c-primary-dark: #143765; --c-secondary: #202E65;
  --c-cta: #AD2A36; --c-gold: #C48C46; --c-sale: #DC2626; --c-link: #1D4ED8;
  --c-text: #5A5A5A; --c-text-strong: #282828; --c-text-muted: #4D4D4D; --c-text-disabled: #9B9B9B;
  --c-bg: #FFFFFF; --c-bg-soft: #EEEFF3; --c-bg-blue: #ECF3FB; --c-bg-gray: #F2F2F2; --c-bg-gray-2: #F5F6F8;
  --radius-sm: 6px; --radius-md: 8px; --container: 1152px; --btn-h: 40px;
}
body { font: 400 16px/1.5 var(--font-sans); color: var(--c-text); background: var(--c-bg); }
```

```javascript
// tailwind.config.js
export default {
  theme: {
    screens: { sm: '480px', md: '768px', lg: '1025px', xl: '1280px', '2xl': '1500px' },
    container: { center: true, padding: '16px', screens: { xl: '1152px' } },
    extend: {
      fontFamily: { sans: ['Roboto', 'sans-serif'], display: ['"Playfair Display"', 'serif'], footer: ['"Open Sans"', 'sans-serif'] },
      colors: {
        primary: { DEFAULT: '#003468', dark: '#143765' }, secondary: '#202E65',
        cta: '#AD2A36', gold: '#C48C46', sale: '#DC2626', link: '#1D4ED8',
        ink: { DEFAULT: '#5A5A5A', strong: '#282828', muted: '#4D4D4D', disabled: '#9B9B9B' },
        surface: { soft: '#EEEFF3', blue: '#ECF3FB', gray: '#F2F2F2', gray2: '#F5F6F8' },
      },
      fontSize: {
        'tag': ['10px', '12px'], 'note': ['11.5px', '18px'], 'meta': ['13px', '19.5px'],
        'card': ['14px', '21px'], 'base': ['16px', '24px'], 'h3': ['18px', '27px'], 'h2': ['20px', '30px'],
      },
      borderRadius: { sm: '6px', md: '8px' },
      height: { btn: '40px', chip: '32px' },
    },
  },
}
```

Thiết lập này là bản chuẩn để FE bám theo. Các màu, font, cỡ chữ kiểu này không được bảo hộ riêng lẻ, nhưng ghép cùng logo, tên và ảnh của PNJ thì dễ bị xem là gây nhầm lẫn thương hiệu — bản clone nên có nhận diện riêng.

## 11. Thiết kế UI trang quản trị

Admin dùng một khung duy nhất (sidebar + topbar) và 4 mẫu màn hình lặp lại: **Danh sách**, **Form tạo/sửa**, **Chi tiết** (đơn hàng, khách hàng), **Cây kéo thả** (danh mục, menu). Mọi module ở mục 8 đều lắp từ các mẫu này và bộ component dùng chung, nên FE chỉ cần làm chuẩn một lần.

```text
┌──────────────┬────────────────────────────────────────────────────────────┐
│ Logo · Admin │ [Tìm đơn, SĐT, mã SP]     Phạm vi ▾   Thông báo   Nguyễn A │  topbar 56px
│              ├────────────────────────────────────────────────────────────┤
│ Dashboard    │ Sản phẩm / Sửa                                             │
│▌Sản phẩm     │ Vòng tay Vàng 10K 0000Y001642     [Xem trên site] [ Lưu ]  │
│ Đơn hàng (12)│ Chung | Biến thể/giá | Thuộc tính | Hình ảnh | Mô tả | ... │
│ Khách hàng   │ ┌──────────── cột chính 2/3 ───────┐ ┌── cột phụ 1/3 ──┐   │
│ Khuyến mãi   │ │ Biến thể theo size               │ │ Trạng thái      │   │
│ Giá vàng     │ │ Size  SKU      Trọng lượng  Giá  │ │ [Đang bán]      │   │
│ Cửa hàng     │ │ 51    …642-51  4.6241 phân  ...  │ ├─────────────────┤   │
│ Nội dung     │ │ + Thêm size từ option            │ │ Ảnh đại diện    │   │
│ Blog         │ │ Cách tính giá: theo giá vàng     │ ├─────────────────┤   │
│ Đánh giá (5) │ │ [Tính thử]                       │ │ Lịch sử         │   │
│ Hệ thống     │ └──────────────────────────────────┘ └─────────────────┘   │
│ 240px/64px   │ Có thay đổi chưa lưu                        [Huỷ] [ Lưu ]  │  thanh lưu dính đáy
└──────────────┴────────────────────────────────────────────────────────────┘
```

Sidebar và topbar cố định; vùng nội dung gồm header (breadcrumb, tiêu đề, nút chính), tab, cột chính 2/3, cột phụ 1/3, và thanh lưu chỉ hiện khi có thay đổi.

### 11.1 Khung & design system admin

| Thành phần | Quy cách |
| --- | --- |
| Font | Roboto, base 14px / 20px; tiêu đề trang 20/600; tiêu đề card 16/600; nhãn field 13/500 |
| Màu | Dùng lại token mục 10: `primary #003468` cho nút chính, link, menu đang chọn; nền trang `#F5F6F8`; card trắng viền `#E5E7EB`; chữ `#282828` / phụ `#5A5A5A` |
| Màu trạng thái | success `#16A34A` · warning `#D97706` · danger `#DC2626` · info `#2563EB` · neutral `#6B7280` |
| Sidebar | rộng 240px, thu gọn 64px (chỉ icon); nhóm theo mục 8; badge số đơn chờ xử lý, đánh giá chờ duyệt, lead mới |
| Topbar | cao 56px: tìm kiếm toàn cục (đơn theo mã/SĐT, sản phẩm theo mã/tên, khách theo SĐT), chọn cửa hàng/vùng (nếu `admins.scope` cho phép), chuông thông báo, menu tài khoản |
| Page header | breadcrumb · tiêu đề · nút chính bên phải (Tạo mới / Lưu) · menu “⋯” (Xuất Excel, Nhập Excel, Nhật ký) |
| Form | 2 cột: nội dung chính 2/3 + cột phải 1/3 (Trạng thái, Hiển thị, Ảnh đại diện, SEO); thanh lưu dính đáy khi có thay đổi chưa lưu; cảnh báo khi rời trang |
| Bảng | dòng 48px, header dính, chọn nhiều dòng → thanh bulk action; 20/50/100 dòng/trang; ẩn/hiện cột lưu theo admin |
| Responsive | ≥ 1280 đầy đủ; 768–1279 sidebar thu gọn; < 768 chỉ hỗ trợ xem đơn, đổi trạng thái, duyệt đánh giá (cho nhân viên cửa hàng dùng điện thoại) |

### 11.2 Component dùng chung

| Component | Hành vi |
| --- | --- |
| `DataTable` | Phân trang/sắp xếp phía server; cột có thể ẩn; checkbox chọn nhiều; thanh bulk action; trạng thái rỗng/đang tải/lỗi; đồng bộ bộ lọc lên URL query để chia sẻ link |
| `FilterBar` | Ô tìm + chip bộ lọc nhanh (trạng thái) + nút “Bộ lọc” mở drawer nâng cao; “Lưu bộ lọc” thành view riêng |
| `StatusBadge` | Map enum → màu trạng thái (bảng 11.4) |
| `MoneyInput` | Nhập VND, tự thêm dấu chấm hàng nghìn, lưu số nguyên, không cho số lẻ |
| `DecimalInput` | Trọng lượng (phân, 4 số lẻ), carat, hàm lượng; hiển thị đơn vị bên phải |
| `SlugInput` | Tự sinh từ tên (bỏ dấu tiếng Việt), kiểm tra trùng realtime, khi đổi slug đã xuất bản thì hỏi tạo redirect 301 |
| `MediaPicker` | Kéo thả nhiều ảnh/video, sắp xếp, alt text, chọn từ thư viện `media`, crop theo tỉ lệ (1:1 sản phẩm, 16:5 banner desktop, 1:1 banner mobile) |
| `RichTextEditor` | TipTap/CKEditor: heading, list, bảng, ảnh từ MediaPicker, nhúng sản phẩm (blog) |
| `RefSelect` | Select tìm kiếm async tới API (danh mục, thương hiệu, sản phẩm, cửa hàng), single/multi |
| `TreeSelect` / `SortableTree` | Chọn nút trong cây; kéo thả đổi cha/thứ tự (gọi API `reorder`) |
| `AttributeFields` | Sinh field động theo `attribute_sets` của danh mục đã chọn |
| `VariantGrid` | Bảng sửa nhanh biến thể: size · SKU · trọng lượng · giá · giá gốc · tồn · trạng thái; thêm hàng loạt size từ option |
| `Repeater` | Danh sách động (giờ mở cửa, bậc giảm giá, quà tặng, bảng size) |
| `DateRangePicker` | Khoảng thời gian lọc và lịch chạy khuyến mãi/banner, theo giờ Việt Nam |
| `SeoPanel` | title (đếm 60 ký tự), description (160), canonical, ảnh OG, noindex, preview kết quả Google |
| `AuditTimeline` | Lịch sử thay đổi từ `activity_logs` / `status_history` |
| `ConfirmDialog` | Xác nhận thao tác nguy hiểm; xoá hàng loạt phải gõ lại số lượng |
| `Can` | Ẩn/khoá nút theo quyền (`products.update`…) |
| `ImportWizard` | Nhập Excel 3 bước: tải file → xem trước + lỗi từng dòng → xác nhận (chạy queue) |

### 11.3 Màn hình theo module

| Màn hình | Cột danh sách | Bộ lọc | Form / nội dung | Hành động |
| --- | --- | --- | --- | --- |
| Dashboard | — | Khoảng ngày, cửa hàng | 4 thẻ số (doanh thu, số đơn, AOV, khách mới) · biểu đồ doanh thu theo ngày · đơn chờ xử lý · top 10 sản phẩm · từ khoá không kết quả · SP sắp hết hàng | — |
| Sản phẩm | Ảnh · Tên + mã · Danh mục · Thương hiệu · Giá (min–max) · Tồn · Nhãn (NEW, 3H, 0%) · Trạng thái · Cập nhật | Từ khoá, danh mục, thương hiệu, BST, dòng hàng, trạng thái, khoảng giá, còn/hết hàng, thiếu ảnh | 8 tab — xem 11.5 | Tạo, nhân bản, đổi trạng thái hàng loạt, gán BST/nhãn hàng loạt, nhập/xuất Excel, xem trên site |
| Danh mục | Cây: tên · slug · số SP · hiển thị | Từ khoá | Tên, slug, cha, loại, đối tượng (Nữ/Nam/Trẻ em), icon, banner, bộ thuộc tính, thứ tự nhóm lọc (kéo thả), sắp xếp mặc định, hướng dẫn size, nội dung SEO | Kéo thả cây, ẩn/hiện |
| Thương hiệu / BST / Dòng hàng | Logo/ảnh · Tên · Nhóm · Số SP · NEW · Nổi bật · Trạng thái | Nhóm, trạng thái | Tên, slug, nhóm/xuất xứ, logo, cover, banner, mô tả ngắn, ngày ra mắt (BST), BST cưới, SEO | Sắp xếp kéo thả |
| Thuộc tính | Code · Tên · Kiểu · Số option · Lọc · Hiện chi tiết | Kiểu, có lọc | Code, tên, kiểu nhập, đơn vị, kiểu hiển thị lọc, Repeater option (giá trị, nhãn, màu, thứ tự) | Khoá xoá khi đang dùng |
| Tồn kho | SKU · Sản phẩm · Size · Cửa hàng · Tồn · Đang giữ · Khả dụng · Đồng bộ lúc | Cửa hàng, tỉnh, SP, hết hàng | Sửa số lượng inline (ghi lý do) | Đồng bộ POS, nhập Excel |
| Giá vàng | Bảng theo vùng: loại vàng · mua · bán · thay đổi so với lần trước | Vùng, ngày | Nhập nhanh cả bảng 1 lần; cảnh báo khi lệch > 3%; biểu đồ lịch sử | Áp giá mới (tính lại SP theo giá vàng), sao chép sang vùng khác |
| Đơn hàng | Mã · Ngày · Khách (tên + SĐT) · Số SP · Tổng tiền · Thanh toán · Hình thức nhận · Cửa hàng · Trạng thái | Tab theo trạng thái + ngày, phương thức TT, trạng thái TT, giao/nhận, cửa hàng, tỉnh, coupon, kênh | Chi tiết — xem 11.6 | Xác nhận, chuyển trạng thái hàng loạt, in phiếu, xuất Excel |
| Thu đổi / hoàn tiền | Mã yêu cầu · Đơn · Loại · Số tiền · Trạng thái | Loại, trạng thái | Item, lý do, ảnh, số tiền hoàn, phương thức hoàn, ghi chú | Duyệt, từ chối, xác nhận đã nhận hàng, hoàn tiền |
| Khách hàng | Tên · SĐT · Email · Hạng · Điểm · Số đơn · Tổng chi · Đơn gần nhất · Trạng thái | Hạng, tag, nguồn, khoảng chi tiêu, sinh nhật trong tháng, đồng ý marketing | Chi tiết: hồ sơ, địa chỉ, đơn hàng, điểm, đánh giá, đồng ý, ghi chú | Cộng/trừ điểm (bắt buộc lý do), đổi hạng, khoá, gắn tag |
| Hạng thành viên | Tên · Chi tiêu tối thiểu · Tỉ lệ điểm · % giảm · Số khách | — | Các field mục 6.4 | Sắp xếp |
| Khuyến mãi | Tên · Loại · Phạm vi · Thời gian · Đã dùng/giới hạn · Ưu tiên · Trạng thái | Loại, trạng thái, đang chạy | Form đổi theo `type`: (1) Thông tin + badge, (2) Phạm vi SP (RefSelect + preview số SP), (3) Điều kiện, (4) Hành động (Repeater bậc/quà), (5) Lịch | Kích hoạt, tạm dừng, nhân bản, xem SP bị ảnh hưởng |
| Mã giảm giá | Mã · Chương trình · Loại · Đã dùng · Hạn · Trạng thái | Chương trình, loại, hết hạn | Mã, giới hạn, khách được gán, hiện trong “Chọn ưu đãi” | Sinh hàng loạt (tiền tố + số lượng), xuất file, xem lượt dùng |
| Phiếu quà tặng | Mã (che 1 phần) · Mệnh giá · Số dư · Người mua · Người nhận · Hạn · Trạng thái | Trạng thái, mệnh giá | Xem lịch sử sử dụng | Huỷ, gia hạn, gửi lại SMS |
| Thiệp điện tử | Lưới ảnh mẫu theo chủ đề | Chủ đề | Ảnh, lời chúc mặc định, mẫu SMS (chèn biến), mùa hiển thị | Xem trước SMS |
| Thanh toán & trả góp | Logo · Tên · Cổng · Min/Max · Bật/tắt | — | Config cổng (secret ẩn, chỉ ghi đè), thông báo nghị định; gói trả góp theo ngân hàng | Kéo thả thứ tự, test kết nối |
| Cửa hàng | Mã · Tên · Loại · Tỉnh/Phường · SĐT · Giờ · Dịch vụ · Trạng thái | Tỉnh, vùng, loại, dịch vụ | Địa chỉ + chọn điểm trên bản đồ (lấy tọa độ), giờ mở cửa theo thứ, dịch vụ, ảnh | Bật/tắt đặt đơn tại cửa hàng |
| Địa giới hành chính | Cây Tỉnh → Phường | Tỉnh | Mã cũ trước sáp nhập, vùng ship, hỗ trợ 3H | Nhập từ file chuẩn |
| Menu | Chọn vị trí → cây mục | — | Mỗi mục: nhãn, icon, kiểu link + RefSelect, nhóm cột, logo/text, NEW, màu, banner | Kéo thả 3 cấp, xem trước mega menu |
| Banner | Ảnh · Tiêu đề · Vị trí · Thời gian · Click · Trạng thái | Vị trí, đang chạy | Ảnh desktop + mobile, link, vùng, lịch | Kéo thả thứ tự trong vị trí |
| Trang chủ / Landing | Danh sách section | — | Builder: thêm section theo `type`, form config tương ứng | Kéo thả, ẩn/hiện, xem trước |
| Trang tĩnh / FAQ / Tài liệu IR | Tiêu đề · Loại/nhóm · Cập nhật · Trạng thái | Loại | RichText, file đính kèm, SEO | — |
| Blog | Ảnh · Tiêu đề · Chuyên mục · Tác giả · Lượt xem · Ngày đăng · Trạng thái | Chuyên mục, trạng thái, tác giả | Tiêu đề, sapo, nội dung, ảnh, chuyên mục, tag, SP liên quan, hẹn giờ, SEO | Lưu nháp, hẹn giờ, xem trước |
| Đánh giá | SP · Khách · Sao · Nội dung rút gọn · Có ảnh · Đã mua · Ngày · Trạng thái | Sao, trạng thái, có ảnh | Xem đầy đủ + ô trả lời | Duyệt/ẩn hàng loạt |
| Lead | Loại · Tên · SĐT · SP/Cửa hàng · Ngày · Phụ trách · Trạng thái | Loại, trạng thái, phụ trách | Ghi chú cuộc gọi (timeline) | Gán người, đổi trạng thái |
| Admin & phân quyền | Tên · Email · Vai trò · Phạm vi · 2FA · Đăng nhập gần nhất | Vai trò, trạng thái | Vai trò = ma trận checkbox module × hành động (view, create, update, delete, export, publish) | Mời qua email, reset 2FA, khoá |
| Cấu hình | Tab theo `settings.group` | — | Form key-value có kiểu | — |
| Redirect / Mẫu thông báo / Nhật ký | Cột theo field mục 8 | Theo field | — | Gửi thử thông báo, xem diff nhật ký |

### 11.4 Màu trạng thái đơn hàng

| Trạng thái | Nhãn | Màu | Chuyển được sang |
| --- | --- | --- | --- |
| pending | Chờ xác nhận | warning | confirmed, cancelled |
| confirmed | Đã xác nhận | info | processing, cancelled |
| processing | Đang chuẩn bị | info | shipping, ready\_for\_pickup, cancelled |
| ready\_for\_pickup | Chờ khách nhận | info | completed, cancelled |
| shipping | Đang giao | info | delivered, returned |
| delivered | Đã giao | success | completed, returned |
| completed | Hoàn tất | success | returned (trong 48h) |
| cancelled | Đã huỷ | neutral | — |
| returned | Hoàn/trả | danger | — |

API từ chối mọi chuyển trạng thái ngoài bảng này; UI chỉ hiện nút cho trạng thái hợp lệ.

### 11.5 Form sản phẩm (8 tab)

1. **Thông tin chung** — tên, mã, mã hiển thị, slug, loại, danh mục chính + phụ, thương hiệu, dòng hàng, BST, đối tượng.
2. **Biến thể & giá** — trục size, `VariantGrid`, cách tính giá (cố định / theo giá vàng: loại vàng, tiền công, tiền đá, % lợi nhuận, nút “Tính thử”), ghi chú giá, ghi chú card.
3. **Thuộc tính** — `AttributeFields` theo bộ thuộc tính; kéo thả thứ tự bảng thông số hiển thị; chứng nhận kim cương.
4. **Hình ảnh & video** — `MediaPicker`, ảnh đầu = ảnh card.
5. **Mô tả & hậu mãi** — mô tả ngắn, RichText, chính sách hậu mãi (chọn page), FAQ (chọn nhiều), hướng dẫn size.
6. **Liên kết** — SP tương tự, SP theo bộ.
7. **Hiển thị & nhãn** — trạng thái, ngày xuất bản, cờ NEW / bán chạy / nổi bật / giao 3H / trả góp 0% / chỉ online / đặt tại cửa hàng / bắt buộc chọn size; xem khuyến mãi đang áp (chỉ đọc).
8. **SEO** — `SeoPanel`.

Cột phải luôn hiện: trạng thái, ảnh đại diện, tồn kho tổng theo size, nút “Xem trên site”, `AuditTimeline`.

### 11.6 Chi tiết đơn hàng

Cột trái: danh sách sản phẩm (ảnh, tên, size, SL, đơn giá, quà tặng kèm), bảng tiền (tạm tính, giảm, ship, tổng), khuyến mãi đã áp, giao dịch thanh toán, timeline trạng thái. Cột phải: khách (link hồ sơ, hạng), giao/nhận (địa chỉ hoặc cửa hàng), thiệp điện tử (xem trước, trạng thái gửi, gửi lại), hoá đơn công ty, ghi chú khách, ghi chú nội bộ, người phụ trách. Thanh hành động: nút trạng thái kế tiếp hợp lệ, Huỷ (bắt buộc lý do), In phiếu, Xuất hoá đơn điện tử, Tạo yêu cầu thu đổi.

## 12. API Admin

REST JSON tại `/api/admin/v1`, xác thực bằng Laravel Sanctum (cookie SPA cho admin web, token cho tool nội bộ), mọi route bọc middleware `auth:admin`, `2fa`, `permission:<module>.<action>` và `scope` (lọc theo cửa hàng/vùng của admin). Mỗi module CRUD theo một khuôn, chỉ liệt kê riêng các endpoint nghiệp vụ.

### 12.1 Quy ước chung

| Hạng mục | Quy ước |
| --- | --- |
| ID | `_id` trả về dạng string `id`; tiền là số nguyên VND; Decimal128 trả về string (`"4.6241"`) để không mất chính xác; thời gian ISO 8601 UTC |
| Phân trang | `?page=1&per_page=20` (tối đa 100); export lớn dùng job |
| Sắp xếp | `?sort=-created_at,name` (dấu `-` = giảm dần), chỉ cho phép field có trong whitelist của module |
| Lọc | `?q=từ khoá&filter[status]=active&filter[category_id]=...&filter[price_min][gte]=1000000&filter[created_at][between]=2026-11-01,2026-11-30` |
| Chọn field | `?fields=id,name,price_min` · nạp quan hệ `?include=brand,categories` |
| Response đơn | `{ "data": {...} }` |
| Response danh sách | `{ "data": [...], "meta": { "page": 1, "per_page": 20, "total": 5506, "last_page": 276 } }` |
| Lỗi | `{ "message": "Dữ liệu không hợp lệ", "code": "VALIDATION_FAILED", "errors": { "variants.0.price": ["Giá phải lớn hơn 0"] } }` |
| Mã HTTP | 200 đọc/sửa · 201 tạo · 204 xoá · 401 chưa đăng nhập · 403 thiếu quyền/ngoài scope · 404 · 409 xung đột phiên bản hoặc chuyển trạng thái sai · 422 validate · 429 rate limit |
| Khoá lạc quan | Mọi `PUT/PATCH` gửi kèm `updated_at` (hoặc header `If-Match`); lệch → 409 để 2 admin không ghi đè nhau |
| Idempotency | Thao tác tiền (hoàn tiền, cộng điểm) bắt buộc header `Idempotency-Key` |
| Bulk | `POST /{module}/bulk` body `{ "action": "set_status", "ids": [...], "payload": {...} }` → trả số thành công/lỗi từng ID |
| Import/Export | `POST /{module}/import` (multipart) → `{ job_id }`; `POST /{module}/export` → `{ job_id }`; `GET /jobs/{id}` → tiến độ + link file |
| Nhật ký | Mọi request ghi `activity_logs` qua middleware (trừ GET) |

**Khuôn CRUD** áp cho mọi module (thay `{module}`):

| Method | Path | Quyền |
| --- | --- | --- |
| GET | `/{module}` | `{module}.view` |
| POST | `/{module}` | `{module}.create` |
| GET | `/{module}/{id}` | `{module}.view` |
| PATCH | `/{module}/{id}` | `{module}.update` |
| DELETE | `/{module}/{id}` | `{module}.delete` (xóa mềm nếu collection có `deleted_at`) |
| POST | `/{module}/{id}/restore` | `{module}.delete` |
| POST | `/{module}/bulk` | theo action |
| GET | `/{module}/{id}/activity` | `{module}.view` |

Module có khuôn CRUD: `products, categories, brands, collections, product-lines, attributes, attribute-sets, size-guides, gold-types, gold-price-regions, customers, membership-tiers, payment-methods, banks, installment-plans, promotions, coupons, ecard-categories, ecard-templates, regions, stores, menus, banners, home-sections, landing-pages, pages, post-categories, posts, faqs, documents, leads, admins, roles, settings, url-redirects, notification-templates, media`.

### 12.2 Xác thực & tài khoản admin

| Method | Path | Ghi chú |
| --- | --- | --- |
| POST | `/auth/login` | email + mật khẩu → `{ requires_2fa: true, challenge_id }` |
| POST | `/auth/2fa/verify` | mã TOTP hoặc mã khôi phục → phiên đăng nhập |
| POST | `/auth/logout` |  |
| POST | `/auth/forgot-password` · `/auth/reset-password` | gửi link email, token 60 phút |
| GET | `/me` | thông tin + `permissions[]` + `scope` — FE dùng để ẩn menu/nút |
| PATCH | `/me` · `/me/password` · `/me/2fa` |  |
| GET | `/permissions` | danh sách quyền nhóm theo module (vẽ ma trận vai trò) |
| POST | `/admins/{id}/invite` · `/admins/{id}/reset-2fa` |  |

### 12.3 Endpoint nghiệp vụ theo module

| Module | Method | Path | Quyền | Ghi chú |
| --- | --- | --- | --- | --- |
| Dashboard | GET | `/dashboard/summary?from&to&store_id` | `dashboard.view` | doanh thu, số đơn, AOV, khách mới |
| Dashboard | GET | `/dashboard/revenue-series?from&to&interval=day` | `dashboard.view` | dữ liệu biểu đồ |
| Dashboard | GET | `/dashboard/top-products` · `/dashboard/low-stock` · `/dashboard/search-no-result` | `dashboard.view` |  |
| Tìm toàn cục | GET | `/search?q=` | đã đăng nhập | trả nhóm orders / products / customers (mỗi nhóm 5) |
| Sản phẩm | POST | `/products/{id}/duplicate` | `products.create` | nhân bản, đổi code/slug, status draft |
| Sản phẩm | PUT | `/products/{id}/variants` | `products.update` | thay toàn bộ mảng biến thể (VariantGrid) |
| Sản phẩm | POST | `/products/{id}/price-preview` | `products.update` | tính thử giá theo giá vàng hiện tại |
| Sản phẩm | GET | `/products/{id}/promotions` | `products.view` | khuyến mãi đang áp |
| Sản phẩm | GET | `/products/check-slug?slug=&except_id=` | `products.view` | kiểm tra trùng realtime |
| Danh mục, menu, blog category | GET | `/categories/tree` (tương tự `/post-categories/tree`, `/menus/{id}`) | `.view` | trả cây lồng |
| Danh mục, menu | POST | `/categories/reorder` · `/menus/{id}/items/reorder` | `.update` | body `[{id, parent_id, sort}]`; cập nhật lại `ancestors`, `path` trong transaction |
| Thuộc tính | GET | `/attribute-sets/{id}/fields` | `attributes.view` | schema field động cho form SP |
| Tồn kho | GET | `/inventories?filter[store_id]&filter[sku]` | `inventories.view` |  |
| Tồn kho | POST | `/inventories/adjust` | `inventories.update` | `{sku, store_id, delta, reason}` |
| Tồn kho | POST | `/inventories/sync` | `inventories.update` | kéo từ POS/ERP (job) |
| Giá vàng | GET | `/gold-prices/current?region=HCM` | `gold_prices.view` | bản mới nhất mỗi loại |
| Giá vàng | GET | `/gold-prices/history?region&type&from&to` | `gold_prices.view` |  |
| Giá vàng | POST | `/gold-prices/batch` | `gold_prices.update` | `{region_code, ts, items:[{gold_type_code, buy, sell}]}`; trả cảnh báo lệch > 3% |
| Giá vàng | POST | `/gold-prices/reprice-products` | `gold_prices.update` | job tính lại SP `by_gold_rate` |
| Đơn hàng | GET | `/orders` · `/orders/counts` | `orders.view` | counts = số đơn theo từng tab trạng thái |
| Đơn hàng | POST | `/orders/{id}/transition` | `orders.update_status` | `{to, note, cancel_reason?}`; kiểm tra bảng 11.4, giải phóng/trừ kho, cộng điểm khi completed |
| Đơn hàng | PATCH | `/orders/{id}` | `orders.update` | chỉ sửa admin\_note, assigned\_\*, địa chỉ khi còn pending/confirmed |
| Đơn hàng | GET | `/orders/{id}/print` | `orders.view` | PDF phiếu giao hàng |
| Đơn hàng | POST | `/orders/{id}/e-invoice` | `orders.invoice` | phát hành hoá đơn điện tử |
| Đơn hàng | POST | `/orders/{id}/ecard/resend` | `orders.update` | gửi lại SMS thiệp |
| Đơn hàng | GET | `/orders/{id}/payments` | `orders.view` | `payment_transactions` |
| Đơn hàng | POST | `/orders/{id}/payments/{txn}/refund` | `payments.refund` | Idempotency-Key bắt buộc |
| Thu đổi | GET/POST | `/return-requests` · `/return-requests/{id}/transition` | `returns.*` | approve / reject / receive / refund / close |
| Khách hàng | GET | `/customers/{id}/orders` · `/loyalty` · `/reviews` · `/consents` | `customers.view` |  |
| Khách hàng | POST | `/customers/{id}/loyalty-adjust` | `customers.loyalty` | `{points, reason}` + Idempotency-Key |
| Khách hàng | POST | `/customers/{id}/block` · `/unblock` | `customers.update` | thu hồi token đang đăng nhập |
| Khuyến mãi | POST | `/promotions/{id}/activate` · `/pause` · `/duplicate` | `promotions.publish` |  |
| Khuyến mãi | POST | `/promotions/preview-scope` | `promotions.view` | trả số SP + 20 SP mẫu khớp phạm vi |
| Coupon | POST | `/coupons/generate` | `coupons.create` | `{promotion_id, prefix, quantity, ...}` → job |
| Coupon | GET | `/coupons/{id}/usages` | `coupons.view` |  |
| Phiếu quà tặng | GET | `/gift-cards` · `/gift-cards/{id}` | `gift_cards.view` | mã trả về đã che |
| Phiếu quà tặng | POST | `/gift-cards/{id}/void` · `/extend` · `/resend` | `gift_cards.update` |  |
| Thanh toán | POST | `/payment-methods/{id}/test` | `payment_methods.update` | kiểm tra kết nối cổng; secret không bao giờ trả về |
| Cửa hàng | GET | `/locations?level=province` · `/locations?parent_code=` | đã đăng nhập | dùng chung cho mọi form địa chỉ |
| Cửa hàng | POST | `/locations/import` | `locations.update` |  |
| Nội dung | POST | `/banners/reorder` · `/home-sections/reorder` | `.update` |  |
| Nội dung | POST | `/posts/{id}/publish` · `/schedule` · `/unpublish` | `posts.publish` |  |
| Nội dung | GET | `/{pages\|posts\|landing-pages}/{id}/preview-token` | `.view` | token xem trước 30 phút trên site |
| Đánh giá | POST | `/reviews/{id}/approve` · `/reject` · `/hide` · `/reply` | `reviews.moderate` | tính lại `products.rating` |
| Lead | POST | `/leads/{id}/assign` · `/leads/{id}/notes` | `leads.update` |  |
| Media | POST | `/media/upload` | `media.create` | multipart, trả `{id, url, width, height}`; hoặc `/media/presign` để FE tải thẳng S3 |
| Thông báo | POST | `/notification-templates/{id}/test` | `notifications.update` | gửi thử tới SĐT/email của admin |
| Hệ thống | GET | `/settings/{group}` · PUT `/settings/{group}` | `settings.*` |  |
| Hệ thống | GET | `/activity-logs` | `logs.view` | lọc admin, module, subject\_id, ngày |
| Hệ thống | POST | `/cache/clear` | `settings.update` | xoá cache menu, trang chủ, bộ lọc |
| Job | GET | `/jobs/{id}` | người tạo job | tiến độ, lỗi, link file |

### 12.4 Ví dụ request/response

```http
POST /api/admin/v1/orders/66f1.../transition
Content-Type: application/json

{ "to": "shipping", "note": "Giao PNJFast", "tracking_no": "PF123", "updated_at": "2026-11-12T08:10:00Z" }
```

```json
{ "data": { "id": "66f1...", "order_no": "PNJ261112000123", "status": "shipping",
  "allowed_transitions": ["delivered", "returned"],
  "status_history": [ { "from": "processing", "to": "shipping", "at": "2026-11-12T08:15:02Z", "by_admin": "Nguyễn A" } ] } }
```

Laravel: `routes/api_admin.php`, controller theo module trong `App\Http\Controllers\Admin`, `FormRequest` cho validate, `JsonResource` cho output, `Policy` map quyền, service class cho nghiệp vụ (OrderStateMachine, PromotionEngine, PricingService, InventoryService).

## 13. API Client (storefront)

REST JSON tại `/api/v1`, dùng chung cho web (Next.js/Nuxt render SSR để SEO) và app mobile. Khách đăng nhập bằng **SĐT + OTP** → nhận Sanctum token; khách vãng lai vẫn có giỏ nhờ header `X-Cart-Token`. Các endpoint đọc công khai được cache (Redis + CDN) và xoá cache khi admin sửa dữ liệu liên quan.

### 13.1 Quy ước

| Hạng mục | Quy ước |
| --- | --- |
| Header | `Authorization: Bearer <token>` (nếu đăng nhập) · `X-Cart-Token` (khách vãng lai) · `X-Region` (mã vùng cho giá vàng/khuyến mãi, mặc định HCM) · `Accept-Language: vi` |
| Định dạng | Giống admin (`data` / `meta`, lỗi có `code`), nhưng chỉ trả field public — không lộ `pricing`, `created_by`, tồn kho chi tiết |
| Tiền | Số nguyên VND + chuỗi hiển thị sẵn (`"price_text": "3.516.000 ₫"`) |
| Cache | `GET` công khai: `Cache-Control: public, max-age=60, stale-while-revalidate=300`; giá vàng 30s; giỏ, tài khoản: `no-store` |
| Rate limit | OTP: 3 lần/10 phút/SĐT, 10 lần/giờ/IP · đặt hàng: 5/phút · lead: 5/giờ/IP · còn lại 120/phút/IP |
| Chống spam | Form lead, đánh giá, OTP có CAPTCHA vô hình (Turnstile/reCAPTCHA v3) |

### 13.2 Khung trang & trang chủ

| Method | Path | Trả về |
| --- | --- | --- |
| GET | `/bootstrap` | settings public (hotline, footer, mạng xã hội, USP), menu header + mega (Nữ/Nam/Trẻ em) + footer, số lượng giỏ, user tóm tắt |
| GET | `/home` | mảng `sections` theo `home_sections` đã dựng sẵn dữ liệu (banner, icon danh mục, thương hiệu, tab SP mới/bán chạy, BST, dòng hàng, tin tức) |
| GET | `/home/sections/{id}/products?tab=best_selling&page=2` | nút “Xem thêm” trong từng section |
| GET | `/banners?position=home_hero` | banner theo vị trí và vùng |
| GET | `/resolve?path=/trang-suc-cuoi/nhan/` | xác định URL là category / brand / collection / landing / page / post / redirect — cho router SSR |

### 13.3 Catalog

| Method | Path | Ghi chú |
| --- | --- | --- |
| GET | `/categories/{slug}` | thông tin, breadcrumb, banner, nội dung SEO, `sort_options` |
| GET | `/products` | danh sách + **facets**; tham số ở dưới |
| GET | `/products/{slug}` | chi tiết: media, variants (size, giá, còn hàng), specs\_display, badges, ưu đãi đang áp, trả góp (số tiền/tháng), size guide, FAQ, chính sách hậu mãi, rating |
| GET | `/products/{slug}/related` | sản phẩm tương tự |
| GET | `/products/{slug}/availability?province_code=&ward_code=&size=` | cửa hàng còn hàng (tên, địa chỉ, giờ mở/đóng) — khối “Xem cửa hàng còn hàng” |
| GET | `/products/{slug}/reviews?has_media=1&rating=5&sort=newest&page=` | kèm `summary` (avg, count, dist) |
| POST | `/products/{slug}/reviews` | cần đăng nhập; rating, content, media\_ids; vào trạng thái `pending` |
| GET | `/search/suggest?q=nhẫn` | tối đa 8 SP (ảnh, tên, giá, sao) + từ khoá gợi ý; ghi `search_logs` |
| GET | `/brands/{slug}` · `/collections/{slug}` · `/product-lines/{slug}` · `/landing-pages/{slug}` | trang landing; sản phẩm lấy qua `/products?brand=...` |
| GET | `/size-guides/{id}` |  |
| GET | `/gift-cards/products` | các mệnh giá e-gift |
| GET | `/installment/quote?amount=3516000` | gói trả góp theo ngân hàng + số tiền/tháng |

**Tham số `/products`:** `category=slug` · `brand`, `collection`, `product_line` · `q` (tìm trong danh mục) · `audience=female,male,kids,unisex` · `rating=4` · `flags=promotion,express_3h,new` · `attr[gold_karat]=10k,14k` · `attr[material]=gold` · `attr[ring_size]=12` · `price_min`, `price_max` · `sort=newest|best_selling|price_asc|price_desc` · `page`, `per_page` (mặc định 20). Các giá trị trong cùng một `attr` là HOẶC, giữa các `attr` khác nhau là VÀ.

```json
{
  "data": [ { "id": "...", "slug": "vong-tay-vang-10k-0000y001642", "name": "Vòng tay Vàng 41,6% (10K) ...",
    "image": "https://cdn.../1.jpg", "price": 3516000, "price_text": "3.516.000 ₫", "compare_at_price": null,
    "discount_pct": null, "card_note": null, "flags": { "is_new": true, "installment_0": true },
    "badge": { "text": "Quà tặng trang sức 500K", "style": "gift" }, "rating": { "avg": 0, "count": 0 } } ],
  "meta": { "page": 1, "per_page": 20, "total": 5506 },
  "facets": [
    { "code": "gold_karat", "name": "Tuổi vàng", "display": "chip",
      "options": [ { "value": "10k", "label": "Vàng 10K", "count": 1820, "selected": true } ] }
  ],
  "applied_filters": [ { "code": "gold_karat", "value": "10k", "label": "Vàng 10K" } ]
}
```

### 13.4 Giỏ hàng & checkout

| Method | Path | Ghi chú |
| --- | --- | --- |
| GET | `/cart` | items (kèm giá hiện tại, cảnh báo đổi giá/hết hàng), tổng theo dòng đang chọn; tạo `X-Cart-Token` nếu chưa có |
| POST | `/cart/items` | `{product_id, variant_id, qty}`; thiếu size khi SP bắt buộc → 422 `SIZE_REQUIRED` |
| PATCH | `/cart/items/{item_id}` | `{qty?, variant_id?, selected?}` — đổi size ngay trong giỏ |
| DELETE | `/cart/items/{item_id}` |  |
| POST | `/cart/select` | `{item_ids: [...], selected: true}` — checkbox “Tất cả” |
| POST | `/cart/merge` | sau khi đăng nhập: gộp giỏ khách vãng lai vào giỏ tài khoản |
| GET | `/coupons/available` | “Chọn ưu đãi có sẵn” cho giỏ hiện tại (kèm lý do chưa đủ điều kiện) |
| POST | `/checkout/quote` | body giống đặt hàng (chưa lưu) → tạm tính, giảm giá, phí ship, tổng, quà tặng, phương thức TT hợp lệ (ẩn COD khi vàng ≥ 5 triệu), cảnh báo |
| GET | `/checkout/ecard-templates` | chủ đề + mẫu thiệp đang mùa |
| GET | `/checkout/pickup-stores?province_code=&ward_code=` | cửa hàng cho “Nhận tại cửa hàng” (đủ hàng các dòng đã chọn) |
| POST | `/orders` | đặt hàng — header `Idempotency-Key` bắt buộc; trả `order_no` + `payment.redirect_url` / `qr_data` nếu thanh toán online |
| GET | `/orders/lookup?order_no=&phone=` | tra cứu đơn không cần đăng nhập |
| POST | `/payments/{order_no}/retry` | tạo lại link thanh toán khi lần trước lỗi |
| GET | `/payments/return/{gateway}` | URL khách quay về từ cổng → chuyển tới trang kết quả |
| POST | `/webhooks/payments/{gateway}` | IPN VNPAY / MoMo / ZaloPay / OnePay / Payoo: kiểm chữ ký, idempotent theo `gateway_txn_id`, không cần auth |

Body `POST /orders`:

```json
{
  "item_ids": ["cart-item-id"],
  "buyer": { "salutation": "ms", "full_name": "Nguyễn Thị B", "phone": "09xxxxxxxx", "email": null, "birthday": "1995-05-20" },
  "fulfillment": { "method": "delivery", "address": { "province_code": "79", "ward_code": "26734", "street": "12 Lê Lợi" } },
  "ecard": { "enabled": true, "recipient_phone": "09xxxxxxxx", "send_mode": "scheduled", "scheduled_at": "2026-11-20T01:00:00Z", "template_id": "...", "message": "Chúc mừng ngày Nhà giáo" },
  "company_invoice": { "requested": false },
  "consents": { "marketing": true, "personal_data": true },
  "payment_method": "vnpay", "installment": null,
  "coupon_codes": ["NHAGIAO100"], "note": "Giao giờ hành chính"
}
```

### 13.5 Xác thực & tài khoản myPNJ

| Method | Path | Ghi chú |
| --- | --- | --- |
| POST | `/auth/otp/request` | `{phone, channel}` với channel = `zalo` hoặc `sms`; luôn trả 200 (không lộ SĐT có tài khoản hay không) + `resend_after` |
| POST | `/auth/otp/verify` | `{phone, code}` → token; tự tạo khách nếu chưa có; ghi `consents` |
| POST | `/auth/logout` | thu hồi token hiện tại |
| GET / PATCH | `/me` | hồ sơ: danh xưng, tên, email, ngày sinh, đồng ý marketing |
| GET | `/me/membership` | hạng, điểm, tiến độ lên hạng, quyền lợi |
| GET | `/me/loyalty-transactions` | lịch sử điểm |
| GET / POST / PATCH / DELETE | `/me/addresses` · `/me/addresses/{id}` | tối đa 10, đặt mặc định |
| GET | `/me/orders?status=` · `/me/orders/{order_no}` | lịch sử giao dịch |
| POST | `/me/orders/{order_no}/cancel` | chỉ khi `pending` / `confirmed` |
| POST | `/me/orders/{order_no}/return-requests` | yêu cầu thu đổi 48h |
| GET | `/me/e-invoices` · `/me/e-invoices/{id}/download` | hoá đơn điện tử |
| GET | `/me/coupons` | ưu đãi riêng |
| GET | `/me/gift-cards` · POST `/gift-cards/check` | xem số dư phiếu quà tặng |
| GET / POST / DELETE | `/me/wishlist` · `/me/wishlist/{product_id}` |  |
| GET | `/me/reviews` |  |
| DELETE | `/me` | yêu cầu xoá tài khoản / dữ liệu cá nhân |

### 13.6 Nội dung, cửa hàng, tiện ích

| Method | Path | Ghi chú |
| --- | --- | --- |
| GET | `/gold-prices?region=HCM` | bảng giá mới nhất + `updated_at` + danh sách vùng |
| GET | `/gold-prices/history?region=&type=&range=30d` | biểu đồ |
| GET | `/stores?province_code=&ward_code=&lat=&lng=` | có toạ độ → sắp theo khoảng cách (`$geoNear`) |
| GET | `/locations/provinces` · `/locations/provinces/{code}/wards` | địa chỉ 2 cấp |
| GET | `/locations/convert?old_province=&old_district=&old_ward=` | “Tra cứu nhanh địa chỉ sau sáp nhập” |
| GET | `/promotions?region=` | trang Khuyến mãi: SP giảm giá + chương trình theo vùng |
| GET | `/posts?category=&page=` · `/posts/{slug}` · `/post-categories` | blog |
| GET | `/pages/{slug}` · `/faqs?group=` · `/documents?group=agm` | trang tĩnh, chính sách, IR |
| POST | `/leads` | `{type, full_name, phone, product_id?, store_id?, message?}`; type = `callback`, `corporate_gift`, `store_order`, `wholesale` |
| POST | `/uploads` | khách tải ảnh/video đánh giá (giới hạn 5 file, 20MB) |
| GET | `/ecards/{token}` | trang xem thiệp điện tử người nhận mở từ SMS |

### 13.7 Lỗi nghiệp vụ FE cần xử lý

| `code` | HTTP | Khi nào | FE hiển thị |
| --- | --- | --- | --- |
| `SIZE_REQUIRED` | 422 | thêm giỏ thiếu size | viền đỏ khối “Vui lòng chọn size \*” |
| `OUT_OF_STOCK` | 409 | hết hàng khi thêm/đặt | toast + đánh dấu dòng trong giỏ |
| `PRICE_CHANGED` | 409 | giá đổi giữa quote và đặt hàng (giá vàng cập nhật) | dialog xác nhận giá mới |
| `COUPON_INVALID` / `COUPON_NOT_ELIGIBLE` | 422 | mã sai, hết hạn, chưa đủ điều kiện | lỗi dưới ô mã + lý do |
| `CASH_LIMIT_EXCEEDED` | 422 | COD cho giao dịch vàng ≥ 5 triệu/ngày | thông báo nghị định, chọn phương thức khác |
| `OTP_INVALID` / `OTP_EXPIRED` / `OTP_TOO_MANY` | 422 / 429 |  | lỗi dưới ô OTP, đếm ngược gửi lại |
| `PICKUP_STORE_UNAVAILABLE` | 409 | cửa hàng hết hàng/đóng đặt | yêu cầu chọn cửa hàng khác |

Laravel: `routes/api.php` với prefix `v1`, controller trong `App\Http\Controllers\Api\V1`, dùng chung service class với admin (PricingService, PromotionEngine, InventoryService, OrderService) để quote và đặt hàng cho ra cùng một con số; tài liệu API sinh tự động bằng Scribe hoặc OpenAPI (`dedoc/scramble`).
