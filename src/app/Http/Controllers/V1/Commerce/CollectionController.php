<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\Collection\CreateCollectionRequest;
use App\Http\Requests\V1\Commerce\Collection\UpdateCollectionRequest;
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

    public function getCollectionFilter(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
            'brand_id' => 'nullable|string',
        ]);
        $result = $this->collectionService->getCollectionFilter($params);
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

    public function createCollection(CreateCollectionRequest $request)
    {
        $data = $request->validated();
        $result = $this->collectionService->createCollection($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateCollection(string $_id, UpdateCollectionRequest $request)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'BST không tồn tại', statusCode: 404);
        }
        $result = $this->collectionService->updateCollection($c, $request->validated());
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
