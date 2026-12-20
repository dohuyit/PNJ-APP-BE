<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Services\V1\Commerce\EmailMarketingAssetService;
use Illuminate\Http\Request;

class EmailMarketingAssetController extends Controller
{
    protected EmailMarketingAssetService $service;

    public function __construct(EmailMarketingAssetService $service)
    {
        $this->service = $service;
    }

    public function listAssets(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
        ]);
        $result = $this->service->listAssets($params);
        return $this->responseSuccess($result->getResult());
    }

    public function uploadAsset(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
        ]);
        $result = $this->service->uploadAsset($request->file('file'));
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function deleteAsset(string $_id)
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return $this->responseFail(message: 'Tệp không tồn tại', statusCode: 404);
        }
        $result = $this->service->deleteAsset($_id);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }
}
