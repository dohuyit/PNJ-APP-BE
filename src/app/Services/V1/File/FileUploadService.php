<?php

namespace App\Services\V1\File;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Models\File;
use App\Repositories\FileRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\FileRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    protected FileRepositoryInterface $fileRepository;

    public function __construct(FileRepositoryInterface $fileRepository)
    {
        $this->fileRepository = $fileRepository;
    }

    public function singleUpload(UploadedFile $file, string $source, string $folder): DataAggregate
    {
        $result = new DataAggregate();

        ## validate source valid
        $allowedSource = array_keys(File::getAllSource());
        if (!in_array($source, $allowedSource)) {
            $result->setResultError(message: 'Source không hợp lệ');
            return $result;
        }

        ## validate folder
        $folder = trim($folder, '/');
        $splitFolder = explode('/', $folder);
        if (count($splitFolder) > 3) {
            $result->setResultError(message: 'Thư mục không được phép vượt quá 3 cấp');
            return $result;
        }
        ## process file
        $extension = $file->extension();
        $originalName = $file->getClientOriginalName();
        $hashedName = Str::random(32) . '.' . $extension;
        $fullPath = "/$folder/$hashedName";

        $now = Carbon::now()->getTimestamp();
        $info = [
            'uploader_id' => BaseTransformer::normalizeId(Auth::id()),
            'status' => File::STATUS_PENDING,
            'original_name' => $originalName,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'extension' => $extension,
            'folder_level_1' => $splitFolder[0] ?? null,
            'folder_level_2' => $splitFolder[1] ?? null,
            'folder_level_3' => $splitFolder[2] ?? null,
            'full_path' => $fullPath,
            'source' => $source,
            'collection' => $source,
            'service_code' => File::SERVICE_CODE_LANDING,
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $dbFile = $this->fileRepository->create($info);
        if (!$dbFile) {
            $result->setResultError(message: 'Lỗi lưu trữ dữ liệu vào Database');
            return $result;
        }
        $filePath = Storage::putFileAs($folder, $file, $hashedName);

        ## update store result db
        $conds = ['_id' => $dbFile->getId()];
        if ($filePath) {
            $ok = $this->fileRepository->updateByConditions(conditions: $conds, dataUpdate: ['status' => File::STATUS_SUCCESS]);
        } else {
            $ok = $this->fileRepository->updateByConditions(conditions: $conds, dataUpdate: ['status' => File::STATUS_ERROR]);
        }
        if (!$ok) {
            Log::error('[FileUploadService@singleUpload] fail to update status to DB', [$conds]);
        }
        $data = FileRepositoryTransformer::convertDetail($dbFile);
        $result->setResultSuccess($data);
        return $result;
    }

}
