<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Services\V1\Commerce\MediaService;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    protected MediaService $mediaService;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    public function getMediaList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:100',
            'query' => 'nullable|string|max:200',
            'folder' => 'nullable|string|max:100',
            'kind' => 'nullable|string|max:50',
        ]);
        $page = (int) ($params['page'] ?? 1);
        $limit = (int) ($params['limit'] ?? 24);
        $filter = array_intersect_key($params, array_flip(['query', 'folder', 'kind']));
        $result = $this->mediaService->getMediaList($page, $limit, $filter);
        return $this->responseSuccess($result->getResult());
    }

    public function getFolderList()
    {
        $result = $this->mediaService->getFolderList();
        return $this->responseSuccess(['items' => $result->items]);
    }

    public function deleteMedia(string $_id)
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return $this->responseFail(message: 'ID không hợp lệ');
        }
        $result = $this->mediaService->deleteMedia(BaseTransformer::normalizeId($_id));
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }
}
