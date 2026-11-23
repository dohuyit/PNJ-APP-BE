<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Order;
use App\Repositories\OrderRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\OrderRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    protected OrderRepositoryInterface $orderRepository;

    public function __construct(OrderRepositoryInterface $repo)
    {
        $this->orderRepository = $repo;
    }

    public function getOrderList(array $params): ListAggregate
    {
        $page = !empty($params['page']) ? (int) $params['page'] : 1;
        $limit = !empty($params['limit']) ? (int) $params['limit'] : 20;
        $items = $this->orderRepository->getOrderList($page, $limit, $params);
        $total = $this->orderRepository->getOrderTotal($params);
        $data = OrderRepositoryTransformer::getOrderList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function getOrderStatusCount(array $params): DataAggregate
    {
        $counts = $this->orderRepository->getOrderStatusCount($params);
        $data = ['all' => array_sum($counts)];
        foreach (array_keys(Order::getAllStatus()) as $status) {
            $data[$status] = $counts[$status] ?? 0;
        }
        $result = new DataAggregate();
        $result->setResultSuccess($data);
        return $result;
    }

    public function changeStatus(Order $o, string $status, ?string $note = null): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!in_array($status, array_keys(Order::getAllStatus()), true)) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $now = Carbon::now()->getTimestamp();
        $history = $o->getStatusHistory();
        $history[] = [
            'from' => $o->getStatus(),
            'to' => $status,
            'at' => $now,
            'by_admin_id' => BaseTransformer::normalizeId((string) Auth::id()),
            'note' => $note,
        ];
        $updateData = [
            'status' => $status,
            'status_history' => $history,
            'updated_at' => $now,
        ];
        if ($status === Order::STATUS_COMPLETED) {
            $updateData['completed_at'] = $now;
        }
        if ($status === Order::STATUS_CANCELLED) {
            $updateData['cancelled_at'] = $now;
            if ($note) {
                $updateData['cancel_reason'] = $note;
            }
        }
        $ok = $this->orderRepository->updateByConditions(['_id' => $o->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Đổi trạng thái thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái thành công!');
        return $result;
    }

    public function updateAdminNote(Order $o, ?string $note): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->orderRepository->updateByConditions(['_id' => $o->getId()], [
            'admin_note' => $note,
            'updated_at' => Carbon::now()->getTimestamp(),
        ]);
        if (!$ok) {
            $result->setMessage('Cập nhật ghi chú thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật ghi chú thành công!');
        return $result;
    }
}
