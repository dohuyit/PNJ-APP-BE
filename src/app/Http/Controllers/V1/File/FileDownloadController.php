<?php

namespace App\Http\Controllers\V1\File;

use App\Helpers\Signature;
use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Services\V1\File\FileDownloadService;
use App\Services\V1\File\FileUploadService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FileDownloadController extends Controller
{
    private UserService $userService;
    protected FileUploadService $fileUploadService;
    protected FileDownloadService $fileDownloadService;

    public function __construct(UserService         $userService,
                                FileUploadService   $fileUploadService,
                                FileDownloadService $fileDownloadService)
    {
        $this->userService = $userService;
        $this->fileUploadService = $fileUploadService;
        $this->fileDownloadService = $fileDownloadService;
    }

    public function singleDownload(Request $request)
    {
        $fileId = $request->get('id');
        $expiredAt = $request->get('expired_at');
        $userGenId = $request->get('user_gen_id');
        $sign = $request->get('sign');

        ## validate params
        if (!$fileId || !$userGenId || !$expiredAt || !$sign) {
            return 'Liên kết không hợp lệ';
        }
        ## validate signature
        $secretKey = env('APP_KEY');
        $dataSign = [
            'id' => $fileId,
            'expired_at' => $expiredAt,
            'user_gen_id' => $userGenId,
        ];
        $isValid = Signature::verifyAuthSignature(clientSignature: $sign, dataSign: $dataSign, secretKey: $secretKey);
        if (!$isValid) {
            return 'Liên kết không hợp lệ';
        }

        ## validate expiry time
        $exp = Carbon::createFromTimestamp($expiredAt, config('app.timezone'));
        if ($exp->lessThan(Carbon::now())) {
            return 'Liên kết đã hết hạn';
        }

        $result = $this->fileDownloadService->singleDownload( fileId: $fileId);
        if (!$result->isSuccess()) {
            return $result->getMessage();
        }
        $data = $result->getData();
        $fullPath = $data['full_path'];
        $originalName = $data['original_name'] ?? null;

        return Storage::download($fullPath, $originalName);
    }

}
