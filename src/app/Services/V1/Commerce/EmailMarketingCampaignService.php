<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\EmailMarketingCampaign;
use App\Repositories\EmailMarketingCampaignRepositoryInterface;
use App\Transformer\EmailMarketingCampaignRepositoryTransformer;
use Carbon\Carbon;

class EmailMarketingCampaignService
{
    protected EmailMarketingCampaignRepositoryInterface $repo;

    public function __construct(EmailMarketingCampaignRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getEmailMarketingCampaignList(array $params): ListAggregate
    {
        $items = $this->repo->getEmailMarketingCampaignList($params);
        $data = EmailMarketingCampaignRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 20));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        $result->setStatusCount($this->repo->getEmailMarketingCampaignStatusCount($params));
        return $result;
    }

    public function createEmailMarketingCampaign(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'name' => $data['name'],
            'subject' => $data['subject'] ?? null,
            'preheader' => $data['preheader'] ?? null,
            'scheduled_at' => isset($data['scheduled_at']) ? (int) $data['scheduled_at'] : null,
            'status' => $data['status'] ?? EmailMarketingCampaign::STATUS_DRAFT,
            'template_id' => $data['template_id'] ?? null,
            'audience_id' => $data['audience_id'] ?? null,
            'stats' => (array) ($data['stats'] ?? []),
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới chiến dịch email thất bại');
            return $result;
        }
        $result->setResultSuccess(['campaign' => EmailMarketingCampaignRepositoryTransformer::convertDetail($e)], 'Thêm mới chiến dịch email thành công!');
        return $result;
    }

    public function updateEmailMarketingCampaign(EmailMarketingCampaign $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'subject', 'preheader', 'status', 'template_id', 'audience_id'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = $data[$col];
        }
        if (array_key_exists('scheduled_at', $data)) {
            $updateData['scheduled_at'] = isset($data['scheduled_at']) ? (int) $data['scheduled_at'] : null;
        }
        if (array_key_exists('stats', $data)) {
            $updateData['stats'] = (array) $data['stats'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->repo->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật chiến dịch email thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật chiến dịch email thành công!');
        return $result;
    }

    public function changeStatus(EmailMarketingCampaign $e, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!$status) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $ok = $this->repo->updateByConditions(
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

    public function sendCampaign(EmailMarketingCampaign $e): ErrorCodeAggregate
    {
        // TODO: wire ESP (SendGrid / Mailgun / SES) — enqueue a send job for audience_id.
        return $this->changeStatus($e, EmailMarketingCampaign::STATUS_SENDING);
    }

    public function testSendCampaign(EmailMarketingCampaign $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        // TODO: wire ESP — send $e rendered HTML to $data['emails']
        $result->setResultSuccess('Đã gửi email test.');
        return $result;
    }

    public function scheduleCampaign(EmailMarketingCampaign $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $when = isset($data['scheduled_at']) ? (int) $data['scheduled_at'] : null;
        if (!$when) {
            $result->setMessage('Thời gian gửi không hợp lệ');
            return $result;
        }
        $this->repo->updateByConditions(
            ['_id' => $e->getId()],
            ['scheduled_at' => $when, 'status' => EmailMarketingCampaign::STATUS_SCHEDULED, 'updated_at' => Carbon::now()->getTimestamp()]
        );
        $result->setResultSuccess('Đã lên lịch gửi chiến dịch.');
        return $result;
    }

    public function unscheduleCampaign(EmailMarketingCampaign $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $this->repo->updateByConditions(
            ['_id' => $e->getId()],
            ['scheduled_at' => null, 'status' => EmailMarketingCampaign::STATUS_DRAFT, 'updated_at' => Carbon::now()->getTimestamp()]
        );
        $result->setResultSuccess('Đã huỷ lịch gửi.');
        return $result;
    }

    public function duplicateCampaign(EmailMarketingCampaign $e): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $copy = $this->repo->create([
            'name' => ($e->getName() ?? 'Campaign') . ' (copy)',
            'subject' => $e->getSubject(),
            'preheader' => $e->getPreheader(),
            'scheduled_at' => null,
            'status' => EmailMarketingCampaign::STATUS_DRAFT,
            'template_id' => $e->getTemplateId(),
            'audience_id' => $e->getAudienceId(),
            'stats' => [],
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$copy) {
            $result->setResultError(message: 'Nhân bản chiến dịch thất bại');
            return $result;
        }
        $result->setResultSuccess(['campaign' => EmailMarketingCampaignRepositoryTransformer::convertDetail($copy)], 'Nhân bản chiến dịch thành công!');
        return $result;
    }

    public function deleteEmailMarketingCampaign(EmailMarketingCampaign $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->repo->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá chiến dịch email thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá chiến dịch email thành công!');
        return $result;
    }
}
