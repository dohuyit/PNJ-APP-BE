# Phase 2.10 — Seed Orchestrator

> Auto-seed default data khi landing home API được gọi. Idempotent, cache-wrapped.

**Goal:** Khi FE call landing home → BE check mọi collection "foundation data" (Legal, Setting, Schema, SiteBlock…) → tự tạo defaults nếu thiếu.

## Architecture

```
Landing /page/home  →  HomePageController@getHomePageForLanding
                       ↓ early call (fire-and-forget nếu cache hit)
                       SeedOrchestratorService::ensureAllDefaults()
                       ↓ Cache::remember 1h
                       ├── LegalDocumentDefaults::ensure($repo)
                       ├── (future) SettingDefaults::ensure($repo)
                       ├── (future) SchemaDefaults::ensure($repo)
                       └── (future) SiteBlockDefaults::ensure($repo)
```

- Cache key: `seed_orchestrator:v1:done` TTL 3600s. Sau first call, mọi call sau skip DB check.
- Idempotent: dùng `getByConditions(['key' => $k])` → null thì `create($defaults)`; không ghi đè nếu đã có.
- Fail-soft: nếu 1 seeder throw, log + swallow (không break landing API).

## Scope đợt này

Chỉ Legal (privacy + terms). Các seeder khác stub ra sau.

**Default content** (lấy từ `zeno-admin.html:36480-36481`):

### privacy — 12 sections
Giới thiệu & cam kết · Phạm vi áp dụng · Thông tin chúng tôi thu thập · Mục đích sử dụng dữ liệu · Chia sẻ & tiết lộ thông tin · Cookies & công nghệ theo dõi · Bảo mật & lưu trữ dữ liệu · Quyền của chủ thể dữ liệu · Trẻ em & người chưa thành niên · Chuyển dữ liệu xuyên biên giới · Thay đổi chính sách · Liên hệ & khiếu nại

### terms — 15 sections
Định nghĩa & phạm vi · Chấp thuận điều khoản · Dịch vụ Zeno cung cấp · Quyền & nghĩa vụ khách hàng · Quyền & nghĩa vụ của Zeno · Thanh toán & hoàn phí · Cam kết KPI & hiệu quả · Sở hữu trí tuệ · Bảo mật thông tin · Hành vi bị cấm · Trách nhiệm pháp lý · Chấm dứt hợp đồng · Giải quyết tranh chấp · Thay đổi điều khoản · Liên hệ pháp lý

Mỗi section seed `{title, toc: null, body: null}` → admin tự nhập body sau.

## Files

**Create:**
- `src/app/Services/V1/LegalDocument/LegalDocumentDefaults.php` — const PRIVACY + TERMS + ensure() method
- `src/app/Services/V1/SeedOrchestrator/SeedOrchestratorService.php` — orchestrator

**Modify:**
- `src/app/Http/Controllers/Landing/Page/HomePageController.php` — gọi orchestrator trước `getHomePageForLanding()`

**Not modified:**
- `SeedLeadContextCommand`, `SeedSiteBlockCommand`, `SeedServicePackageCommand` — giữ nguyên CLI, không ảnh hưởng.

## Why gọi ở HomePage, không ở middleware?

- Middleware chạy cho mọi request → waste CPU cho endpoint không cần (api admin, upload file…).
- Landing home là entry point duy nhất khi khách truy cập landing lần đầu → đúng chỗ cần ensure.
- Trade-off: nếu user vào thẳng `/chinh-sach-bao-mat` (chưa qua home), seed vẫn chưa chạy. Fix: Legal landing controller cũng gọi orchestrator (hoặc gọi riêng `LegalDocumentDefaults::ensure`). Phase này giữ scope ở home — Phase 2.11 khi patch landing legal view sẽ xử lý.

## Risk & mitigation

- **Race condition**: 2 request đồng thời vào home khi cache miss → cả 2 chạy ensure → `firstOrCreate` emulation có thể insert 2 lần. Mitigation: thêm unique index trên `legal_documents.key` (MongoDB) hoặc wrap trong `Cache::lock('seed_orchestrator:lock', 10)`.
- **Cache storage**: nếu cache driver là `array` (test) → mỗi request = cache miss → ensure chạy mãi. Chấp nhận (test env hiếm khi quan tâm).

## Test manually

1. Xoá record legal_documents trong DB (hoặc dùng DB test rỗng).
2. Clear cache: `php artisan cache:clear`.
3. Call `GET /api/landing/v1/page/home` → response 200.
4. Query `db.legal_documents.find()` → thấy 2 record `privacy` + `terms` với 12 + 15 sections.
5. Call lại home → không insert thêm (count vẫn = 2).
6. Clear cache + delete 1 record → call home → chỉ insert record đã xoá.
