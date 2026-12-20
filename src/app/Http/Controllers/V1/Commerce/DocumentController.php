<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\Document\CreateDocumentRequest;
use App\Http\Requests\V1\Commerce\Document\UpdateDocumentRequest;
use App\Models\Document;
use App\Repositories\DocumentRepositoryInterface;
use App\Services\V1\Commerce\DocumentService;
use App\Transformer\BaseTransformer;
use App\Transformer\DocumentRepositoryTransformer;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    protected DocumentService $documentService;
    protected DocumentRepositoryInterface $documentRepository;

    public function __construct(DocumentService $documentService, DocumentRepositoryInterface $documentRepository)
    {
        $this->documentService = $documentService;
        $this->documentRepository = $documentRepository;
    }

    public function getDocumentList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
            'group' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
            'year' => 'nullable|integer',
        ]);
        $result = $this->documentService->getDocumentList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getDocumentFilter(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
            'group' => 'nullable|string|max:50',
        ]);
        $result = $this->documentService->getDocumentFilter($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getDocumentDetail(string $_id)
    {
        $d = $this->getDocumentById($_id);
        if (!$d) {
            return $this->responseFail(message: 'Tài liệu không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['document' => DocumentRepositoryTransformer::convertDetail($d)]);
    }

    public function createDocument(CreateDocumentRequest $request)
    {
        $data = $request->validated();
        $result = $this->documentService->createDocument($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateDocument(string $_id, UpdateDocumentRequest $request)
    {
        $d = $this->getDocumentById($_id);
        if (!$d) {
            return $this->responseFail(message: 'Tài liệu không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
        $result = $this->documentService->updateDocument($d, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteDocument(string $_id)
    {
        $d = $this->getDocumentById($_id);
        if (!$d) {
            return $this->responseFail(message: 'Tài liệu không tồn tại', statusCode: 404);
        }
        $result = $this->documentService->deleteDocument($d);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getDocumentById(string $_id): ?Document
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->documentRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
