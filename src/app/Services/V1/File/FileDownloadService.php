<?php

namespace App\Services\V1\File;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Models\File;
use App\Repositories\FileRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileDownloadService
{
    protected FileRepositoryInterface $fileRepository;

    public function __construct(FileRepositoryInterface $fileRepository)
    {
        $this->fileRepository = $fileRepository;
    }

    public function singleDownload( string $fileId): DataAggregate
    {
        $result = new DataAggregate();

        ## check file exist
        $file = $this->fileRepository->getByConditions(conditions: ['_id' => $fileId]);
        if (!$file) {
            $result->setResultError(message: 'File không tồn tại');
            return $result;
        }

        ## todo: check permission can view

        ##
        $data = $file->only(['full_path', 'extension', 'original_name']);
        $result->setResultSuccess($data);
        return $result;
    }

}
