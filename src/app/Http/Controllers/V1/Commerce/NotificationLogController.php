<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Repositories\NotificationLogRepositoryInterface;
use App\Services\V1\Commerce\NotificationLogService;
use App\Transformer\BaseTransformer;
use App\Transformer\NotificationLogRepositoryTransformer;
use Illuminate\Http\Request;

class NotificationLogController extends Controller
{
    protected NotificationLogService $notificationLogService;
    protected NotificationLogRepositoryInterface $notificationLogRepository;

    public function __construct(NotificationLogService $notificationLogService, NotificationLogRepositoryInterface $notificationLogRepository)
    {
        $this->notificationLogService = $notificationLogService;
        $this->notificationLogRepository = $notificationLogRepository;
    }

    public function getNotificationLogList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
            'channel' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
            'template_code' => 'nullable|string|max:100',
        ]);
        $result = $this->notificationLogService->getNotificationLogList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getNotificationLogStatusCount(Request $request)
    {
        $counts = $this->notificationLogRepository->getNotificationLogStatusCount($request->only(['query', 'channel']));
        return $this->responseSuccess($counts);
    }

    public function getNotificationLogFilter(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
        ]);
        $result = $this->notificationLogService->getNotificationLogFilter($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getNotificationLogDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Log thông báo không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['notification_log' => NotificationLogRepositoryTransformer::convertDetail($e)]);
    }

    public function resendNotificationLog(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Log thông báo không tồn tại', statusCode: 404);
        }
        $result = $this->notificationLogService->resend($e);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?NotificationLog
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->notificationLogRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
