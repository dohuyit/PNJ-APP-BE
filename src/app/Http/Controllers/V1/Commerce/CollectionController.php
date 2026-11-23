<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\ProductCollection;
use App\Repositories\CollectionRepositoryInterface;
use App\Services\V1\Commerce\CollectionService;
use App\Transformer\BaseTransformer;
use App\Transformer\CollectionRepositoryTransformer;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    protected CollectionService $collectionService;
    protected CollectionRepositoryInterface $collectionRepository;

    public function __construct(CollectionService $collectionService, CollectionRepositoryInterface $collectionRepository)
    {
        $this->collectionService = $collectionService;
        $this->collectionRepository = $collectionRepository;
    }

    public function getCollectionList(Request $request)
    {
        $params = $request->only('page', 'limit', 'query', 'status', 'brand_id', 'is_wedding');
        $result = $this->collectionService->getCollectionList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getCollectionDetail(string $_id)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'BST không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['collection' => CollectionRepositoryTransformer::convertDetail($c)]);
    }

    public function createCollection(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'brand_id' => 'nullable|string',
            'description' => 'nullable|string',
            'cover_file_id' => 'nullable|string',
            'banner_file_ids' => 'nullable|array',
            'launch_date' => 'nullable|integer',
            'is_wedding' => 'nullable|boolean',
            'is_new_badge' => 'nullable|boolean',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|in:draft,active,inactive',
            'seo' => 'nullable|array',
        ]);
        $result = $this->collectionService->createCollection($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateCollection(string $_id, Request $request)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'BST không tồn tại', statusCode: 404);
        }
        $result = $this->collectionService->updateCollection($c, $request->all());
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteCollection(string $_id)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'BST không tồn tại', statusCode: 404);
        }
        $result = $this->collectionService->deleteCollection($c);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?ProductCollection
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->collectionRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
