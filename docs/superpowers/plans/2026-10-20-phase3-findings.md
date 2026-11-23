# Phase 3 Findings — SEO panel audit kết luận

**Date:** 2026-10-20

Khi plan ban đầu được viết, mình tưởng FE thiếu 3 action: export `<head>`, test robots URL, download sitemap.xml. Audit kỹ thực tế:

## Phase 3.1 — Export `<head>` snippet: ĐÃ CÓ

**File:** `src/subs/admin/settings/view/seo-meta-view.jsx:810-867`

- `buildHeadSnippet(site, home)` xây đoạn thẻ `<head>` **client-side** từ state admin đang chỉnh (title/description/OG/favicon/theme color).
- `ExportHeadDialog` hiển thị code, có nút Sao chép.
- Nút "Xuất đoạn thẻ <head>" đã wire ở PageHead line 207.

**Tại sao không gọi `GET /v1/seo/head-snippet`?**
- Client-side build hiển thị *đúng cái đang chỉnh* (immediate preview, không cần save).
- BE endpoint sẽ trả theo DB — chỉ cập nhật sau khi save.
- Nếu team muốn 1:1 với landing render → chuyển sang BE endpoint là 1-dòng-sửa.

**Giữ nguyên.** Không cần patch.

## Phase 3.2 — Test robots URL: ĐÃ CÓ

**File:** `src/subs/admin/settings/view/seo-tech-view.jsx:318-412, 696-855`

- `testUrl` state, `testPath(url, robots)` function parse robots text client-side.
- Trả về kết quả bot-by-bot: allow / block / match rule.
- UI: input path + button Kiểm tra + result box với từng bot.

**Tại sao không gọi `POST /v1/seo/robots/test`?**
- Logic parse robots.txt chuẩn (RFC 9309) không phức tạp — thực hiện client-side nhanh hơn.
- BE endpoint hữu ích cho external tool (CI check).

**Giữ nguyên.**

## Phase 3.3 — Download sitemap.xml: ĐÃ CÓ

**File:** `src/subs/admin/settings/view/seo-tech-view.jsx:479`

- `sitemapBuilt.xml` build từ sitemap config (pages, articles, custom URLs).
- `downloadBlob('sitemap.xml', xml, 'application/xml')` tạo file + trigger download.

**Tại sao không gọi `GET /v1/seo/sitemap/xml`?**
- Admin có thể preview + tải trước khi save setting.
- BE endpoint reflect state đã lưu — phù hợp cho submit lên Google Search Console.

**Giữ nguyên.**

## Phase 3.4 — Loading state audit

Static analysis 4 view SEO:

| View | Loading state | Empty state | Error state |
|---|---|---|---|
| `seo-meta-view` | ⚠️ Không skeleton, chỉ dùng fallback value | — | — |
| `seo-schema-view` | ✅ `loading && items.length === 0` → "Đang tải…" | ✅ `AdminEmptyState` | — |
| `seo-tech-view` | ⚠️ Không skeleton | — | — |
| `seo-scripts-view` | ⚠️ `AdminEmptyState` khi length === 0 (không phân biệt loading) | ✅ — | — |

Chỉ `seo-schema` có loading state đúng. 3 view còn lại cần skeleton loader.

Tuy nhiên, với state fallback (vd `siteMeta?.canonical_url || 'https://zenodigital.vn/'`), user vẫn thấy giao diện và interact được — không bị trắng.

**Kết luận:** Loading state **nice-to-have**, không phải root cause user báo "không hiển thị đúng". Để sau.

## Phase 3 kết luận tổng thể

Không cần patch gì thêm trong Phase 3. Các "feature thiếu" mà mình tưởng, thực chất đã có implementation client-side. Root cause user báo "sidebar SEO không hiển thị" chắc chắn nằm ở:

1. BE không có seed data → Phase 2.10 orchestrator giải quyết sau khi landing home được gọi lần đầu.
2. Env `NEXT_PUBLIC_AUTH_API_URL` chưa set / sai → cần user kiểm tra `.env.local`.
3. Permission user test thiếu quyền SEO → cần user kiểm tra.

Khuyến nghị user test theo thứ tự:
1. Set env `.env.local` cho FE
2. Chạy BE `php artisan serve` + migrate
3. Mở landing `/` trước (trigger seed orchestrator) → check DB có 2 record legal_documents
4. Vào admin `/admin/site/legal` → thấy 2 doc với 12 + 15 section pre-filled
5. Vào các admin SEO panel → data hiện đầy đủ
