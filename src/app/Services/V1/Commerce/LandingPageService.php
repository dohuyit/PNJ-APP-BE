<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\LandingPage;
use App\Repositories\LandingPageRepositoryInterface;
use App\Transformer\LandingPageRepositoryTransformer;
use Carbon\Carbon;

class LandingPageService
{
    protected LandingPageRepositoryInterface $landingPageRepository;

    public function __construct(LandingPageRepositoryInterface $landingPageRepository)
    {
        $this->landingPageRepository = $landingPageRepository;
    }

    public function getLandingPageList(array $params): ListAggregate
    {
        $items = $this->landingPageRepository->getLandingPageList($params);
        $data = LandingPageRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function createLandingPage(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $p = $this->landingPageRepository->create([
            'slug' => $data['slug'] ?? null,
            'title' => $data['title'] ?? null,
            'blocks' => (array) ($data['blocks'] ?? []),
            'product_query' => (array) ($data['product_query'] ?? []),
            'seo' => (array) ($data['seo'] ?? []),
            'start_at' => isset($data['start_at']) ? (int) $data['start_at'] : null,
            'end_at' => isset($data['end_at']) ? (int) $data['end_at'] : null,
            'status' => $data['status'] ?? 'draft',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$p) {
            $result->setResultError(message: 'Thêm mới landing page thất bại');
            return $result;
        }
        $result->setResultSuccess(['landing_page' => LandingPageRepositoryTransformer::convertDetail($p)], 'Thêm mới landing page thành công!');
        return $result;
    }

    public function updateLandingPage(LandingPage $p, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['slug', 'title', 'status'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        foreach (['blocks', 'product_query', 'seo'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = (array) $data[$col];
            }
        }
        foreach (['start_at', 'end_at'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col] === null ? null : (int) $data[$col];
            }
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->landingPageRepository->updateByConditions(['_id' => $p->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật landing page thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật landing page thành công!');
        return $result;
    }

    public function changeStatus(LandingPage $p, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!$status) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $ok = $this->landingPageRepository->updateByConditions(
            ['_id' => $p->getId()],
            ['status' => $status, 'updated_at' => Carbon::now()->getTimestamp()]
        );
        if (!$ok) {
            $result->setMessage('Đổi trạng thái thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái thành công!');
        return $result;
    }

    public function duplicateLandingPage(LandingPage $p): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        // TODO: business logic — guarantee unique slug (append -copy / -copy-2) and reset start_at/end_at.
        $clone = $this->landingPageRepository->create([
            'slug' => ($p->getSlug() ? $p->getSlug() . '-copy' : null),
            'title' => $p->getTitle() ? $p->getTitle() . ' (bản sao)' : null,
            'blocks' => $p->getBlocks(),
            'product_query' => $p->getProductQuery(),
            'seo' => $p->getSeo(),
            'start_at' => null,
            'end_at' => null,
            'status' => 'draft',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$clone) {
            $result->setResultError(message: 'Nhân bản landing page thất bại');
            return $result;
        }
        $result->setResultSuccess(['landing_page' => LandingPageRepositoryTransformer::convertDetail($clone)], 'Nhân bản landing page thành công!');
        return $result;
    }

    public function publishLandingPage(LandingPage $p): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        // TODO: business logic — validate required fields (slug, blocks) before flipping to published.
        $ok = $this->landingPageRepository->updateByConditions(
            ['_id' => $p->getId()],
            ['status' => 'published', 'updated_at' => Carbon::now()->getTimestamp()]
        );
        if (!$ok) {
            $result->setMessage('Xuất bản landing page thất bại');
            return $result;
        }
        $result->setResultSuccess('Xuất bản landing page thành công!');
        return $result;
    }

    public function deleteLandingPage(LandingPage $p): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->landingPageRepository->deleteByConditions(['_id' => $p->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá landing page thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá landing page thành công!');
        return $result;
    }
}
