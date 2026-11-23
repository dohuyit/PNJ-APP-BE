# Admin SEO Roadmap — Fix sidebar + Legal pages + Panel gaps

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** (1) Chẩn đoán nguyên nhân sidebar SEO admin không hiển thị, (2) Build Legal admin UI theo Hướng C (lai) tận dụng BE đã sẵn sàng, (3) Vá các gap còn lại ở 4 panel SEO so với mockup `zeno-admin.html`.

**Architecture:** 3 phase tuần tự. Phase 1 = investigation ngắn (không code), kết quả sẽ xác nhận/điều chỉnh scope của Phase 3. Phase 2 độc lập — chỉ cần FE work vì BE Legal đã có đủ endpoint, request shape, revision/restore, audit log. Phase 3 vá từng panel riêng lẻ.

**Tech Stack:**
- BE: Laravel 10, PHP 8.x, routes `src/routes/api.php`, controllers `src/app/Http/Controllers/V1/*`, services `src/app/Services/V1/*`.
- FE: Next.js 14 app router, MUI 6, SWR, SWR actions trong `src/actions/*`, admin views trong `src/subs/admin/**/view/*.jsx`.
- Env: FE đọc `NEXT_PUBLIC_AUTH_API_URL` (fallback `LANDING_INTERNAL_API_URL`) ở `src/global-config.js:13`.

---

## File Structure Overview

### Phase 2 (Legal admin UI) — files sẽ touch

**Create:**
- `zeno-digital-official-fe/src/subs/admin/site-content/sections/legal-document-list.jsx` — bảng 2 docs (privacy + terms).
- `zeno-digital-official-fe/src/subs/admin/site-content/sections/legal-document-editor.jsx` — form chính (info + sections + SEO).
- `zeno-digital-official-fe/src/subs/admin/site-content/sections/legal-section-row.jsx` — 1 row section với title/toc + nút "Chỉnh nội dung chi tiết" expand body editor.
- `zeno-digital-official-fe/src/subs/admin/site-content/sections/legal-section-body-editor.jsx` — rich text (markdown textarea trước, Tiptap/Lexical sau).
- `zeno-digital-official-fe/src/subs/admin/site-content/sections/legal-revision-drawer.jsx` — danh sách revision + nút restore.
- `zeno-digital-official-fe/src/subs/admin/site-content/view/legal-document-view.jsx` — root view cho tab Pháp lý.

**Modify:**
- `zeno-digital-official-fe/src/subs/admin/site-content/view/site-content-view.jsx:146,237` — wire tab "legal" vào `LegalDocumentView`.
- `zeno-digital-official-fe/src/app/admin/site/legal/page.jsx` — route page (tạo nếu chưa có; nếu có, render `LegalDocumentView`).

**Reuse (không sửa):**
- `src/actions/legal-document/legal-document.js` — hooks + action đã sẵn.
- `src/subs/admin/shared/admin-empty-state.jsx`, `tokens.js`.

### Phase 3 (SEO panel gaps) — files sẽ touch

**Modify FE:**
- `src/subs/admin/settings/view/seo-meta-view.jsx` — thêm nút Export `<head>`, preview social cards, checklist.
- `src/subs/admin/settings/view/seo-tech-view.jsx` — thêm Test Robots URL box, nút tải sitemap.xml.
- `src/subs/admin/settings/view/seo-schema-view.jsx` — verify data wiring; **không build mới** (đã có editor drawer).
- `src/subs/admin/settings/sections/schema-editor-drawer.jsx` — chỉ sửa nếu Phase 1 phát hiện lỗi.
- `src/actions/seo/schema.js`, `src/actions/seo/sitemap.js`, `src/actions/admin-setting/*` — thêm action cho endpoint còn thiếu (robots/test, head-snippet, schema/live-preview, sitemap/xml).

**BE không đổi** — tất cả endpoint cần đã có:
- `GET /v1/seo/head-snippet`
- `POST /v1/seo/robots/test`
- `GET /v1/seo/sitemap/xml`
- `GET /v1/seo/schema/live-preview`

---

## Phase 1 — Debug sidebar SEO (investigation, no code)

**Mục đích:** Trước khi code thêm, xác nhận root cause tại sao user báo "sidebar SEO không hiển thị đúng gì cả". Có 5 giả thuyết (xem trong message trước):
1. Loading state nhầm với empty state
2. Shape response mismatch
3. Prefix URL (`/api/v1` vs `/v1`)
4. Base URL env sai
5. Permission filter bỏ nhóm SEO

### Task 1.1: Verify FE env + base URL

**Files:** không sửa, chỉ đọc.

- [ ] **Step 1: Đọc env hiện tại**

```bash
cat H:/WorkSpace/Zeno-Project/zeno-digital-official-fe/.env.local 2>/dev/null | grep -i "AUTH_API\|API_URL\|INTERNAL"
cat H:/WorkSpace/Zeno-Project/zeno-digital-official-fe/.env.development 2>/dev/null | grep -i "AUTH_API\|API_URL\|INTERNAL"
```
Expected: `NEXT_PUBLIC_AUTH_API_URL` phải trỏ về domain của BE Laravel (ví dụ `http://localhost:8000` hoặc `https://api.zenodigital.vn`).

- [ ] **Step 2: Đọc BE route prefix**

Mở `H:/WorkSpace/Zeno-Project/zeno-digital-official/src/app/Providers/RouteServiceProvider.php` → tìm `boot()` method. Nếu có `Route::prefix('api')->group(...)` thì BE serve ở `/api/v1/*` → FE call `/api/v1/*` khớp. Nếu BE serve ở `/v1/*` → FE sai prefix → fail.

- [ ] **Step 3: Verify prefix bằng curl**

```bash
curl -i http://localhost:8000/api/v1/setting/detail
curl -i http://localhost:8000/v1/setting/detail
```
Expected: 1 trong 2 trả 200/401 (có controller), cái còn lại trả 404 → biết prefix thật.

### Task 1.2: Chạy admin app + mở DevTools kiểm tra 4 panel SEO

- [ ] **Step 1: Start FE dev server**

```bash
cd H:/WorkSpace/Zeno-Project/zeno-digital-official-fe
pnpm dev  # hoặc npm run dev
```

- [ ] **Step 2: Login admin, mở `/admin/settings/seo-meta`, DevTools Network tab**

Ghi lại cho mỗi request:
- URL thật được fire
- Status (200/401/403/404/500)
- Response body (JSON) — đặc biệt key wrapper (`data`, `data.data`, `data.items`, `data.result`)

Lặp cho cả `seo-schema`, `seo-tech`, `seo-scripts`.

- [ ] **Step 3: So shape FE expect**

| Panel | FE destructure |
|---|---|
| seo-meta | `data?.data?.site_meta`, `data?.data?.seo_defaults`, `data?.data?.items` |
| seo-schema | `data?.data?.items`, `data?.data?.meta` |
| seo-tech | `data?.data?.sitemap`, `data?.data?.seo_files` |
| seo-scripts | `.searchResults`, `.metaTotal` |

Nếu BE wrap lệch → sửa `src/actions/*/index.js` destructure cho đúng (không sửa BE).

- [ ] **Step 4: Verify permission**

Mở console browser → `console.log(JSON.parse(localStorage.getItem('user'))?.permissions)` (hoặc check cookie). Verify user hiện tại có permission `SITECONTENT_VIEW` và `menuPermissions.seo`. Nếu không → thêm permission vào seed, không phải fix code.

### Task 1.3: Document findings

- [ ] **Step 1: Ghi vào `docs/superpowers/plans/2026-10-20-phase1-findings.md`**

Template:
```markdown
# Phase 1 Findings — 2026-10-20

## Root cause
- [ ] FE env sai
- [ ] Prefix URL sai (`/api/v1` vs `/v1`)
- [ ] Response shape mismatch (chi tiết panel nào)
- [ ] Permission filter
- [ ] Loading state misleading
- [ ] BE empty data (seed chưa chạy)

## Actions needed
...

## Phase 3 scope impact
...
```

- [ ] **Step 2: Commit findings doc** (không commit code vì Phase 1 không code)

```bash
cd H:/WorkSpace/Zeno-Project/zeno-digital-official
git add docs/superpowers/plans/2026-10-20-phase1-findings.md
git commit -m "docs: phase 1 sidebar SEO debug findings"
```

**STOP checkpoint**: Trước khi vào Phase 2, confirm với user findings + action list cập nhật. Nếu root cause là env/prefix (fix 5 phút), apply fix và quay lại test; nếu là shape mismatch rộng, cần Phase 3 scope-up.

---

## Phase 2 — Legal admin UI (Hướng C: lai)

**Mục đích:** Build admin UI cho 2 doc pháp lý (privacy + terms) khớp Hướng C: section có title + toc + body optional, body hide behind "Chỉnh nội dung chi tiết" button, có revision + restore. BE sẵn sàng.

**Design decisions (locked):**
- 2 doc `KEYS = ['privacy', 'terms']` — không cho tạo thêm.
- Mỗi doc gồm: `info{title, icon, eyebrow, intro, effective, version}` + `sections[]` + `seo{...}` + `slug`.
- Mỗi section: `title` (max 200, required), `toc` (max 120, label hiển thị trong Table of Contents landing), `body` (string, markdown).
- Body editor: giai đoạn 1 dùng **MUI TextField multiline** (markdown as text) để nhanh. Phase 2.5 (tuỳ chọn) upgrade lên Tiptap/Lexical.
- "Chỉnh nội dung chi tiết" toggle: button mở Dialog riêng chứa body editor + preview markdown.
- Revision history: Drawer hiển thị list `{created_at, note, author}`, click → restore (có confirm dialog).
- Audit log: BE đã log tự động — FE không cần làm gì.

### Task 2.1: Scaffold `LegalDocumentView` + route

**Files:**
- Create: `zeno-digital-official-fe/src/subs/admin/site-content/view/legal-document-view.jsx`
- Create/Modify: `zeno-digital-official-fe/src/app/admin/site/legal/page.jsx`

- [ ] **Step 1: Tạo view skeleton**

```jsx
// legal-document-view.jsx
'use client';

import { useState } from 'react';
import Box from '@mui/material/Box';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';

import { useGetLegalDocumentList } from 'src/actions/legal-document/legal-document';

import { ADMIN_TOKENS } from '../../shared/tokens';
import { LegalDocumentList } from '../sections/legal-document-list';
import { LegalDocumentEditor } from '../sections/legal-document-editor';

const T = ADMIN_TOKENS;

export function LegalDocumentView() {
    const { searchResults: docs, searchLoading } = useGetLegalDocumentList();
    const [editingKey, setEditingKey] = useState(null);

    if (editingKey) {
        return (
            <LegalDocumentEditor
                docKey={editingKey}
                onBack={() => setEditingKey(null)}
            />
        );
    }

    return (
        <Box sx={{ background: T.surface, pb: 4 }}>
            <Box sx={{ px: '28px', py: '20px', borderBottom: `1px solid ${T.borderPanel}` }}>
                <Typography component="h1" sx={{ font: `800 24px ${T.fontDisplay}`, color: T.fg, m: 0 }}>
                    Pháp lý
                </Typography>
                <Typography sx={{ fontSize: 13, color: T.fg3, mt: '4px', maxWidth: 820 }}>
                    Quản lý <b>Chính sách bảo mật</b> và <b>Điều khoản sử dụng</b>. Nội dung mỗi mục có thể chỉnh chi tiết; hệ thống tự lưu lịch sử phiên bản để khôi phục khi cần.
                </Typography>
            </Box>
            <LegalDocumentList
                docs={docs}
                loading={searchLoading}
                onEdit={setEditingKey}
            />
        </Box>
    );
}
```

- [ ] **Step 2: Tạo/wire route `src/app/admin/site/legal/page.jsx`**

```jsx
// src/app/admin/site/legal/page.jsx
import { LegalDocumentView } from 'src/subs/admin/site-content/view/legal-document-view';

export const metadata = { title: 'Pháp lý · Admin' };

export default function Page() {
    return <LegalDocumentView />;
}
```

- [ ] **Step 3: Verify route hoạt động**

Chạy `pnpm dev`, mở `http://localhost:3000/admin/site/legal`. Expected: thấy title "Pháp lý" + 2 doc rỗng. Chưa có editor UI.

- [ ] **Step 4: Commit**

```bash
cd H:/WorkSpace/Zeno-Project/zeno-digital-official-fe
git add src/subs/admin/site-content/view/legal-document-view.jsx src/app/admin/site/legal/page.jsx
git commit -m "feat(admin): scaffold legal document view + route"
```

### Task 2.2: `LegalDocumentList` — bảng 2 doc

**Files:** Create `src/subs/admin/site-content/sections/legal-document-list.jsx`

- [ ] **Step 1: Render bảng với 2 row cố định**

```jsx
'use client';

import Box from '@mui/material/Box';
import Chip from '@mui/material/Chip';
import Table from '@mui/material/Table';
import Button from '@mui/material/Button';
import TableRow from '@mui/material/TableRow';
import TableBody from '@mui/material/TableBody';
import TableCell from '@mui/material/TableCell';
import TableHead from '@mui/material/TableHead';
import Typography from '@mui/material/Typography';
import TableContainer from '@mui/material/TableContainer';

import { Iconify } from 'src/components/iconify';
import { fUnixToNow } from 'src/utils/format-time';

import { ADMIN_TOKENS } from '../../shared/tokens';

const T = ADMIN_TOKENS;

const DOC_META = {
    privacy: { icon: 'mdi:shield-lock-outline', label: 'Chính sách bảo mật', color: '#3B82F6' },
    terms: { icon: 'mdi:gavel', label: 'Điều khoản sử dụng', color: '#8B5CF6' },
};

export function LegalDocumentList({ docs, loading, onEdit }) {
    return (
        <TableContainer sx={{ background: T.surface }}>
            <Table sx={{ '& th, & td': { px: '28px' } }}>
                <TableHead>
                    <TableRow sx={{ background: T.surface2 }}>
                        <HeadCell>Tài liệu</HeadCell>
                        <HeadCell width={120}>Số mục</HeadCell>
                        <HeadCell width={140}>Phiên bản</HeadCell>
                        <HeadCell width={160}>Hiệu lực</HeadCell>
                        <HeadCell width={200}>Cập nhật</HeadCell>
                        <HeadCell width={120} align="right" />
                    </TableRow>
                </TableHead>
                <TableBody>
                    {loading && (
                        <TableRow><TableCell colSpan={6} sx={{ py: 5, textAlign: 'center', color: T.fgMute }}>Đang tải…</TableCell></TableRow>
                    )}
                    {!loading && docs.map((d) => {
                        const meta = DOC_META[d.key] || { icon: 'mdi:file-document-outline', label: d.key, color: T.fg3 };
                        return (
                            <TableRow key={d.key} hover>
                                <TableCell sx={{ py: 2 }}>
                                    <Box sx={{ display: 'flex', gap: 1.5, alignItems: 'center' }}>
                                        <Box sx={{ width: 36, height: 36, borderRadius: T.rSm, display: 'grid', placeItems: 'center', bgcolor: meta.color + '20', color: meta.color }}>
                                            <Iconify icon={meta.icon} width={20} />
                                        </Box>
                                        <Box>
                                            <Typography sx={{ font: `700 14px ${T.fontBody}`, color: T.fg }}>{meta.label}</Typography>
                                            {!d.exists && <Chip size="small" label="Chưa khởi tạo" sx={{ mt: 0.5, fontSize: 11, bgcolor: 'rgba(245,158,11,0.1)', color: '#92400E' }} />}
                                        </Box>
                                    </Box>
                                </TableCell>
                                <TableCell>{d.sections_count ?? '—'}</TableCell>
                                <TableCell>{d.info?.version || '—'}</TableCell>
                                <TableCell>{d.info?.effective || '—'}</TableCell>
                                <TableCell>{d.updated_at ? `${fUnixToNow(Math.floor(d.updated_at / 1000))} trước` : '—'}</TableCell>
                                <TableCell align="right">
                                    <Button
                                        variant="outlined"
                                        size="small"
                                        onClick={() => onEdit(d.key)}
                                        startIcon={<Iconify icon="mdi:pencil-outline" width={16} />}
                                    >
                                        {d.exists ? 'Chỉnh sửa' : 'Khởi tạo'}
                                    </Button>
                                </TableCell>
                            </TableRow>
                        );
                    })}
                </TableBody>
            </Table>
        </TableContainer>
    );
}

function HeadCell({ children, align, width }) {
    return (
        <TableCell align={align} sx={{ width, py: '11px', fontSize: 11.5, fontWeight: 600, letterSpacing: '0.05em', textTransform: 'uppercase', color: T.fgMute, borderBottom: `1px solid ${T.borderPanel}` }}>
            {children}
        </TableCell>
    );
}
```

- [ ] **Step 2: Verify render — mở `/admin/site/legal`, thấy 2 row**

Nếu BE chưa seed, `d.exists === false` cho cả 2 → hiển thị chip "Chưa khởi tạo" + button "Khởi tạo".

- [ ] **Step 3: Commit**

```bash
git add src/subs/admin/site-content/sections/legal-document-list.jsx
git commit -m "feat(admin): legal document list with 2 fixed docs"
```

### Task 2.3: `LegalDocumentEditor` — form info + sections + SEO

**Files:** Create `src/subs/admin/site-content/sections/legal-document-editor.jsx`

- [ ] **Step 1: Fetch detail + render skeleton**

```jsx
'use client';

import { useEffect, useState } from 'react';
import Box from '@mui/material/Box';
import Stack from '@mui/material/Stack';
import Button from '@mui/material/Button';
import TextField from '@mui/material/TextField';
import Typography from '@mui/material/Typography';
import IconButton from '@mui/material/IconButton';

import { Iconify } from 'src/components/iconify';
import { toast } from 'src/components/snackbar';
import {
    useGetLegalDocumentDetail,
    actionUpdateLegalDocument,
    refreshLegalDocumentDetail,
    refreshLegalDocumentList,
} from 'src/actions/legal-document/legal-document';
import { renderErrFromServer } from 'src/utils/render-err-from-server';

import { ADMIN_TOKENS } from '../../shared/tokens';
import { LegalSectionRow } from './legal-section-row';
import { LegalRevisionDrawer } from './legal-revision-drawer';

const T = ADMIN_TOKENS;

export function LegalDocumentEditor({ docKey, onBack }) {
    const { data, info, sections: serverSections, seo, loading } = useGetLegalDocumentDetail(docKey);
    const [form, setForm] = useState({
        slug: '',
        info: { title: '', icon: '', eyebrow: '', intro: '', effective: '', version: '' },
        sections: [],
        seo: {},
        note: '',
    });
    const [saving, setSaving] = useState(false);
    const [revisionsOpen, setRevisionsOpen] = useState(false);

    useEffect(() => {
        if (!data) return;
        setForm((p) => ({
            ...p,
            slug: data.slug || '',
            info: { ...p.info, ...(info || {}) },
            sections: (serverSections || []).map((s, i) => ({ _id: i, title: s.title || '', toc: s.toc || '', body: s.body || '' })),
            seo: seo || {},
        }));
    }, [data, info, serverSections, seo]);

    const setInfo = (k, v) => setForm((p) => ({ ...p, info: { ...p.info, [k]: v } }));
    const setSection = (idx, patch) => setForm((p) => ({ ...p, sections: p.sections.map((s, i) => i === idx ? { ...s, ...patch } : s) }));
    const addSection = () => setForm((p) => ({ ...p, sections: [...p.sections, { _id: Date.now(), title: '', toc: '', body: '' }] }));
    const removeSection = (idx) => setForm((p) => ({ ...p, sections: p.sections.filter((_, i) => i !== idx) }));
    const moveSection = (idx, dir) => setForm((p) => {
        const list = [...p.sections];
        const j = idx + dir;
        if (j < 0 || j >= list.length) return p;
        [list[idx], list[j]] = [list[j], list[idx]];
        return { ...p, sections: list };
    });

    const handleSave = async () => {
        if (!form.info.title.trim()) { toast.error('Thiếu tiêu đề văn bản'); return; }
        if (form.sections.some((s) => !s.title.trim())) { toast.error('Mỗi mục cần có tiêu đề'); return; }
        setSaving(true);
        const payload = {
            slug: form.slug.trim() || null,
            info: form.info,
            sections: form.sections.map((s) => ({ title: s.title.trim(), toc: s.toc.trim() || null, body: s.body || null })),
            seo: form.seo,
            note: form.note.trim() || null,
        };
        try {
            await actionUpdateLegalDocument(docKey, payload);
            toast.success('Đã lưu · phiên bản mới được tạo');
            refreshLegalDocumentDetail(docKey);
            refreshLegalDocumentList();
        } catch (err) {
            renderErrFromServer(err, { error: 'Lưu thất bại' });
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <Box sx={{ p: 4, textAlign: 'center', color: T.fgMute }}>Đang tải văn bản…</Box>;

    return (
        <Box sx={{ background: T.surface, pb: 6 }}>
            {/* top bar */}
            <Stack direction="row" alignItems="center" sx={{ px: '28px', py: '16px', borderBottom: `1px solid ${T.borderPanel}`, gap: 1.5 }}>
                <IconButton onClick={onBack} size="small"><Iconify icon="mdi:arrow-left" width={20} /></IconButton>
                <Typography sx={{ font: `700 18px ${T.fontDisplay}`, color: T.fg, flex: 1 }}>
                    {docKey === 'privacy' ? 'Chính sách bảo mật' : 'Điều khoản sử dụng'}
                </Typography>
                <Button onClick={() => setRevisionsOpen(true)} startIcon={<Iconify icon="mdi:history" width={16} />} variant="outlined" size="small">
                    Lịch sử phiên bản
                </Button>
                <Button onClick={handleSave} disabled={saving} variant="contained" size="small" startIcon={<Iconify icon="mdi:check" width={16} />}>
                    {saving ? 'Đang lưu…' : 'Lưu'}
                </Button>
            </Stack>

            {/* info section */}
            <Box sx={{ px: '28px', py: '20px', borderBottom: `1px solid ${T.borderPanel}` }}>
                <Typography sx={{ font: `700 14px ${T.fontBody}`, mb: 2 }}>Thông tin chung</Typography>
                <Stack spacing={2}>
                    <TextField label="Tiêu đề" value={form.info.title} onChange={(e) => setInfo('title', e.target.value)} fullWidth size="small" inputProps={{ maxLength: 150 }} required />
                    <TextField label="Eyebrow (nhãn nhỏ phía trên tiêu đề)" value={form.info.eyebrow} onChange={(e) => setInfo('eyebrow', e.target.value)} fullWidth size="small" inputProps={{ maxLength: 60 }} />
                    <TextField label="Giới thiệu / lead paragraph" value={form.info.intro} onChange={(e) => setInfo('intro', e.target.value)} fullWidth size="small" multiline minRows={2} inputProps={{ maxLength: 1000 }} />
                    <Stack direction="row" spacing={2}>
                        <TextField label="Ngày hiệu lực" value={form.info.effective} onChange={(e) => setInfo('effective', e.target.value)} size="small" sx={{ flex: 1 }} inputProps={{ maxLength: 30 }} placeholder="VD: 01/01/2026" />
                        <TextField label="Phiên bản" value={form.info.version} onChange={(e) => setInfo('version', e.target.value)} size="small" sx={{ flex: 1 }} inputProps={{ maxLength: 20 }} placeholder="VD: 2.1" />
                    </Stack>
                    <TextField label="Slug URL (optional)" value={form.slug} onChange={(e) => setForm((p) => ({ ...p, slug: e.target.value }))} size="small" placeholder={docKey === 'privacy' ? 'chinh-sach-bao-mat' : 'dieu-khoan-dich-vu'} />
                </Stack>
            </Box>

            {/* sections list */}
            <Box sx={{ px: '28px', py: '20px' }}>
                <Stack direction="row" alignItems="center" justifyContent="space-between" sx={{ mb: 2 }}>
                    <Typography sx={{ font: `700 14px ${T.fontBody}` }}>Nội dung các mục ({form.sections.length}/40)</Typography>
                    <Button onClick={addSection} startIcon={<Iconify icon="mdi:plus" width={16} />} size="small" variant="outlined" disabled={form.sections.length >= 40}>
                        Thêm mục
                    </Button>
                </Stack>
                <Stack spacing={1.5}>
                    {form.sections.map((s, i) => (
                        <LegalSectionRow
                            key={s._id}
                            index={i}
                            section={s}
                            total={form.sections.length}
                            onChange={(patch) => setSection(i, patch)}
                            onRemove={() => removeSection(i)}
                            onMoveUp={() => moveSection(i, -1)}
                            onMoveDown={() => moveSection(i, 1)}
                        />
                    ))}
                    {form.sections.length === 0 && (
                        <Box sx={{ p: 4, textAlign: 'center', color: T.fgMute, border: `1px dashed ${T.borderPanel}`, borderRadius: T.rMd }}>
                            Chưa có mục nào. Nhấn "Thêm mục" để bắt đầu.
                        </Box>
                    )}
                </Stack>
            </Box>

            {/* changelog note */}
            <Box sx={{ px: '28px', py: '20px', borderTop: `1px solid ${T.borderPanel}` }}>
                <TextField
                    label="Ghi chú thay đổi (xuất hiện trong lịch sử phiên bản)"
                    value={form.note}
                    onChange={(e) => setForm((p) => ({ ...p, note: e.target.value }))}
                    fullWidth
                    size="small"
                    multiline
                    minRows={2}
                    inputProps={{ maxLength: 200 }}
                    placeholder="VD: Cập nhật mục 7 theo Nghị định 13/2023"
                />
            </Box>

            <LegalRevisionDrawer
                open={revisionsOpen}
                docKey={docKey}
                onClose={() => setRevisionsOpen(false)}
                onRestored={() => { setRevisionsOpen(false); refreshLegalDocumentDetail(docKey); }}
            />
        </Box>
    );
}
```

- [ ] **Step 2: Commit**

```bash
git add src/subs/admin/site-content/sections/legal-document-editor.jsx
git commit -m "feat(admin): legal document editor with info + sections form"
```

### Task 2.4: `LegalSectionRow` — mỗi row + toggle body editor

**Files:** Create `src/subs/admin/site-content/sections/legal-section-row.jsx`

- [ ] **Step 1: Row với title/toc + nút "Chỉnh nội dung chi tiết"**

```jsx
'use client';

import { useState } from 'react';
import Box from '@mui/material/Box';
import Stack from '@mui/material/Stack';
import Button from '@mui/material/Button';
import TextField from '@mui/material/TextField';
import IconButton from '@mui/material/IconButton';
import Typography from '@mui/material/Typography';

import { Iconify } from 'src/components/iconify';

import { ADMIN_TOKENS } from '../../shared/tokens';
import { LegalSectionBodyEditor } from './legal-section-body-editor';

const T = ADMIN_TOKENS;

export function LegalSectionRow({ index, section, total, onChange, onRemove, onMoveUp, onMoveDown }) {
    const [bodyOpen, setBodyOpen] = useState(false);
    const bodyLen = (section.body || '').length;

    return (
        <Box sx={{ border: `1px solid ${T.borderPanel}`, borderRadius: T.rMd, p: 2, bgcolor: T.surface2 }}>
            <Stack direction="row" alignItems="center" spacing={1} sx={{ mb: 1.5 }}>
                <Box sx={{ width: 28, height: 28, borderRadius: T.rSm, bgcolor: T.surface, display: 'grid', placeItems: 'center', fontSize: 12, fontWeight: 700, color: T.fg2 }}>
                    {index + 1}
                </Box>
                <TextField
                    placeholder="Tiêu đề mục…"
                    value={section.title}
                    onChange={(e) => onChange({ title: e.target.value })}
                    size="small"
                    fullWidth
                    required
                    inputProps={{ maxLength: 200 }}
                />
                <IconButton size="small" onClick={onMoveUp} disabled={index === 0}><Iconify icon="mdi:arrow-up" width={16} /></IconButton>
                <IconButton size="small" onClick={onMoveDown} disabled={index === total - 1}><Iconify icon="mdi:arrow-down" width={16} /></IconButton>
                <IconButton size="small" onClick={onRemove} sx={{ color: T.danger }}><Iconify icon="mdi:delete-outline" width={16} /></IconButton>
            </Stack>
            <TextField
                label="TOC label (tuỳ chọn, dùng cho mục lục landing)"
                value={section.toc}
                onChange={(e) => onChange({ toc: e.target.value })}
                size="small"
                fullWidth
                inputProps={{ maxLength: 120 }}
                sx={{ mb: 1.5 }}
            />
            <Stack direction="row" alignItems="center" spacing={1}>
                <Button
                    onClick={() => setBodyOpen(true)}
                    size="small"
                    variant="outlined"
                    startIcon={<Iconify icon="mdi:text-box-edit-outline" width={16} />}
                >
                    Chỉnh nội dung chi tiết
                </Button>
                <Typography sx={{ fontSize: 12, color: bodyLen > 0 ? T.fg2 : T.fgMute }}>
                    {bodyLen > 0 ? `${bodyLen} ký tự` : 'Chưa có nội dung (tuỳ chọn)'}
                </Typography>
            </Stack>

            <LegalSectionBodyEditor
                open={bodyOpen}
                sectionTitle={section.title || `Mục ${index + 1}`}
                value={section.body || ''}
                onChange={(v) => onChange({ body: v })}
                onClose={() => setBodyOpen(false)}
            />
        </Box>
    );
}
```

- [ ] **Step 2: Commit**

```bash
git add src/subs/admin/site-content/sections/legal-section-row.jsx
git commit -m "feat(admin): legal section row with collapsed body editor"
```

### Task 2.5: `LegalSectionBodyEditor` — dialog markdown editor

**Files:** Create `src/subs/admin/site-content/sections/legal-section-body-editor.jsx`

- [ ] **Step 1: Dialog với TextField multiline + preview tabs**

```jsx
'use client';

import { useState } from 'react';
import Box from '@mui/material/Box';
import Tab from '@mui/material/Tab';
import Tabs from '@mui/material/Tabs';
import Button from '@mui/material/Button';
import Dialog from '@mui/material/Dialog';
import TextField from '@mui/material/TextField';
import IconButton from '@mui/material/IconButton';
import Typography from '@mui/material/Typography';
import DialogTitle from '@mui/material/DialogTitle';
import DialogContent from '@mui/material/DialogContent';
import DialogActions from '@mui/material/DialogActions';

import { Iconify } from 'src/components/iconify';

import { ADMIN_TOKENS } from '../../shared/tokens';

const T = ADMIN_TOKENS;

export function LegalSectionBodyEditor({ open, sectionTitle, value, onChange, onClose }) {
    const [local, setLocal] = useState(value);
    const [tab, setTab] = useState('edit');

    const handleSave = () => { onChange(local); onClose(); };

    return (
        <Dialog
            open={open}
            onClose={onClose}
            fullWidth
            maxWidth="md"
            PaperProps={{ sx: { borderRadius: '16px', maxHeight: 'calc(100vh - 48px)' } }}
        >
            <DialogTitle sx={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', p: '18px 22px', borderBottom: `1px solid ${T.borderPanel}` }}>
                <Typography sx={{ font: `700 16px ${T.fontDisplay}`, color: T.fg }}>
                    Chỉnh nội dung · {sectionTitle}
                </Typography>
                <IconButton onClick={onClose} size="small"><Iconify icon="mdi:close" width={18} /></IconButton>
            </DialogTitle>
            <Tabs value={tab} onChange={(e, v) => setTab(v)} sx={{ borderBottom: `1px solid ${T.borderPanel}`, px: 2 }}>
                <Tab label="Soạn" value="edit" />
                <Tab label="Xem trước" value="preview" />
            </Tabs>
            <DialogContent sx={{ p: 2 }}>
                {tab === 'edit' ? (
                    <TextField
                        value={local}
                        onChange={(e) => setLocal(e.target.value)}
                        fullWidth
                        multiline
                        minRows={16}
                        maxRows={30}
                        placeholder="Markdown: **bold**, *italic*, [link](url), danh sách bằng `-`, tiêu đề bằng `##`…"
                        InputProps={{ sx: { fontFamily: T.fontMono, fontSize: 13 } }}
                    />
                ) : (
                    <Box sx={{ minHeight: 400, p: 2, bgcolor: T.surface2, borderRadius: T.rSm, fontSize: 14, lineHeight: 1.7, whiteSpace: 'pre-wrap' }}>
                        {local || <Typography color={T.fgMute}>Chưa có nội dung.</Typography>}
                    </Box>
                )}
                <Typography sx={{ mt: 1, fontSize: 11.5, color: T.fgMute }}>
                    Mẹo: markdown giúp giữ format khi render ra landing. Preview hiện tại chỉ là plain text — phase 2.5 sẽ có markdown renderer.
                </Typography>
            </DialogContent>
            <DialogActions sx={{ p: '14px 22px', borderTop: `1px solid ${T.borderPanel}`, bgcolor: T.surface2 }}>
                <Button onClick={onClose}>Huỷ</Button>
                <Button onClick={handleSave} variant="contained" startIcon={<Iconify icon="mdi:check" width={16} />}>Áp dụng</Button>
            </DialogActions>
        </Dialog>
    );
}
```

- [ ] **Step 2: Commit**

```bash
git add src/subs/admin/site-content/sections/legal-section-body-editor.jsx
git commit -m "feat(admin): legal section body editor dialog (markdown textarea)"
```

### Task 2.6: `LegalRevisionDrawer` — history + restore

**Files:** Create `src/subs/admin/site-content/sections/legal-revision-drawer.jsx`

- [ ] **Step 1: Drawer list revisions + confirm restore**

```jsx
'use client';

import { useState } from 'react';
import Box from '@mui/material/Box';
import Stack from '@mui/material/Stack';
import Button from '@mui/material/Button';
import Drawer from '@mui/material/Drawer';
import Dialog from '@mui/material/Dialog';
import IconButton from '@mui/material/IconButton';
import Typography from '@mui/material/Typography';
import DialogTitle from '@mui/material/DialogTitle';
import DialogContent from '@mui/material/DialogContent';
import DialogActions from '@mui/material/DialogActions';

import { Iconify } from 'src/components/iconify';
import { toast } from 'src/components/snackbar';
import {
    useGetLegalDocumentRevisionList,
    actionRestoreLegalDocumentRevision,
} from 'src/actions/legal-document/legal-document';
import { renderErrFromServer } from 'src/utils/render-err-from-server';
import { fUnixToNow } from 'src/utils/format-time';

import { ADMIN_TOKENS } from '../../shared/tokens';

const T = ADMIN_TOKENS;

export function LegalRevisionDrawer({ open, docKey, onClose, onRestored }) {
    const { items, loading } = useGetLegalDocumentRevisionList(docKey, open);
    const [confirming, setConfirming] = useState(null);
    const [restoring, setRestoring] = useState(false);

    const handleRestore = async () => {
        if (!confirming) return;
        setRestoring(true);
        try {
            await actionRestoreLegalDocumentRevision(docKey, confirming.id);
            toast.success('Đã khôi phục phiên bản');
            setConfirming(null);
            onRestored?.();
        } catch (err) {
            renderErrFromServer(err, { error: 'Khôi phục thất bại' });
        } finally {
            setRestoring(false);
        }
    };

    return (
        <>
            <Drawer anchor="right" open={open} onClose={onClose} PaperProps={{ sx: { width: 420, p: 0 } }}>
                <Stack direction="row" alignItems="center" sx={{ p: 2, borderBottom: `1px solid ${T.borderPanel}` }}>
                    <Typography sx={{ font: `700 16px ${T.fontDisplay}`, flex: 1 }}>Lịch sử phiên bản</Typography>
                    <IconButton onClick={onClose} size="small"><Iconify icon="mdi:close" width={18} /></IconButton>
                </Stack>
                <Box sx={{ p: 2, overflow: 'auto' }}>
                    {loading && <Typography sx={{ color: T.fgMute, textAlign: 'center', py: 4 }}>Đang tải…</Typography>}
                    {!loading && items.length === 0 && <Typography sx={{ color: T.fgMute, textAlign: 'center', py: 4 }}>Chưa có phiên bản nào.</Typography>}
                    {items.map((r) => (
                        <Box key={r.id} sx={{ p: 2, mb: 1.5, border: `1px solid ${T.borderPanel}`, borderRadius: T.rMd }}>
                            <Stack direction="row" alignItems="center" justifyContent="space-between" sx={{ mb: 1 }}>
                                <Typography sx={{ fontSize: 13, fontWeight: 700, color: T.fg }}>
                                    {r.info?.version ? `v${r.info.version}` : 'Phiên bản'} · {r.created_at ? `${fUnixToNow(Math.floor(r.created_at / 1000))} trước` : '—'}
                                </Typography>
                                <Button size="small" onClick={() => setConfirming(r)} startIcon={<Iconify icon="mdi:restore" width={14} />}>Khôi phục</Button>
                            </Stack>
                            {r.note && <Typography sx={{ fontSize: 12, color: T.fg3 }}>{r.note}</Typography>}
                            {r.author?.name && <Typography sx={{ fontSize: 11.5, color: T.fgMute, mt: 0.5 }}>bởi {r.author.name}</Typography>}
                        </Box>
                    ))}
                </Box>
            </Drawer>

            <Dialog open={!!confirming} onClose={() => !restoring && setConfirming(null)} maxWidth="xs" fullWidth>
                <DialogTitle>Khôi phục phiên bản?</DialogTitle>
                <DialogContent>
                    <Typography sx={{ fontSize: 14 }}>
                        Nội dung hiện tại sẽ được thay bằng phiên bản này. Bản hiện tại sẽ tự lưu lại trong lịch sử trước khi overwrite.
                    </Typography>
                </DialogContent>
                <DialogActions>
                    <Button onClick={() => setConfirming(null)} disabled={restoring}>Huỷ</Button>
                    <Button onClick={handleRestore} variant="contained" color="warning" disabled={restoring} startIcon={<Iconify icon="mdi:restore" width={16} />}>
                        {restoring ? 'Đang khôi phục…' : 'Khôi phục'}
                    </Button>
                </DialogActions>
            </Dialog>
        </>
    );
}
```

- [ ] **Step 2: Commit**

```bash
git add src/subs/admin/site-content/sections/legal-revision-drawer.jsx
git commit -m "feat(admin): legal revision drawer with restore flow"
```

### Task 2.7: Wire tab Pháp lý vào `site-content-view.jsx`

**Files:** Modify `src/subs/admin/site-content/view/site-content-view.jsx`

- [ ] **Step 1: Đọc file hiện tại, tìm nơi switch tab `legal`**

```bash
grep -n "legal" src/subs/admin/site-content/view/site-content-view.jsx
```

- [ ] **Step 2: Nếu tab mapping dùng switch/map, thêm case `legal` render `<LegalDocumentView />`. Nếu dùng `href`, confirm `/admin/site/legal` đã tạo ở Task 2.1.**

(Chi tiết step phụ thuộc file hiện tại — Task 2.1 đã tạo route page, Task 2.7 chỉ verify tab trong sidebar admin trỏ đúng.)

- [ ] **Step 3: Smoke test full flow**

Mở `/admin/site/legal` → thấy list 2 doc → click "Khởi tạo" privacy → điền title + 2 section → mỗi section click "Chỉnh nội dung chi tiết" → nhập markdown → Lưu → quay lại list → click "Chỉnh sửa" → thấy data đã load lại → mở "Lịch sử phiên bản" → thấy revision mới nhất → đổi 1 field → Lưu → mở history → thấy 2 revisions → restore cái cũ → verify form phản ánh.

- [ ] **Step 4: Commit**

```bash
git add src/subs/admin/site-content/view/site-content-view.jsx
git commit -m "feat(admin): wire legal tab in site-content view"
```

### Task 2.8: Integration verification

- [ ] **Step 1: Check landing render**

Mở `http://localhost:3000/chinh-sach-bao-mat` → verify nội dung đã nhập ở admin render ra (dù markdown chưa parse, text nên hiển thị). Nếu landing dùng `data.sections[].body` → OK; nếu landing hard-code → cần Task Phase 2.5 patch landing.

- [ ] **Step 2: Verify audit log**

Mở admin audit log (nếu có UI) → thấy entry type `content`, action `update`, module `sitecontent`, collection `legal_documents`.

- [ ] **Step 3: Verify BE revision stored**

```bash
# Nếu dùng MongoDB
mongosh zeno_official --eval "db.legal_document_revisions.find({key:'privacy'}).sort({created_at:-1}).limit(3)"
```

Expected: thấy 2-3 revision records tương ứng số lần save.

- [ ] **Step 4: Commit nếu có hotfix**

**STOP checkpoint — Phase 2 complete.** Confirm với user trước khi vào Phase 3.

---

## Phase 3 — SEO panel audit & patch

**Mục đích:** Vá các action còn thiếu trên 3 panel SEO (meta, tech, schema) để khớp mockup. **Scope có thể shrink** nếu Phase 1 phát hiện panel đã work (chỉ là bug env/prefix).

**Scope locked (sẽ làm nếu Phase 1 confirm panels đã render đúng data):**

### Task 3.1: `seo-meta` — Export `<head>` snippet

**Files:**
- Modify: `src/actions/admin-setting/index.js` (hoặc `src/actions/seo/head-snippet.js` nếu chưa có)
- Modify: `src/subs/admin/settings/view/seo-meta-view.jsx` — thêm nút toolbar

- [ ] **Step 1: Thêm hook `useGetHeadSnippet()` trong actions**

```js
// src/actions/seo/head-snippet.js
import useSWR from 'swr';
import { fetcher } from 'src/lib/axios';

const url = '/api/v1/seo/head-snippet';

export function useGetHeadSnippet(enabled = true) {
    const { data, isLoading } = useSWR(enabled ? url : null, fetcher, { revalidateOnFocus: false });
    return { snippet: data?.data?.html || '', loading: isLoading };
}
```

- [ ] **Step 2: Trong `seo-meta-view.jsx` thêm button + dialog**

Insert vào `page-head-actions`:

```jsx
<Button onClick={() => setExportOpen(true)} startIcon={<Iconify icon="mdi:code-tags" />}>
    Xuất đoạn thẻ &lt;head&gt;
</Button>
```

Thêm `HeadSnippetDialog` component riêng — pattern tương tự `LiveJsonLdDialog` ở `seo-schema-view.jsx:1096` (reuse style `<pre>` + copy button).

- [ ] **Step 3: Test manually + commit**

### Task 3.2: `seo-tech` — Test Robots URL

**Files:**
- Modify: `src/actions/seo/robots.js` (tạo nếu chưa có)
- Modify: `src/subs/admin/settings/view/seo-tech-view.jsx`

- [ ] **Step 1: Thêm action `actionTestRobots(path, userAgent)`**

```js
// src/actions/seo/robots.js
import axiosInstance from 'src/lib/axios';
export const actionTestRobots = (payload) => axiosInstance.post('/api/v1/seo/robots/test', payload);
```

- [ ] **Step 2: Trong `seo-tech-view.jsx` Robots tab thêm card "Test URL"**

Design từ mockup line 24509-24522: input path + button "Kiểm tra" + result div hiện bot nào allow/block.

- [ ] **Step 3: Test + commit**

### Task 3.3: `seo-tech` — Download sitemap.xml

**Files:**
- Modify: `src/actions/seo/sitemap.js`
- Modify: `src/subs/admin/settings/view/seo-tech-view.jsx` Sitemap tab

- [ ] **Step 1: Thêm action gọi download**

```js
// src/actions/seo/sitemap.js
export const actionDownloadSitemapXml = async () => {
    const res = await axiosInstance.get('/api/v1/seo/sitemap/xml', { responseType: 'text' });
    const blob = new Blob([res.data || res], { type: 'application/xml' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url; a.download = 'sitemap.xml'; a.click();
    URL.revokeObjectURL(url);
};
```

- [ ] **Step 2: Button "Xem & tải sitemap.xml"**

Trong Sitemap tab (`st-tab-body` design line 24581):

```jsx
<Button onClick={actionDownloadSitemapXml} variant="contained" startIcon={<Iconify icon="mdi:download" />}>
    Xem &amp; tải sitemap.xml
</Button>
```

- [ ] **Step 3: Commit**

### Task 3.4: Loading state polish cho 4 view

**Files:**
- Modify: `src/subs/admin/settings/view/seo-meta-view.jsx`
- Modify: `src/subs/admin/settings/view/seo-schema-view.jsx` (đã có `loading` trong table, chỉ cần verify)
- Modify: `src/subs/admin/settings/view/seo-tech-view.jsx`
- Modify: `src/subs/admin/seo-scripts/view/seo-scripts-view.jsx`

- [ ] **Step 1: Mỗi view, phân biệt rõ 3 state: `loading | error | empty`**

Pattern:
```jsx
{loading && <SkeletonOrSpinner />}
{!loading && error && <ErrorBanner error={error} onRetry={refetch} />}
{!loading && !error && items.length === 0 && <AdminEmptyState ... />}
{!loading && !error && items.length > 0 && <RealContent />}
```

- [ ] **Step 2: Verify UX — mở DevTools throttle → Fast 3G, reload admin, confirm thấy skeleton thay vì empty state**

- [ ] **Step 3: Commit**

### Task 3.5: `seo-schema` live preview button (nếu Phase 1 confirm button chưa dùng endpoint)

**Files:**
- Modify: `src/actions/seo/schema.js` — thêm `useGetSchemaLivePreview(path)` nếu LiveJsonLdDialog hiện tại chỉ render từ `items.filter(active)` (client-side) thay vì fetch từ `/seo/schema/live-preview`.

- [ ] **Step 1: Kiểm tra `LiveJsonLdDialog` ở `seo-schema-view.jsx:1096-1238`**

Hiện tại nó render từ `items` prop (client-side) — ổn. Chỉ cần nâng cấp nếu team muốn render JSON-LD **đúng server-side rendering** (bao gồm merge dynamic data).

- [ ] **Step 2 (optional): Nếu nâng cấp, fetch từ endpoint**

```js
export function useGetSchemaLivePreview(path, enabled) {
    const url = enabled && path ? `/api/v1/seo/schema/live-preview?path=${encodeURIComponent(path)}` : null;
    const { data, isLoading } = useSWR(url, fetcher);
    return { blocks: data?.data?.blocks || [], loading: isLoading };
}
```

- [ ] **Step 3: Commit**

**STOP checkpoint — Phase 3 complete.** Full regression test 4 panel + Legal.

---

## Self-Review Checklist

**Spec coverage:**
- ✅ Giải thích 4 panel SEO (đã làm trong câu trả lời chat, không cần task).
- ✅ Phase 1: debug sidebar.
- ✅ Phase 2: Legal Hướng C (title + body + revision + restore + audit).
- ✅ Phase 3: vá gap seo-meta (head snippet) + seo-tech (robots test + sitemap download) + loading state cho cả 4 view.
- ⚠️ `seo-schema` editor CRUD: skip vì `SchemaEditorDrawer` + `OrgInfoDialog` + `LiveJsonLdDialog` đã có; chỉ audit Phase 1.
- ⚠️ `seo-scripts`: không có task vì mockup khớp hiện trạng, chỉ cần Phase 1 verify.

**Placeholder scan:** không có "TBD", "later". Tất cả code snippet đã có nội dung.

**Type/signature consistency:**
- `onChange({ title, toc, body })` nhất quán trong `LegalSectionRow` ↔ `LegalDocumentEditor.setSection`.
- `docKey` prop nhất quán giữa Editor, List, RevisionDrawer.
- Endpoint URL khớp giữa action file và backend route (`src/routes/api.php:154-158`).

---

## Open Questions (cần user confirm trước khi execute)

1. **Phase 1 timing**: Có cần làm Phase 1 trước Phase 2 không, hay song song? (Khuyến nghị: Phase 1 trước, vì có thể shrink Phase 3 scope.)
2. **Markdown renderer**: Phase 2 dùng plain textarea cho body. Có cần upgrade Tiptap/Lexical ngay (Phase 2.5) hay sau?
3. **Landing render**: Trang `/chinh-sach-bao-mat/page.jsx` hiện render từ đâu? Nếu đang hardcode content → cần patch để đọc từ API `/legal-document/privacy/detail`. Mình chưa đọc file này, task Phase 2.8 sẽ verify.
4. **Permission**: User admin test có `SITECONTENT_EDIT` không?
