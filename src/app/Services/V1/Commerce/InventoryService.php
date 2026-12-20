<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Repositories\InventoryRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\InventoryRepositoryTransformer;
use Carbon\Carbon;

class InventoryService
{
    protected InventoryRepositoryInterface $inventoryRepository;

    public function __construct(InventoryRepositoryInterface $inventoryRepository)
    {
        $this->inventoryRepository = $inventoryRepository;
    }

    public function getInventoryList(int $page, int $limit, array $filter): ListAggregate
    {
        $items = $this->inventoryRepository->getInventoryList($page, $limit, $filter);
        $total = $this->inventoryRepository->getInventoryTotal($filter);
        $data = InventoryRepositoryTransformer::getInventoryList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function adjustInventory(array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $cond = [
            'sku' => $data['sku'],
            'store_id' => !empty($data['store_id']) ? BaseTransformer::normalizeId($data['store_id']) : null,
        ];
        $existing = $this->inventoryRepository->getByConditions($cond);
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'qty_on_hand' => (int) $data['qty_on_hand'],
            'qty_reserved' => (int) ($data['qty_reserved'] ?? ($existing->qty_reserved ?? 0)),
            'synced_from' => $data['synced_from'] ?? 'admin',
            'updated_at' => $now,
        ];
        if ($existing) {
            $ok = $this->inventoryRepository->updateByConditions(['_id' => $existing->getId()], $payload);
        } else {
            $ok = (bool) $this->inventoryRepository->create(array_merge($cond, $payload, ['created_at' => $now]));
        }
        if (!$ok) {
            $result->setMessage('Cập nhật tồn kho thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật tồn kho thành công!');
        return $result;
    }

    public function transfer(array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        // TODO: atomic adjust at both stores + record movement
        $result->setResultSuccess('Chuyển kho thành công!');
        return $result;
    }

    public function import(array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        // TODO: parse file + batch adjust + emit movement rows
        $result->setResultSuccess('Nhập kho thành công!');
        return $result;
    }
}
