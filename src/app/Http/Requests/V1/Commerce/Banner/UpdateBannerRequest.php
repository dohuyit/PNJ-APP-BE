<?php

namespace App\Http\Requests\V1\Commerce\Banner;

use App\Http\Requests\BaseFormRequest;

class UpdateBannerRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'position' => 'nullable|string|max:50',
            'title' => 'nullable|string|max:300',
            'image_desktop_file_id' => 'nullable|string',
            'image_mobile_file_id' => 'nullable|string',
            'link_url' => 'nullable|string|max:500',
            'target_ids' => 'nullable|array',
            'region_codes' => 'nullable|array',
            'sort' => 'nullable|integer',
            'start_at' => 'nullable|integer',
            'end_at' => 'nullable|integer',
            'status' => 'nullable|string',
        ];
    }
}
