<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\EcardTemplate;
use App\Repositories\EcardTemplateRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\EcardTemplateRepositoryTransformer;
use Carbon\Carbon;

class EcardTemplateService
{
    protected EcardTemplateRepositoryInterface $ecardTemplateRepository;

    public function __construct(EcardTemplateRepositoryInterface $ecardTemplateRepository)
    {
        $this->ecardTemplateRepository = $ecardTemplateRepository;
    }

    public function getEcardTemplateList(array $params): ListAggregate
    {
        $items = $this->ecardTemplateRepository->getEcardTemplateList($params);
        $data = EcardTemplateRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function getEcardTemplateFilter(array $params): ListAggregate
    {
        $items = $this->ecardTemplateRepository->getEcardTemplateFilter($params);
        $data = EcardTemplateRepositoryTransformer::getFilterList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createEcardTemplate(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'category_id' => !empty($data['category_id']) ? BaseTransformer::normalizeId((string) $data['category_id']) : null,
            'name' => $data['name'],
            'image_file_id' => !empty($data['image_file_id']) ? BaseTransformer::normalizeId((string) $data['image_file_id']) : null,
            'default_message' => $data['default_message'] ?? null,
            'sms_template' => $data['sms_template'] ?? null,
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => $data['status'] ?? 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->ecardTemplateRepository->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới mẫu thiệp thất bại');
            return $result;
        }
        $result->setResultSuccess(['ecard_template' => EcardTemplateRepositoryTransformer::convertDetail($e)], 'Thêm mới mẫu thiệp thành công!');
        return $result;
    }

    public function updateEcardTemplate(EcardTemplate $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'default_message', 'sms_template', 'status'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('category_id', $data)) {
            $updateData['category_id'] = !empty($data['category_id']) ? BaseTransformer::normalizeId((string) $data['category_id']) : null;
        }
        if (array_key_exists('image_file_id', $data)) {
            $updateData['image_file_id'] = !empty($data['image_file_id']) ? BaseTransformer::normalizeId((string) $data['image_file_id']) : null;
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->ecardTemplateRepository->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật mẫu thiệp thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật mẫu thiệp thành công!');
        return $result;
    }

    public function deleteEcardTemplate(EcardTemplate $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->ecardTemplateRepository->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá mẫu thiệp thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá mẫu thiệp thành công!');
        return $result;
    }
}
