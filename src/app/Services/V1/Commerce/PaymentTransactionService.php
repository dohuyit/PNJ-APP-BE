<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\PaymentTransaction;
use App\Repositories\PaymentTransactionRepositoryInterface;
use App\Transformer\PaymentTransactionRepositoryTransformer;
use Carbon\Carbon;

class PaymentTransactionService
{
    protected PaymentTransactionRepositoryInterface $repo;

    public function __construct(PaymentTransactionRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getPaymentTransactionList(array $params): ListAggregate
    {
        $items = $this->repo->getPaymentTransactionList($params);
        $data = PaymentTransactionRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        $result->setStatusCount($this->repo->getPaymentTransactionStatusCount($params));
        return $result;
    }

    public function refund(PaymentTransaction $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if ($e->getStatus() !== PaymentTransaction::STATUS_SUCCESS) {
            $result->setMessage('Chỉ có thể hoàn tiền giao dịch đã thành công');
            return $result;
        }
        // TODO: wire payment gateway refund API (VNPay / MoMo / ZaloPay / OnePay)
        // TODO: ledger side-effect — write LoyaltyTransaction reverse + OrderPayment reversal + ActivityLog
        $ok = $this->repo->updateByConditions(
            ['_id' => $e->getId()],
            ['status' => PaymentTransaction::STATUS_REFUNDED]
        );
        if (!$ok) {
            $result->setMessage('Hoàn tiền giao dịch thất bại');
            return $result;
        }
        $result->setResultSuccess('Hoàn tiền giao dịch thành công!');
        return $result;
    }

    public function capture(PaymentTransaction $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if ($e->getStatus() !== PaymentTransaction::STATUS_INIT) {
            $result->setMessage('Chỉ có thể thu tiền giao dịch đang chờ');
            return $result;
        }
        // TODO: wire payment gateway capture API
        // TODO: ledger side-effect — mark OrderPayment paid; trigger order fulfillment
        $ok = $this->repo->updateByConditions(
            ['_id' => $e->getId()],
            ['status' => PaymentTransaction::STATUS_SUCCESS]
        );
        if (!$ok) {
            $result->setMessage('Thu tiền giao dịch thất bại');
            return $result;
        }
        $result->setResultSuccess('Thu tiền giao dịch thành công!');
        return $result;
    }

    public function void(PaymentTransaction $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if ($e->getStatus() === PaymentTransaction::STATUS_REFUNDED || $e->getStatus() === PaymentTransaction::STATUS_FAILED) {
            $result->setMessage('Giao dịch đã kết thúc, không thể huỷ');
            return $result;
        }
        // TODO: wire payment gateway void API
        // TODO: ledger side-effect — release pre-auth hold on customer card
        $ok = $this->repo->updateByConditions(
            ['_id' => $e->getId()],
            ['status' => PaymentTransaction::STATUS_FAILED]
        );
        if (!$ok) {
            $result->setMessage('Huỷ giao dịch thất bại');
            return $result;
        }
        $result->setResultSuccess('Huỷ giao dịch thành công!');
        return $result;
    }
}
