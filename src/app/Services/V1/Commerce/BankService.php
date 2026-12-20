<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Bank;
use App\Repositories\BankRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\BankRepositoryTransformer;
use Carbon\Carbon;

class BankService
{
    protected BankRepositoryInterface $bankRepository;

    public function __construct(BankRepositoryInterface $bankRepository)
    {
        $this->bankRepository = $bankRepository;
    }

    public function getBankList(array $params): ListAggregate
    {
        $items = $this->bankRepository->getBankList($params);
        $data = BankRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $total = $this->bankRepository->countBankList($params);
        $result->setMeta(page: $page, perPage: $perPage, total: $total);
        $result->setStatusCount($this->bankRepository->getBankStatusCount($params));
        return $result;
    }

    public function getBankFilter(array $params): ListAggregate
    {
        $items = $this->bankRepository->getBankFilter($params);
        $data = BankRepositoryTransformer::getFilter($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createBank(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $b = $this->bankRepository->create([
            'code' => $data['code'],
            'name' => $data['name'],
            'short_name' => $data['short_name'] ?? null,
            'logo_file_id' => BaseTransformer::normalizeId($data['logo_file_id'] ?? null),
            'supports_installment' => (bool) ($data['supports_installment'] ?? false),
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => $data['status'] ?? 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$b) {
            $result->setResultError(message: 'Thêm mới ngân hàng thất bại');
            return $result;
        }
        $result->setResultSuccess(['bank' => BankRepositoryTransformer::convertDetail($b)], 'Thêm mới ngân hàng thành công!');
        return $result;
    }

    public function updateBank(Bank $b, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['code', 'name', 'short_name', 'status'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('logo_file_id', $data)) {
            $updateData['logo_file_id'] = BaseTransformer::normalizeId($data['logo_file_id']);
        }
        if (array_key_exists('supports_installment', $data)) {
            $updateData['supports_installment'] = (bool) $data['supports_installment'];
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->bankRepository->updateByConditions(['_id' => $b->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật ngân hàng thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật ngân hàng thành công!');
        return $result;
    }

    public function changeStatus(Bank $b, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!$status) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $ok = $this->bankRepository->updateByConditions(
            ['_id' => $b->getId()],
            ['status' => $status, 'updated_at' => Carbon::now()->getTimestamp()]
        );
        if (!$ok) {
            $result->setMessage('Đổi trạng thái thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái thành công!');
        return $result;
    }

    public function deleteBank(Bank $b): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->bankRepository->deleteByConditions(['_id' => $b->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá ngân hàng thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá ngân hàng thành công!');
        return $result;
    }
}
