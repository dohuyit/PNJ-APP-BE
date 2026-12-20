<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Repositories\ActivityLogRepositoryInterface;
use App\Services\V1\Commerce\ActivityLogService;
use App\Transformer\ActivityLogRepositoryTransformer;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    protected ActivityLogService $service;
    protected ActivityLogRepositoryInterface $repo;

    public function __construct(ActivityLogService $service, ActivityLogRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getActivityLogList(Request $request)
    {
        $params = $request->validate([
            'page'         => 'nullable|integer|min:1',
            'limit'        => 'nullable|integer|min:1|max:200',
            'query'        => 'nullable|string|max:200',
            'action'       => 'nullable|string|max:50',
            'subject_type' => 'nullable|string|max:50',
            'subject_id'   => 'nullable|string|max:50',
            'admin_id'     => 'nullable|string',
            'from'         => 'nullable|integer',
            'to'           => 'nullable|integer',
        ]);
        $result = $this->service->getActivityLogList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getActivityLogFilter(Request $request)
    {
        $items = $this->repo->getActivityLogFilter($request->only('query'));
        return $this->responseSuccess(['items' => ActivityLogRepositoryTransformer::getList($items)]);
    }

    public function getActivityLogDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Nhật ký hoạt động không tồn tại', statusCode: 404);
        return $this->responseSuccess(['activity_log' => ActivityLogRepositoryTransformer::convertDetail($e)]);
    }

    private function getById(string $_id): ?ActivityLog
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
