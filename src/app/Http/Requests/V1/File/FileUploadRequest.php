<?php

namespace App\Http\Requests\V1\File;

use App\Helpers\ErrorHelper;
use App\Helpers\ResponseHelper;
use App\Http\Requests\BaseFormRequest;
use App\Models\File;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class FileUploadRequest extends BaseFormRequest
{
    /** Determine if the user is authorized to make this request. */
    public function authorize(): bool
    {
        return true;
    }

    /** Get the validation rules that apply to the request. */
    public function rules(): array
    {
        $mimetypes = [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/svg+xml',
            'image/webp',
            'image/tiff',
            'image/bmp',
            'image/x-icon',

            'application/pdf',
            'text/plain',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/pdf',
            'text/plain',
            'application/zip',
            'application/vnd.rar',
            'application/x-7z-compressed',
            'application/gzip',
            'application/vnd.ms-excel',

        ];

        $mimetypes = implode(',', $mimetypes);

        $maxSize = 10240; // 10 MB
        return [
            'file' => ['required', 'file', "max:$maxSize", "mimetypes:$mimetypes"],
            'source' => ['required', 'string', 'in:' . implode(',', array_keys(File::getAllSource()))],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'File là bắt buộc.',
            'file.file' => 'File tải lên không hợp lệ.',
            'file.max' => 'File tải lên vượt quá kích thước tối đa 10MB.',
            'file.mimetypes' => 'Định dạng file tải lên không hợp lệ.'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->getMessageBag()->toArray();
        $res = ResponseHelper::responseFail(ErrorHelper::FAILED, message: reset($errors)[0]);
        throw (new HttpResponseException($res));
    }
}
