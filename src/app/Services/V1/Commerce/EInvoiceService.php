<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\EInvoice;
use App\Repositories\EInvoiceRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\EInvoiceRepositoryTransformer;
use Carbon\Carbon;

class EInvoiceService
{
    protected EInvoiceRepositoryInterface $repo;

    public function __construct(EInvoiceRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getEInvoiceList(array $params): ListAggregate
    {
        $items = $this->repo->getEInvoiceList($params);
        $data = EInvoiceRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        $result->setStatusCount($this->repo->getEInvoiceStatusCount($params));
        return $result;
    }

    public function createEInvoice(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'order_id' => BaseTransformer::normalizeId($data['order_id'] ?? null),
            'customer_id' => BaseTransformer::normalizeId($data['customer_id'] ?? null),
            'invoice_no' => $data['invoice_no'] ?? null,
            'series' => $data['series'] ?? null,
            'issued_at' => isset($data['issued_at']) ? (int) $data['issued_at'] : null,
            'buyer_type' => $data['buyer_type'] ?? EInvoice::BUYER_PERSONAL,
            'company_name' => $data['company_name'] ?? null,
            'tax_code' => $data['tax_code'] ?? null,
            'total' => isset($data['total']) ? (int) $data['total'] : null,
            'vat_amount' => isset($data['vat_amount']) ? (int) $data['vat_amount'] : null,
            'pdf_file_id' => BaseTransformer::normalizeId($data['pdf_file_id'] ?? null),
            'xml_file_id' => BaseTransformer::normalizeId($data['xml_file_id'] ?? null),
            'provider' => $data['provider'] ?? null,
            'status' => $data['status'] ?? 'draft',
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới hoá đơn điện tử thất bại');
            return $result;
        }
        $result->setResultSuccess(['e_invoice' => EInvoiceRepositoryTransformer::convertDetail($e)], 'Thêm mới hoá đơn điện tử thành công!');
        return $result;
    }

    public function updateEInvoice(EInvoice $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['invoice_no', 'series', 'buyer_type', 'company_name', 'tax_code', 'provider', 'status'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = $data[$col];
        }
        foreach (['order_id', 'customer_id', 'pdf_file_id', 'xml_file_id'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = BaseTransformer::normalizeId($data[$col] ?: null);
            }
        }
        foreach (['issued_at', 'total', 'vat_amount'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = (int) $data[$col];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->repo->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật hoá đơn điện tử thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật hoá đơn điện tử thành công!');
        return $result;
    }

    public function issue(EInvoice $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if ($e->getStatus() === 'issued') {
            $result->setMessage('Hoá đơn đã được phát hành');
            return $result;
        }
        // TODO: wire VAT provider (MISA / Viettel / VNPT) issue API — on success, provider returns invoice_no, series, pdf_url, xml_url
        // TODO: ledger side-effect — mark order e_invoice_issued, store file_ids
        $now = Carbon::now()->getTimestamp();
        $ok = $this->repo->updateByConditions(
            ['_id' => $e->getId()],
            ['status' => 'issued', 'issued_at' => $now, 'updated_at' => $now]
        );
        if (!$ok) {
            $result->setMessage('Phát hành hoá đơn thất bại');
            return $result;
        }
        $result->setResultSuccess('Phát hành hoá đơn thành công!');
        return $result;
    }

    public function cancel(EInvoice $e, ?string $reason): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if ($e->getStatus() === 'cancelled') {
            $result->setMessage('Hoá đơn đã được huỷ');
            return $result;
        }
        // TODO: wire VAT provider cancel API — issuer may require written cancellation notice (GDĐT Form)
        // TODO: ledger side-effect — write ActivityLog, notify accounting
        $ok = $this->repo->updateByConditions(
            ['_id' => $e->getId()],
            ['status' => 'cancelled', 'updated_at' => Carbon::now()->getTimestamp()]
        );
        if (!$ok) {
            $result->setMessage('Huỷ hoá đơn thất bại');
            return $result;
        }
        $result->setResultSuccess('Huỷ hoá đơn thành công!');
        return $result;
    }

    public function resend(EInvoice $e, ?string $email): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if ($e->getStatus() !== 'issued') {
            $result->setMessage('Chỉ có thể gửi lại hoá đơn đã phát hành');
            return $result;
        }
        // TODO: wire email provider — attach pdf_file_id content and send to $email (fallback customer email)
        $result->setResultSuccess('Gửi lại hoá đơn thành công!');
        return $result;
    }
}
