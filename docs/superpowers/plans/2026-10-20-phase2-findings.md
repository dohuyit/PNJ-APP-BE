# Phase 2 Findings — Legal admin UI complete, landing patch còn thiếu

**Date:** 2026-10-20

## Phase 2 — Hoàn thành (chưa commit)

7 file đã tạo:

### FE Admin — Legal UI

| File | Mục đích |
|---|---|
| `src/app/admin/(dashboard)/site/legal/page.jsx` | Route `/admin/site/legal` |
| `src/subs/admin/site-content/view/legal-document-view.jsx` | Root view (list ↔ editor switch) |
| `src/subs/admin/site-content/sections/legal-document-list.jsx` | Bảng 2 doc (privacy, terms) |
| `src/subs/admin/site-content/sections/legal-document-editor.jsx` | Form info + sections + SEO + note (chính) |
| `src/subs/admin/site-content/sections/legal-section-row.jsx` | 1 row section (title + toc + nút chỉnh body) |
| `src/subs/admin/site-content/sections/legal-section-body-editor.jsx` | Dialog markdown textarea với preview tab |
| `src/subs/admin/site-content/sections/legal-revision-drawer.jsx` | Lịch sử phiên bản + confirm restore |

### Wiring đã sẵn

- `src/subs/admin/site-content/view/site-content-view.jsx:146,237-240` — tab "Pháp lý" + card "Chính sách & Điều khoản" trỏ về `/admin/site/legal`.
- `router.push(section.href)` ở `handleOpenLinked` (line 286) → tự động navigate.
- `src/actions/legal-document/legal-document.js` — hooks + actions đã sẵn, dùng không cần sửa.

### Luồng admin end-to-end

1. User vào `/admin/site/content` → tab "Pháp lý" → thấy card "Chính sách & Điều khoản".
2. Click card → `router.push('/admin/site/legal')`.
3. Trang Pháp lý render `LegalDocumentView` → list 2 doc.
4. Click "Khởi tạo" (nếu `exists=false`) hoặc "Chỉnh sửa" → `LegalDocumentEditor`.
5. Soạn info + sections (title/toc) + body (click "Chỉnh nội dung chi tiết" → dialog markdown).
6. Mở SEO accordion (collapsed) → set title/description/keywords.
7. Lưu → BE tạo revision mới → `refreshLegalDocumentDetail` + `refreshLegalDocumentList`.
8. Nút "Lịch sử phiên bản" → Drawer → click "Khôi phục" từng bản cũ.

---

## Phase 2.8 — Landing render chưa dynamic

### Vấn đề

**File:** `src/subs/sections/privacy-policy/privacy-policy-view.jsx:24-28`

```jsx
export function PrivacyPolicyView({ initialData = null } = {}) {
    // `initialData` được fetch SSR trong `src/app/(home)/chinh-sach-bao-mat/page.jsx`;
    // view hiện render nội dung hardcoded nên initialData chỉ giữ sẵn để bind khi
    // bạn muốn chuyển sang nội dung do admin cập nhật.
    void initialData;
    ...
```

- `TOC_ITEMS` (line 9-22) là mảng 12 mục **HARDCODE** trong file view.
- Nội dung từng section hardcode trong JSX render phía dưới.
- Giống hệt pattern của `terms-view.jsx` (chưa đọc nhưng gần như chắc chắn tương tự).

→ **Admin lưu được, nhưng landing không đổi** cho đến khi patch 2 view này.

### Options để patch landing (bạn chọn)

**A — Patch tối thiểu** (giữ hero hardcode, chỉ dynamic phần sections)
- Hero (title, eyebrow, lead, effective/version) + TOC + body từng section → đọc từ `initialData.legal_document`.
- Hero text thực tế đã có trong `info.title/eyebrow/intro/effective/version` → bind trực tiếp.
- Markdown body render bằng `react-markdown` hoặc tạm thời `<pre>` plain text.
- **Effort:** ~2-4 giờ cho mỗi view.

**B — Rewrite view như CMS thuần** (bỏ hardcode hoàn toàn)
- View chỉ còn component layout tái sử dụng (Hero, TOC, Section).
- Mọi text đọc từ API.
- Fallback khi `initialData=null`: hiển thị message "Văn bản đang được cập nhật".
- **Effort:** ~4-6 giờ cho mỗi view + chọn + cài markdown renderer.

**C — Giữ nguyên landing, chỉ sync header info** (quick fix)
- Hero (title, effective, version) dynamic từ `info`.
- TOC + body sections giữ hardcode (dev team maintain).
- Admin editor dùng cho tracking + nội dung preview, không driving landing.
- **Effort:** ~30 phút mỗi view.
- **Rủi ro:** admin + landing drift.

### Khuyến nghị

**Hướng A** — balance effort và linh hoạt. Hero vẫn giữ layout đẹp của designer, nhưng text + sections hoàn toàn driven by admin.

### Scope tiếp theo (nếu đồng ý Hướng A)

- [ ] Phase 2.9: patch `privacy-policy-view.jsx` + `terms-view.jsx` đọc `initialData`.
- [ ] Phase 2.10: cài `react-markdown` + plugin GFM, render body sections.
- [ ] Phase 2.11: landing fallback khi API fail (hiển thị thông báo bảo trì).
- [ ] Phase 2.12: smoke test full flow admin → landing.

---

## Chưa làm (cần user quyết)

1. **Chạy BE check**: migrate + seed legal_documents collection có 2 record với key `privacy`, `terms`? Mình chưa check.
2. **Permission test**: user admin test có `SITECONTENT_EDIT`?
3. **Landing patch**: hướng A/B/C?
4. **Commit**: tất cả file Phase 2 chưa commit — bạn review trước.
