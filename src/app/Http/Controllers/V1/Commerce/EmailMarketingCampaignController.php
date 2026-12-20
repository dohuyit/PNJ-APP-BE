<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\EmailMarketingCampaign;
use App\Repositories\EmailMarketingCampaignRepositoryInterface;
use App\Services\V1\Commerce\EmailMarketingCampaignService;
use App\Transformer\BaseTransformer;
use App\Transformer\EmailMarketingCampaignRepositoryTransformer;
use Illuminate\Http\Request;

class EmailMarketingCampaignController extends Controller
{
    protected EmailMarketingCampaignService $service;
    protected EmailMarketingCampaignRepositoryInterface $repo;

    public function __construct(EmailMarketingCampaignService $service, EmailMarketingCampaignRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getEmailMarketingCampaignList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->service->getEmailMarketingCampaignList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getEmailMarketingCampaignStatusCount(Request $request)
    {
        $counts = $this->repo->getEmailMarketingCampaignStatusCount($request->only('query'));
        return $this->responseSuccess($counts);
    }

    public function getEmailMarketingCampaignFilter(Request $request)
    {
        $items = $this->repo->getEmailMarketingCampaignFilter($request->only('query'));
        return $this->responseSuccess(['items' => EmailMarketingCampaignRepositoryTransformer::getList($items)]);
    }

    public function getEmailMarketingCampaignKpi(Request $request)
    {
        // TODO: business logic — real KPI aggregation across all campaigns.
        $counts = $this->repo->getEmailMarketingCampaignStatusCount([]);
        return $this->responseSuccess(['status_count' => $counts]);
    }

    public function getEmailMarketingCampaignDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        return $this->responseSuccess(['campaign' => EmailMarketingCampaignRepositoryTransformer::convertDetail($e)]);
    }

    public function getEmailMarketingCampaignReport(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        // TODO: business logic — aggregate per-recipient send events into a report.
        return $this->responseSuccess(['report' => $e->getStats()]);
    }

    public function getEmailMarketingCampaignSends(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        // TODO: business logic — list per-recipient send log rows (needs a send-log collection).
        return $this->responseSuccess([
            'items' => [],
            'meta' => ['page' => 1, 'perPage' => 20, 'total' => 0, 'totalPage' => 0],
        ]);
    }

    public function createEmailMarketingCampaign(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:300',
            'subject' => 'nullable|string|max:300',
            'preheader' => 'nullable|string|max:500',
            'scheduled_at' => 'nullable|integer',
            'status' => 'nullable|string|max:50',
            'template_id' => 'nullable|string|max:50',
            'audience_id' => 'nullable|string|max:50',
            'stats' => 'nullable|array',
        ]);
        $result = $this->service->createEmailMarketingCampaign($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateEmailMarketingCampaign(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $data = $request->validate([
            'name' => 'nullable|string|max:300',
            'subject' => 'nullable|string|max:300',
            'preheader' => 'nullable|string|max:500',
            'scheduled_at' => 'nullable|integer',
            'status' => 'nullable|string|max:50',
            'template_id' => 'nullable|string|max:50',
            'audience_id' => 'nullable|string|max:50',
            'stats' => 'nullable|array',
        ]);
        $result = $this->service->updateEmailMarketingCampaign($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function previewEmailMarketingCampaign(Request $request)
    {
        $data = $request->validate([
            'template_id' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:300',
            'preheader' => 'nullable|string|max:500',
            'html' => 'nullable|string',
        ]);
        // TODO: business logic — render preview HTML with sample merge vars.
        return $this->responseSuccess(['preview' => $data]);
    }

    public function validateEmailMarketingCampaign(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        // TODO: business logic — lint HTML, check required fields, audience size, etc.
        return $this->responseSuccess(['ok' => true, 'errors' => []]);
    }

    public function testSendEmailMarketingCampaign(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $data = $request->validate([
            'emails' => 'required|array|min:1',
            'emails.*' => 'email',
        ]);
        $result = $this->service->testSendCampaign($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function sendEmailMarketingCampaign(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $result = $this->service->sendCampaign($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: 'Đã kích hoạt gửi chiến dịch.');
    }

    public function scheduleEmailMarketingCampaign(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $data = $request->validate(['scheduled_at' => 'required|integer']);
        $result = $this->service->scheduleCampaign($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function unscheduleEmailMarketingCampaign(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $result = $this->service->unscheduleCampaign($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function pauseEmailMarketingCampaign(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $result = $this->service->changeStatus($e, EmailMarketingCampaign::STATUS_PAUSED);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: 'Đã tạm dừng chiến dịch.');
    }

    public function resumeEmailMarketingCampaign(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $result = $this->service->changeStatus($e, EmailMarketingCampaign::STATUS_SENDING);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: 'Đã tiếp tục chiến dịch.');
    }

    public function stopEmailMarketingCampaign(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $result = $this->service->changeStatus($e, EmailMarketingCampaign::STATUS_STOPPED);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: 'Đã dừng chiến dịch.');
    }

    public function retryEmailMarketingCampaign(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        // TODO: business logic — re-queue failed recipients only.
        $result = $this->service->changeStatus($e, EmailMarketingCampaign::STATUS_SENDING);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: 'Đã thử gửi lại.');
    }

    public function toDraftEmailMarketingCampaign(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $result = $this->service->changeStatus($e, EmailMarketingCampaign::STATUS_DRAFT);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: 'Đã chuyển về nháp.');
    }

    public function duplicateEmailMarketingCampaign(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $result = $this->service->duplicateCampaign($e);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function deleteEmailMarketingCampaign(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $result = $this->service->deleteEmailMarketingCampaign($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?EmailMarketingCampaign
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
