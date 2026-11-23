<?php

namespace App\Http\Requests\V1\Common;

use App\Helpers\SortOrderHelper;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

/**
 * Lên / xuống 1 bậc trong danh sách sắp theo order (lộ trình, chủ đề, tài liệu, video...)
 */
class MoveSortOrderRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'direction' => ['required', Rule::in([SortOrderHelper::DIRECTION_UP, SortOrderHelper::DIRECTION_DOWN])],
        ];
    }

    public function messages(): array
    {
        return [
            'direction.required' => 'Thiếu hướng di chuyển',
            'direction.in' => 'Hướng di chuyển không hợp lệ.',
        ];
    }
}
