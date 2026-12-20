<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\EInvoice;
use App\Repositories\EInvoiceRepositoryInterface;
use App\Services\V1\Commerce\EInvoiceService;
use App\Transformer\BaseTransformer;
use App\Transformer\EInvoiceRepositoryTransformer;
use Illuminate\Http\Request;

class EInvoiceController extends Controller
{
    protected EInvoiceService $service;
    protected EInvoiceRepositoryInterface $repo;

    public function __construct(EInvoiceService $service, EInvoiceRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getEInvoiceList(Request $request)
    {
        $params = $request->validate([
            'page'       => 'nullable|integer|min:1',
            'limit'      => 'nullable|integer|min:1|max:200',
            'query'      => 'nullable|string|max:200',
            'status'     => 'nullable|string|max:50',
            'provider'   => 'nullable|string|max:50',
            'buyer_type' => 'nullable|string|max:50',
            'order_id'   => 'nullable|string',
        ]);
        $result = $this->service->getEInvoiceList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getEInvoiceStatusCount(Request $request)
    {
        $counts = $this->repo->getEInvoiceStatusCount($request->only('query'));
        return $this->responseSuccess($counts);
    }

    public function getEInvoiceFilter(Request $request)
    {
        $items = $this->repo->getEInvoiceFilter($request->only('query'));
        return $this->responseSuccess(['items' => EInvoiceRepositoryTransformer::getList($items)]);
    }

    public function getEInvoiceDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Hoá đơn điện tử không tồn tại', statusCode: 404);
        return $this->responseSuccess(['e_invoice' => EInvoiceRepositoryTransformer::convertDetail($e)]);
    }

    public function createEInvoice(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'nullable|string',
            'customer_id' => 'nullable|string',
            'invoice_no' => 'nullable|string|max:50',
            'series' => 'nullable|string|max:50',
            'issued_at' => 'nullable|integer',
            'buyer_type' => 'nullable|string|in:' . EInvoice::BUYER_PERSONAL . ',' . EInvoice::BUYER_COMPANY,
            'company_name' => 'nullable|string|max:300',
            'tax_code' => 'nullable|string|max:50',
            'total' => 'nullable|integer|min:0',
            'vat_amount' => 'nullable|integer|min:0',
            'pdf_file_id' => 'nullable|string',
            'xml_file_id' => 'nullable|string',
            'provider' => 'nullable|string|in:' . EInvoice::PROVIDER_MISA . ',' . EInvoice::PROVIDER_VIETTEL . ',' . EInvoice::PROVIDER_VNPT,
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->service->createEInvoice($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateEInvoice(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Hoá đơn điện tử không tồn tại', statusCode: 404);
        $data = $request->validate([
            'order_id' => 'nullable|string',
            'customer_id' => 'nullable|string',
            'invoice_no' => 'nullable|string|max:50',
            'series' => 'nullable|string|max:50',
            'issued_at' => 'nullable|integer',
            'buyer_type' => 'nullable|string|in:' . EInvoice::BUYER_PERSONAL . ',' . EInvoice::BUYER_COMPANY,
            'company_name' => 'nullable|string|max:300',
            'tax_code' => 'nullable|string|max:50',
            'total' => 'nullable|integer|min:0',
            'vat_amount' => 'nullable|integer|min:0',
            'pdf_file_id' => 'nullable|string',
            'xml_file_id' => 'nullable|string',
            'provider' => 'nullable|string|in:' . EInvoice::PROVIDER_MISA . ',' . EInvoice::PROVIDER_VIETTEL . ',' . EInvoice::PROVIDER_VNPT,
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->service->updateEInvoice($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function issueEInvoice(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Hoá đơn điện tử không tồn tại', statusCode: 404);
        $result = $this->service->issue($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function cancelEInvoice(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Hoá đơn điện tử không tồn tại', statusCode: 404);
        $data = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);
        $result = $this->service->cancel($e, $data['reason'] ?? null);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function resendEInvoice(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Hoá đơn điện tử không tồn tại', statusCode: 404);
        $data = $request->validate([
            'email' => 'nullable|email|max:200',
        ]);
        $result = $this->service->resend($e, $data['email'] ?? null);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?EInvoice
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
