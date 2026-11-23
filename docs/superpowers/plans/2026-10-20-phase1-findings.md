# Phase 1 Findings — Sidebar SEO debug (static analysis)

**Date:** 2026-10-20
**Scope:** Chẩn đoán tại sao 4 panel SEO admin "không hiển thị đúng gì cả", thuần đọc code (không chạy dev server + DevTools).

---

## 1. BE route prefix — ✅ KHỚP FE

**File:** `src/bootstrap/app.php:16-22`

```php
Route::middleware('api')->prefix('api')->group(base_path('routes/api.php'));
Route::middleware('api')->prefix('api')->group(base_path('routes/api_landing.php'));
```

→ Routes trong `routes/api.php` khai báo `v1/*` → URL thực = `/api/v1/*`.
→ FE call `/api/v1/*` (xem `src/actions/admin-setting/setting.js:16`, `src/actions/seo/schema.js:22-28`) — **đúng**.

**Loại trừ:** giả thuyết "prefix sai" (sai hoàn toàn).

---

## 2. FE env — ⚠️ CẦN USER CONFIRM

**File:** `src/global-config.js:13`

```js
apiUrl: process.env.NEXT_PUBLIC_AUTH_API_URL,
```

**File:** `src/lib/axios.js:7`

```js
const axiosInstance = axios.create({ baseURL: CONFIG.apiUrl });
```

- Repo FE **không có `.env*` file** (PowerShell confirm `Get-ChildItem` trả empty).
- Env này thường gitignored → user có `.env.local` ở máy local nhưng không commit.
- Nếu env **chưa set** → `baseURL = undefined` → axios dùng URL tương đối → request tới `http://localhost:3000/api/v1/*` (Next.js dev server, không có handler cho prefix này) → 404 silent.

**Action cho user:**
```bash
cd H:/WorkSpace/Zeno-Project/zeno-digital-official-fe
cat .env.local  # verify tồn tại
grep NEXT_PUBLIC_AUTH_API_URL .env.local  # verify biến có value
```

Nếu thiếu, tạo `.env.local`:
```
NEXT_PUBLIC_AUTH_API_URL=http://localhost:8000
LANDING_INTERNAL_API_URL=http://localhost:8000
```

---

## 3. Shape response — ✅ KHỚP (đã audit static)

### 3.1 Setting (`/v1/setting/detail`)
FE destructure (`admin-setting/setting.js:54-66`):
- `data.data.site_meta`, `data.data.seo_defaults`, `data.data.verification`
- `data.data.schema_org`, `data.data.sitemap`, `data.data.seo_files`
- `data.data.form_options`, `data.data.webhook`, `data.data.platform_categories`
- `data.data.version`, `data.data.updated_at`

Khớp pattern Laravel `{code, data: {...}}` + axios wrap → `res.data.data.*`.

### 3.2 Schema (`/v1/schema/list`)
FE destructure (`seo/schema.js:54-64`):
- `data.data.items`, `data.data.meta.{page,perPage,total,totalPage}`, `data.data.summary`

Khớp pattern pagination tiêu chuẩn.

### 3.3 Legal document (`/v1/legal-document/list`)
FE destructure (`legal-document/legal-document.js:36-42`):
- `data.data.items`, `data.data.meta.total`

Khớp.

**Loại trừ:** giả thuyết "shape mismatch" (ít khả năng — cả 3 module đều follow cùng 1 convention `data.data.*`).

---

## 4. Panel schema — ⚠️ COMPLETE HƠN DỰ KIẾN

Explore agent trước báo panel `seo-schema` chỉ có list — **SAI**. Thực tế:

**View (`seo-schema-view.jsx` — 1287 dòng):**
- PageHead với 2 nút action (OpenLive + OpenOrg)
- StatStrip 4 ô (active/total/rich/warn)
- Toolbar search + 3 filter dropdown
- Table 8 cột với loading/empty state phân biệt (line 554-571)
- Pagination
- `SchemaEditorDrawer` cho edit/view (import `../sections/schema-editor-drawer`)
- `OrgInfoDialog` cho business info (17 field)
- `LiveJsonLdDialog` cho preview

**Actions (`seo/schema.js`):**
- `useGetSchemaList`, `useGetSchemaDetail` ✓
- `actionValidateSchema`, `actionCreateSchema`, `actionUpdateSchema` ✓
- `actionChangeSchemaStatus`, `actionDeleteSchema` ✓
- `refreshSchemaList`, `refreshSchemaDetail` ✓

→ **CRUD endpoint FE đã wire đủ**. Nếu table rỗng, lý do nhiều khả năng là **BE chưa seed schema data**, không phải FE thiếu feature.

---

## 5. Permission filter — ⚠️ CẦN USER CONFIRM

Sidebar admin filter theo `menuPermissions.seo` (`tokens.js`). Nếu user test không có quyền này → nhóm "SEO" bị ẩn hoàn toàn.

**Action cho user:**
- Mở DevTools console: `JSON.parse(localStorage.getItem('user'))?.permissions` (hoặc tương đương theo auth setup).
- Verify có permissions: `SITECONTENT_VIEW`, `SITECONTENT_EDIT`, và grant cho SEO sub-menu.

---

## 6. Loading state — ✅ CÓ nhưng pattern chưa đồng nhất

- `seo-schema-view.jsx:554-571`: phân biệt `loading && items.length === 0` vs `!loading && items.length === 0` → ✓
- `useGetSettingDetail` trả về `loading` field → view CAN use.
- Chưa audit `seo-meta-view` / `seo-tech-view` / `seo-scripts-view` chi tiết — Phase 3 Task 3.4 sẽ polish.

---

## Kết luận root cause (theo thứ tự khả năng cao → thấp)

1. **🔥 BE chưa seed data** cho schema, settings mặc định → mọi list trả rỗng → UI đúng là empty state (không phải bug).
2. **🔥 FE `.env.local` chưa có `NEXT_PUBLIC_AUTH_API_URL`** → request không reach BE → 404 silent → UI empty.
3. **Permission user test thiếu** `SITECONTENT_VIEW` hoặc menu seo → sidebar không hiện / hiện thiếu mục.
4. ❌ Loại trừ: prefix URL sai, shape mismatch, schema panel thiếu CRUD.

## Actions tiếp theo

- [ ] User verify `.env.local` + permission (câu hỏi 2, 3 trong Open Questions của roadmap).
- [ ] User chạy BE seed command để tạo settings/schema demo data (xem `SeedSiteBlockCommand`, `SeedServicePackageCommand`, `SeedLeadContextCommand` — có cần thêm `SeedSettingCommand` hoặc `SeedSchemaCommand`?)
- [ ] Tiếp tục Phase 2 (Legal UI) — độc lập, không bị block bởi điều tra này.

## Scope impact với Phase 3

- Task 3.5 (seo-schema live preview) — **xoá**, đã có `LiveJsonLdDialog` client-side.
- Task 3.4 (loading state polish) — **shrink**, chỉ cần verify 3 view còn lại (meta, tech, scripts), schema đã OK.
- Task 3.1 (export head snippet) — **giữ nguyên**, chưa có action.
- Task 3.2 (test robots URL) — **giữ nguyên**, chưa có action.
- Task 3.3 (download sitemap.xml) — **giữ nguyên**, chưa có action.
