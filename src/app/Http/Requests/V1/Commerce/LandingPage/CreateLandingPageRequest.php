<?php

namespace App\Http\Requests\V1\Commerce\LandingPage;

use App\Http\Requests\BaseFormRequest;

class CreateLandingPageRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'slug'          => 'required|string|max:300',
            'title'         => 'required|string|max:300',
            'blocks'        => 'nullable|array',
            'product_query' => 'nullable|array',
            'seo'           => 'nullable|array',
            'start_at'      => 'nullable|integer',
            'end_at'        => 'nullable|integer',
            'status'        => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'slug.required' => 'Slug là bắt buộc',
            'title.required' => 'Tiêu đề là bắt buộc',
        ];
    }
}
