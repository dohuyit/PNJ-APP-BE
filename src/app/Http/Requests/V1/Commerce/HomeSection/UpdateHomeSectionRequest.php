<?php

namespace App\Http\Requests\V1\Commerce\HomeSection;

use App\Http\Requests\BaseFormRequest;

class UpdateHomeSectionRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'type'   => 'nullable|string|max:50',
            'title'  => 'nullable|string|max:300',
            'sort'   => 'nullable|integer',
            'status' => 'nullable|string|max:50',
            'config' => 'nullable|array',
        ];
    }
}
