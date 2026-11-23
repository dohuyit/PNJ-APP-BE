<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Faq;
use App\Repositories\FaqRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\FaqRepositoryTransformer;
use Carbon\Carbon;

class FaqService
{
    protected FaqRepositoryInterface $faqRepository;

    public function __construct(FaqRepositoryInterface $faqRepository)
    {
        $this->faqRepository = $faqRepository;
    }

    public function getFaqList(array $params): ListAggregate
    {
        $items = $this->faqRepository->getFaqList($params);
        $data = FaqRepositoryTransformer::getFaqList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createFaq(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $f = $this->faqRepository->create([
            'question' => $data['question'],
            'answer_html' => $data['answer_html'],
            'group' => $data['group'] ?? Faq::GROUP_PRODUCT_GENERAL,
            'category_ids' => BaseTransformer::normalizeListId((array) ($data['category_ids'] ?? [])),
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => $data['status'] ?? 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$f) {
            $result->setResultError(message: 'Thêm mới FAQ thất bại');
            return $result;
        }
        $result->setResultSuccess(['faq' => FaqRepositoryTransformer::convertDetail($f)], 'Thêm mới FAQ thành công!');
        return $result;
    }

    public function updateFaq(Faq $f, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['question', 'answer_html', 'group', 'status'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('category_ids', $data)) {
            $updateData['category_ids'] = BaseTransformer::normalizeListId((array) $data['category_ids']);
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->faqRepository->updateByConditions(['_id' => $f->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật FAQ thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật FAQ thành công!');
        return $result;
    }

    public function deleteFaq(Faq $f): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->faqRepository->deleteByConditions(['_id' => $f->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá FAQ thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá FAQ thành công!');
        return $result;
    }
}
