<?php

namespace App\Http\Requests\V1\Commerce\EcardCategory;

use App\Http\Requests\BaseFormRequest;

class UpdateEcardCategoryRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'code' => 'nullable|string|max:100',
            'name' => 'nullable|string|max:300',
            'sort' => 'nullable|integer',
            'active_from' => 'nullable|integer',
            'active_to' => 'nullable|integer',
            'status' => 'nullable|string|max:50',
        ];
    }
}
