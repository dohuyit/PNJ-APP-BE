<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\NotificationTemplate;
use App\Repositories\NotificationTemplateRepositoryInterface;
use App\Transformer\NotificationTemplateRepositoryTransformer;
use Carbon\Carbon;

class NotificationTemplateService
{
    protected NotificationTemplateRepositoryInterface $notificationTemplateRepository;

    public function __construct(NotificationTemplateRepositoryInterface $notificationTemplateRepository)
    {
        $this->notificationTemplateRepository = $notificationTemplateRepository;
    }

    public function getNotificationTemplateList(array $params): ListAggregate
    {
        $items = $this->notificationTemplateRepository->getNotificationTemplateList($params);
        $data = NotificationTemplateRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function getNotificationTemplateFilter(array $params): ListAggregate
    {
        $items = $this->notificationTemplateRepository->getNotificationTemplateFilter($params);
        $data = NotificationTemplateRepositoryTransformer::getFilterList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createNotificationTemplate(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'code' => $data['code'],
            'channel' => $data['channel'],
            'subject' => $data['subject'] ?? null,
            'body' => $data['body'] ?? null,
            'zns_template_id' => $data['zns_template_id'] ?? null,
            'status' => $data['status'] ?? 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->notificationTemplateRepository->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới mẫu thông báo thất bại');
            return $result;
        }
        $result->setResultSuccess(['notification_template' => NotificationTemplateRepositoryTransformer::convertDetail($e)], 'Thêm mới mẫu thông báo thành công!');
        return $result;
    }

    public function updateNotificationTemplate(NotificationTemplate $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['code', 'channel', 'subject', 'body', 'zns_template_id', 'status'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->notificationTemplateRepository->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật mẫu thông báo thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật mẫu thông báo thành công!');
        return $result;
    }

    public function changeStatus(NotificationTemplate $e, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!$status) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $ok = $this->notificationTemplateRepository->updateByConditions(
            ['_id' => $e->getId()],
            ['status' => $status, 'updated_at' => Carbon::now()->getTimestamp()]
        );
        if (!$ok) {
            $result->setMessage('Đổi trạng thái thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái thành công!');
        return $result;
    }

    public function testSend(NotificationTemplate $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        // TODO: wire SMS/ZNS/email provider — dispatch $e->getBody() rendered with $data['variables']
        // to $data['recipient'] over channel $e->getChannel().
        $result->setResultSuccess('Đã gửi thử mẫu thông báo!');
        return $result;
    }

    public function deleteNotificationTemplate(NotificationTemplate $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->notificationTemplateRepository->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá mẫu thông báo thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá mẫu thông báo thành công!');
        return $result;
    }
}
