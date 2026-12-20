<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\EmailMarketingUnsubscribe;
use App\Repositories\EmailMarketingUnsubscribeRepositoryInterface;
use App\Transformer\EmailMarketingUnsubscribeRepositoryTransformer;
use Carbon\Carbon;

class EmailMarketingUnsubscribeService
{
    protected EmailMarketingUnsubscribeRepositoryInterface $repo;

    public function __construct(EmailMarketingUnsubscribeRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getEmailMarketingUnsubscribeList(array $params): ListAggregate
    {
        $items = $this->repo->getEmailMarketingUnsubscribeList($params);
        $data = EmailMarketingUnsubscribeRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 20));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function createEmailMarketingUnsubscribe(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $payload = [
            'email' => $data['email'],
            'reason' => $data['reason'] ?? null,
            'unsubscribed_at' => Carbon::now()->getTimestamp(),
        ];
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm vào danh sách hủy đăng ký thất bại');
            return $result;
        }
        $result->setResultSuccess(['unsubscribe' => EmailMarketingUnsubscribeRepositoryTransformer::convertDetail($e)], 'Thêm vào danh sách hủy đăng ký thành công!');
        return $result;
    }

    public function restoreEmailMarketingUnsubscribe(array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $emails = (array) ($data['emails'] ?? []);
        if (empty($emails) && !empty($data['email'])) $emails = [$data['email']];
        if (empty($emails)) {
            $result->setMessage('Danh sách email không hợp lệ');
            return $result;
        }
        $this->repo->deleteByConditions(['email' => ['$in' => $emails]]);
        $result->setResultSuccess('Đã khôi phục các email đã chọn.');
        return $result;
    }
}
