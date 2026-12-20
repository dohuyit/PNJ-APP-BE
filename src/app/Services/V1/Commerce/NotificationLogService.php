<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\NotificationLog;
use App\Repositories\NotificationLogRepositoryInterface;
use App\Transformer\NotificationLogRepositoryTransformer;
use Carbon\Carbon;

class NotificationLogService
{
    protected NotificationLogRepositoryInterface $notificationLogRepository;

    public function __construct(NotificationLogRepositoryInterface $notificationLogRepository)
    {
        $this->notificationLogRepository = $notificationLogRepository;
    }

    public function getNotificationLogList(array $params): ListAggregate
    {
        $items = $this->notificationLogRepository->getNotificationLogList($params);
        $data = NotificationLogRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        $result->setStatusCount($this->notificationLogRepository->getNotificationLogStatusCount($params));
        return $result;
    }

    public function getNotificationLogFilter(array $params): ListAggregate
    {
        $items = $this->notificationLogRepository->getNotificationLogFilter($params);
        $data = NotificationLogRepositoryTransformer::getFilterList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function resend(NotificationLog $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        // TODO: wire SMS/ZNS/email provider — re-dispatch $e->getPayload() to $e->getRecipient()
        // over channel $e->getChannel(); insert new NotificationLog or update status->queued.
        $ok = $this->notificationLogRepository->updateByConditions(
            ['_id' => $e->getId()],
            ['status' => NotificationLog::STATUS_QUEUED, 'sent_at' => Carbon::now()->getTimestamp()]
        );
        if (!$ok) {
            $result->setMessage('Gửi lại thông báo thất bại');
            return $result;
        }
        $result->setResultSuccess('Đã đưa thông báo vào hàng chờ gửi lại!');
        return $result;
    }
}
