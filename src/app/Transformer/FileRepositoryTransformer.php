<?php

namespace App\Transformer;

use App\Helpers\Signature;
use App\Models\File;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class FileRepositoryTransformer
{

    /** Danh sách file đính kèm (dùng cho màn chi tiết của các module khác). */
    public static function convertList(Collection $items): array
    {
        $r = [];
        foreach ($items as $item) {
            $r[] = self::convertDetail($item);
        }
        return $r;
    }

    /** Dùng khi chỉ có array / BSONDocument (ví dụ: kết quả aggregation $lookup từ collection `files`). */
    public static function convertRaw(mixed $raw): ?array
    {
        if (empty($raw)) return null;
        $arr = is_array($raw) ? $raw : (array) $raw;
        if (empty($arr['_id'])) return null;
        $file = new File();
        $file->forceFill($arr);
        $file->_id = (string) $arr['_id'];
        return self::convertDetail($file);
    }

    public static function convertDetail(File $item): array
    {
        $secretKey = env('APP_KEY');
        $id = (string)$item->id;
        ## landing (guest) không có Auth → dùng mã cố định "landing" để URL không rỗng field, verify vẫn khớp vì cùng data tính sign.
        $userGenId = Auth::id() ? (string) Auth::id() : 'landing';
        $dataSign = [
            'id' => $id,
            'expired_at' => Carbon::now()->addDay()->getTimestamp(),
            'user_gen_id' => $userGenId,
        ];
        $signature = Signature::generateAuthSignature(data: $dataSign, secretKey: $secretKey);
        $dataSign['sign'] = $signature;
        $temp = [
            'id' => $id,
            'uploader_id' => $item->uploader_id,
            'original_name' => $item->original_name,
            'size' => $item->size,
            'extension' => $item->extension,
            'url' => route('file.download', $dataSign),
            'src' => route('file.preview', $dataSign),
            'created_at' => $item->created_at,
        ];
        return $temp;
    }

    public static function getFileList($items): array
    {
        $r = [];
        foreach ($items as $item) {
            $r[] = [
                'id' => BaseTransformer::convertIdToString($item->_id ?? null),
                'uploader_id' => BaseTransformer::convertIdToString($item->uploader_id ?? null),
                'status' => $item->status ?? null,
                'original_name' => $item->original_name ?? null,
                'mime_type' => $item->mime_type ?? null,
                'size' => $item->size ?? null,
                'extension' => $item->extension ?? null,
                'folder_level_1' => $item->folder_level_1 ?? null,
                'folder_level_2' => $item->folder_level_2 ?? null,
                'folder_level_3' => $item->folder_level_3 ?? null,
                'full_path' => $item->full_path ?? null,
                'source' => $item->source ?? null,
                'collection' => $item->collection ?? null,
                'ref_id' => BaseTransformer::convertIdToString($item->ref_id ?? null),
                'is_star' => $item->is_star ?? null,
                'service_code' => $item->service_code ?? null,
                'media_type' => $item->media_type ?? null,
                'width' => $item->width ?? null,
                'height' => $item->height ?? null,
                'alt_text' => $item->alt_text ?? null,
                'caption' => $item->caption ?? null,
                'title' => $item->title ?? null,
                'used_in' => $item->used_in ?? [],
                'created_at' => $item->created_at ?? null,
                'updated_at' => $item->updated_at ?? null,
            ];
        }
        return $r;
    }
}
