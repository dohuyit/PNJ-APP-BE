<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Page;
use App\Repositories\PageRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\PageRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Str;

class PageService
{
    protected PageRepositoryInterface $pageRepository;

    public function __construct(PageRepositoryInterface $pageRepository)
    {
        $this->pageRepository = $pageRepository;
    }

    public function getPageList(array $params): ListAggregate
    {
        $items = $this->pageRepository->getPageList($params);
        $data = PageRepositoryTransformer::getPageList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createPage(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $slug = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
        if ($this->pageRepository->getByConditions(['slug' => $slug])) {
            $result->setResultError(message: 'Slug đã tồn tại');
            return $result;
        }
        $now = Carbon::now()->getTimestamp();
        $p = $this->pageRepository->create([
            'title' => $data['title'],
            'slug' => $slug,
            'type' => $data['type'] ?? Page::TYPE_POLICY,
            'content_html' => $data['content_html'] ?? null,
            'attachment_file_ids' => BaseTransformer::normalizeListId((array) ($data['attachment_file_ids'] ?? [])),
            'seo' => BaseTransformer::normalizeSeo((array) ($data['seo'] ?? [])),
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => $data['status'] ?? 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$p) {
            $result->setResultError(message: 'Thêm mới trang thất bại');
            return $result;
        }
        $result->setResultSuccess(['page' => ['id' => (string) $p->getId(), 'slug' => $p->getSlug()]], 'Thêm mới trang thành công!');
        return $result;
    }

    public function updatePage(Page $p, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['title', 'content_html', 'type', 'status'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (!empty($data['slug']) && $data['slug'] !== $p->getSlug()) {
            $slug = Str::slug($data['slug']);
            if ($this->pageRepository->getByConditions(['slug' => $slug])) {
                $result->setMessage('Slug đã tồn tại');
                return $result;
            }
            $updateData['slug'] = $slug;
        }
        if (array_key_exists('attachment_file_ids', $data)) {
            $updateData['attachment_file_ids'] = BaseTransformer::normalizeListId((array) $data['attachment_file_ids']);
        }
        if (array_key_exists('seo', $data)) {
            $updateData['seo'] = BaseTransformer::normalizeSeo((array) $data['seo'], $p->getSeo());
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->pageRepository->updateByConditions(['_id' => $p->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật trang thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật trang thành công!');
        return $result;
    }

    public function deletePage(Page $p): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->pageRepository->deleteByConditions(['_id' => $p->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá trang thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá trang thành công!');
        return $result;
    }
}
