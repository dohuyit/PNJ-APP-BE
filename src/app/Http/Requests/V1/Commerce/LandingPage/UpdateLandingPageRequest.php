<?php

namespace App\Http\Requests\V1\Commerce\LandingPage;

use App\Http\Requests\BaseFormRequest;

class UpdateLandingPageRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'slug'          => 'nullable|string|max:300',
            'title'         => 'nullable|string|max:300',
            'blocks'        => 'nullable|array',
            'product_query' => 'nullable|array',
            'seo'           => 'nullable|array',
            'start_at'      => 'nullable|integer',
            'end_at'        => 'nullable|integer',
            'status'        => 'nullable|string|max:50',
        ];
    }
}
