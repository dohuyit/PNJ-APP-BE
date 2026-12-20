<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\NotificationTemplate\CreateNotificationTemplateRequest;
use App\Http\Requests\V1\Commerce\NotificationTemplate\UpdateNotificationTemplateRequest;
use App\Models\NotificationTemplate;
use App\Repositories\NotificationTemplateRepositoryInterface;
use App\Services\V1\Commerce\NotificationTemplateService;
use App\Transformer\BaseTransformer;
use App\Transformer\NotificationTemplateRepositoryTransformer;
use Illuminate\Http\Request;

class NotificationTemplateController extends Controller
{
    protected NotificationTemplateService $notificationTemplateService;
    protected NotificationTemplateRepositoryInterface $notificationTemplateRepository;

    public function __construct(NotificationTemplateService $notificationTemplateService, NotificationTemplateRepositoryInterface $notificationTemplateRepository)
    {
        $this->notificationTemplateService = $notificationTemplateService;
        $this->notificationTemplateRepository = $notificationTemplateRepository;
    }

    public function getNotificationTemplateList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
            'channel' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->notificationTemplateService->getNotificationTemplateList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getNotificationTemplateFilter(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
        ]);
        $result = $this->notificationTemplateService->getNotificationTemplateFilter($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getNotificationTemplateDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Mẫu thông báo không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['notification_template' => NotificationTemplateRepositoryTransformer::convertDetail($e)]);
    }

    public function createNotificationTemplate(CreateNotificationTemplateRequest $request)
    {
        $data = $request->validated();
        $result = $this->notificationTemplateService->createNotificationTemplate($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateNotificationTemplate(string $_id, UpdateNotificationTemplateRequest $request)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Mẫu thông báo không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
        $result = $this->notificationTemplateService->updateNotificationTemplate($e, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changeNotificationTemplateStatus(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Mẫu thông báo không tồn tại', statusCode: 404);
        }
        $status = (string) $request->input('status', '');
        $result = $this->notificationTemplateService->changeStatus($e, $status);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function testSendNotificationTemplate(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Mẫu thông báo không tồn tại', statusCode: 404);
        }
        $data = $request->validate([
            'recipient' => 'nullable|string|max:200',
            'variables' => 'nullable|array',
        ]);
        $result = $this->notificationTemplateService->testSend($e, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteNotificationTemplate(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Mẫu thông báo không tồn tại', statusCode: 404);
        }
        $result = $this->notificationTemplateService->deleteNotificationTemplate($e);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?NotificationTemplate
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->notificationTemplateRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
