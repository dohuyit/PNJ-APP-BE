<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Document;
use App\Repositories\DocumentRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\DocumentRepositoryTransformer;
use Carbon\Carbon;

class DocumentService
{
    protected DocumentRepositoryInterface $documentRepository;

    public function __construct(DocumentRepositoryInterface $documentRepository)
    {
        $this->documentRepository = $documentRepository;
    }

    public function getDocumentList(array $params): ListAggregate
    {
        $items = $this->documentRepository->getDocumentList($params);
        $data = DocumentRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $total = $this->documentRepository->countDocumentList($params);
        $result->setMeta(page: $page, perPage: $perPage, total: $total);
        return $result;
    }

    public function getDocumentFilter(array $params): ListAggregate
    {
        $items = $this->documentRepository->getDocumentFilter($params);
        $data = DocumentRepositoryTransformer::getFilter($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createDocument(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $d = $this->documentRepository->create([
            'title' => $data['title'],
            'group' => $data['group'] ?? Document::GROUP_DISCLOSURE,
            'year' => isset($data['year']) ? (int) $data['year'] : null,
            'file_id' => BaseTransformer::normalizeId($data['file_id'] ?? null),
            'published_at' => isset($data['published_at']) ? (int) $data['published_at'] : null,
            'status' => $data['status'] ?? 'published',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$d) {
            $result->setResultError(message: 'Thêm mới tài liệu thất bại');
            return $result;
        }
        $result->setResultSuccess(['document' => DocumentRepositoryTransformer::convertDetail($d)], 'Thêm mới tài liệu thành công!');
        return $result;
    }

    public function updateDocument(Document $d, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['title', 'group', 'status'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('year', $data)) {
            $updateData['year'] = $data['year'] !== null ? (int) $data['year'] : null;
        }
        if (array_key_exists('file_id', $data)) {
            $updateData['file_id'] = BaseTransformer::normalizeId($data['file_id']);
        }
        if (array_key_exists('published_at', $data)) {
            $updateData['published_at'] = $data['published_at'] !== null ? (int) $data['published_at'] : null;
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->documentRepository->updateByConditions(['_id' => $d->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật tài liệu thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật tài liệu thành công!');
        return $result;
    }

    public function deleteDocument(Document $d): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->documentRepository->deleteByConditions(['_id' => $d->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá tài liệu thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá tài liệu thành công!');
        return $result;
    }
}
