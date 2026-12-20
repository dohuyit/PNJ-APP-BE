<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Repositories\FileRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;

class EmailMarketingAssetService
{
    public const SOURCE = 'email_marketing';

    protected FileRepositoryInterface $fileRepo;

    public function __construct(FileRepositoryInterface $fileRepo)
    {
        $this->fileRepo = $fileRepo;
    }

    public function listAssets(array $params): ListAggregate
    {
        $items = $this->fileRepo->getMultiByConditions(['source' => self::SOURCE]);
        $data = $items->map(fn($f) => [
            'id' => (string) ($f->_id ?? ''),
            'original_name' => $f->original_name ?? null,
            'mime_type' => $f->mime_type ?? null,
            'size' => (int) ($f->size ?? 0),
            'full_path' => $f->full_path ?? null,
            'created_at' => isset($f->created_at) ? (int) $f->created_at : null,
        ])->toArray();
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 50));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function uploadAsset(?UploadedFile $file): DataAggregate
    {
        $result = new DataAggregate();
        if (!$file) {
            $result->setResultError(message: 'Không tìm thấy tệp tải lên');
            return $result;
        }
        $now = Carbon::now()->getTimestamp();
        // TODO: wire storage driver (S3 / local disk) — move file, generate full_path.
        $created = $this->fileRepo->create([
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'extension' => $file->getClientOriginalExtension(),
            'source' => self::SOURCE,
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$created) {
            $result->setResultError(message: 'Tải tệp lên thất bại');
            return $result;
        }
        $result->setResultSuccess([
            'asset' => [
                'id' => (string) ($created->_id ?? ''),
                'original_name' => $created->original_name,
                'mime_type' => $created->mime_type,
                'size' => (int) ($created->size ?? 0),
                'full_path' => $created->full_path ?? null,
            ],
        ], 'Tải tệp lên thành công!');
        return $result;
    }

    public function deleteAsset(string $_id): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->fileRepo->deleteByConditions(['_id' => $_id, 'source' => self::SOURCE]);
        if (!$ok) {
            $result->setMessage('Xoá tệp thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá tệp thành công!');
        return $result;
    }
}
