<?php

namespace App\Http\Controllers\V1\File;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\File\FileUploadRequest;
use App\Models\File;
use App\Services\V1\File\FileUploadService;

class FileUploadController extends Controller
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    public function singleUpload(FileUploadRequest $request)
    {
        $file = $request->file('file');
        $source = $request->get('source');

        $sourceFolders = File::getAllSourceFolder();
        if (!isset($sourceFolders[$source])) {
            return $this->responseFail(message: 'Source không hợp lệ');
        }

        $folder = $sourceFolders[$source];
        $result = $this->fileUploadService->singleUpload(file: $file, source: $source, folder: $folder);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: 'Tải file lên thành công');
    }
}
