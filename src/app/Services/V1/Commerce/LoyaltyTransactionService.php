<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\LoyaltyTransaction;
use App\Repositories\LoyaltyTransactionRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\LoyaltyTransactionRepositoryTransformer;
use Carbon\Carbon;
use MongoDB\BSON\ObjectId;

class LoyaltyTransactionService
{
    protected LoyaltyTransactionRepositoryInterface $repo;

    public function __construct(LoyaltyTransactionRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getLoyaltyTransactionList(array $params): ListAggregate
    {
        $items = $this->repo->getLoyaltyTransactionList($params);
        $data = LoyaltyTransactionRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        $result->setStatusCount($this->repo->getLoyaltyTransactionStatusCount($params));
        return $result;
    }

    public function createLoyaltyTransaction(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $customerId = BaseTransformer::normalizeId($data['customer_id'] ?? null);
        if (!$customerId) {
            $result->setResultError(message: 'Thiếu khách hàng');
            return $result;
        }
        $points = (int) ($data['points'] ?? 0);
        // TODO: ledger side-effect — wrap in transaction, update customer.loyalty.balance atomically
        $balanceAfter = $this->repo->getLatestBalance($customerId) + $points;
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'customer_id' => $customerId,
            'type' => $data['type'],
            'points' => $points,
            'balance_after' => $balanceAfter,
            'order_id' => BaseTransformer::normalizeId($data['order_id'] ?? null),
            'reason' => $data['reason'] ?? null,
            'created_by' => BaseTransformer::normalizeId($data['created_by'] ?? null),
            'created_at' => $now,
        ];
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới giao dịch điểm thất bại');
            return $result;
        }
        $result->setResultSuccess(['loyalty_transaction' => LoyaltyTransactionRepositoryTransformer::convertDetail($e)], 'Thêm mới giao dịch điểm thành công!');
        return $result;
    }

    public function reverse(LoyaltyTransaction $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $customerId = $e->getCustomerId();
        if (!$customerId) {
            $result->setMessage('Giao dịch không có khách hàng');
            return $result;
        }
        // TODO: ledger side-effect — ensure reverse is idempotent per source txn; update customer.loyalty.balance
        $reversePoints = -$e->getPoints();
        $balanceAfter = $this->repo->getLatestBalance($customerId) + $reversePoints;
        $now = Carbon::now()->getTimestamp();
        $created = $this->repo->create([
            'customer_id' => $customerId,
            'type' => LoyaltyTransaction::TYPE_ADJUST,
            'points' => $reversePoints,
            'balance_after' => $balanceAfter,
            'order_id' => $e->getOrderId(),
            'reason' => $data['reason'] ?? ('Reverse of ' . (string) $e->getId()),
            'created_by' => BaseTransformer::normalizeId($data['created_by'] ?? null),
            'created_at' => $now,
        ]);
        if (!$created) {
            $result->setMessage('Hoàn tác giao dịch điểm thất bại');
            return $result;
        }
        $result->setResultSuccess('Hoàn tác giao dịch điểm thành công!');
        return $result;
    }
}
