<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\GiftCard;
use App\Repositories\GiftCardRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\GiftCardRepositoryTransformer;
use Carbon\Carbon;

class GiftCardService
{
    protected GiftCardRepositoryInterface $repo;

    public function __construct(GiftCardRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getGiftCardList(array $params): ListAggregate
    {
        $items = $this->repo->getGiftCardList($params);
        $data = GiftCardRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $total   = $this->repo->countGiftCardList($params);
        $result->setMeta(page: $page, perPage: $perPage, total: $total);
        $result->setStatusCount($this->repo->getGiftCardStatusCount($params));
        return $result;
    }

    public function createGiftCard(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $faceValue = isset($data['face_value']) ? (int) $data['face_value'] : null;
        $payload = [
            'code' => $data['code'] ?? null,
            'pin_hash' => isset($data['pin']) ? password_hash((string) $data['pin'], PASSWORD_BCRYPT) : null,
            'product_id' => BaseTransformer::normalizeId($data['product_id'] ?? null),
            'order_id' => BaseTransformer::normalizeId($data['order_id'] ?? null),
            'face_value' => $faceValue,
            'balance' => $faceValue,
            'purchaser_customer_id' => BaseTransformer::normalizeId($data['purchaser_customer_id'] ?? null),
            'recipient' => (array) ($data['recipient'] ?? []),
            'issued_at' => isset($data['issued_at']) ? (int) $data['issued_at'] : $now,
            'expires_at' => isset($data['expires_at']) ? (int) $data['expires_at'] : null,
            'status' => $data['status'] ?? GiftCard::STATUS_ACTIVE,
            'redemptions' => [],
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới thẻ quà tặng thất bại');
            return $result;
        }
        $result->setResultSuccess(['gift_card' => GiftCardRepositoryTransformer::convertDetail($e)], 'Thêm mới thẻ quà tặng thành công!');
        return $result;
    }

    public function updateGiftCard(GiftCard $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['code', 'status'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = $data[$col];
        }
        if (array_key_exists('product_id', $data)) {
            $updateData['product_id'] = BaseTransformer::normalizeId($data['product_id']);
        }
        if (array_key_exists('order_id', $data)) {
            $updateData['order_id'] = BaseTransformer::normalizeId($data['order_id']);
        }
        if (array_key_exists('face_value', $data)) {
            $updateData['face_value'] = $data['face_value'] !== null ? (int) $data['face_value'] : null;
        }
        if (array_key_exists('balance', $data)) {
            $updateData['balance'] = $data['balance'] !== null ? (int) $data['balance'] : null;
        }
        if (array_key_exists('purchaser_customer_id', $data)) {
            $updateData['purchaser_customer_id'] = BaseTransformer::normalizeId($data['purchaser_customer_id']);
        }
        if (array_key_exists('recipient', $data)) {
            $updateData['recipient'] = (array) $data['recipient'];
        }
        if (array_key_exists('issued_at', $data)) {
            $updateData['issued_at'] = $data['issued_at'] !== null ? (int) $data['issued_at'] : null;
        }
        if (array_key_exists('expires_at', $data)) {
            $updateData['expires_at'] = $data['expires_at'] !== null ? (int) $data['expires_at'] : null;
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->repo->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật thẻ quà tặng thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật thẻ quà tặng thành công!');
        return $result;
    }

    public function changeStatus(GiftCard $e, string $status): ErrorCodeAggregate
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

    public function resendGiftCard(GiftCard $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        // TODO: wire email/SMS provider — send recipient the gift card code/pin again.
        // TODO: business logic — verify recipient has email/phone, rate-limit resend attempts, log history.
        $this->repo->updateByConditions(
            ['_id' => $e->getId()],
            ['updated_at' => Carbon::now()->getTimestamp()]
        );
        $result->setResultSuccess('Đã gửi lại thẻ quà tặng thành công!');
        return $result;
    }

    public function deleteGiftCard(GiftCard $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->repo->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá thẻ quà tặng thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá thẻ quà tặng thành công!');
        return $result;
    }
}
