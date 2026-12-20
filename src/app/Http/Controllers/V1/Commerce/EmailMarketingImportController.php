<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\EmailMarketingImport;
use App\Repositories\EmailMarketingImportRepositoryInterface;
use App\Services\V1\Commerce\EmailMarketingImportService;
use App\Transformer\BaseTransformer;
use App\Transformer\EmailMarketingImportRepositoryTransformer;
use Illuminate\Http\Request;

class EmailMarketingImportController extends Controller
{
    protected EmailMarketingImportService $service;
    protected EmailMarketingImportRepositoryInterface $repo;

    public function __construct(EmailMarketingImportService $service, EmailMarketingImportRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function createEmailMarketingImport(Request $request)
    {
        $data = $request->validate([
            'type' => 'nullable|string|max:50',
            'file_id' => 'nullable|string|max:50',
            'total' => 'nullable|integer',
        ]);
        $result = $this->service->createEmailMarketingImport($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateEmailMarketingImport(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Lệnh nhập không tồn tại', statusCode: 404);
        $data = $request->validate([
            'type' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
            'file_id' => 'nullable|string|max:50',
            'total' => 'nullable|integer',
            'processed' => 'nullable|integer',
            'failed' => 'nullable|integer',
        ]);
        $result = $this->service->updateEmailMarketingImport($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function getRejectedCsv(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Lệnh nhập không tồn tại', statusCode: 404);
        // TODO: wire storage — stream rejected-rows CSV from attached file/job output.
        return response('email,reason' . PHP_EOL, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="rejected-' . (string) $e->_id . '.csv"',
        ]);
    }

    public function getTemplateXlsx()
    {
        // TODO: wire storage — serve a pre-built XLSX template from disk/S3.
        return $this->responseSuccess(['message' => 'Template XLSX chưa cấu hình. Dùng CSV tạm thời.']);
    }

    public function getTemplateCsv()
    {
        return response('email,first_name,last_name,tags' . PHP_EOL, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="email-import-template.csv"',
        ]);
    }

    private function getById(string $_id): ?EmailMarketingImport
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
