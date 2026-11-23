<?php

namespace App\Http\Requests\V1\Setting;

use App\Http\Requests\BaseFormRequest;

/**
 * Body: { "data": { ... } } — cài đặt settings.site_meta
 */
class UpdateSiteMetaSettingRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.canonical_url' => 'nullable|url|max:200',
            'data.og_image_id' => 'nullable|string|size:24',
            'data.og_image_alt' => 'nullable|string|max:140',
            'data.og_description' => 'nullable|string|max:240',
            'data.twitter_site' => 'nullable|string|max:40',
            'data.twitter_creator' => 'nullable|string|max:40',
            'data.theme_color' => 'nullable|string|max:9',
            'data.theme_color_dark' => 'nullable|string|max:9',
            'data.alternates' => 'nullable|array',
            'data.alternates.*.hreflang' => 'required|string|max:10',
            'data.alternates.*.href' => 'required|url',
            'data.geo' => 'nullable|array',
            'data.geo.region' => 'nullable|string|max:20',
            'data.geo.placename' => 'nullable|string|max:100',
            'data.geo.lat' => 'nullable|numeric',
            'data.geo.lng' => 'nullable|numeric',
            'data.zalo_oa_id' => 'nullable|string|max:50',
            'data.linkedin_owner' => 'nullable|string|max:50',
            'data.favicon_id' => 'nullable|string|size:24',
            'data.apple_touch_icon_id' => 'nullable|string|size:24',
        ];
    }

    public function messages(): array
    {
        return [
            'data.required' => 'Dữ liệu cài đặt là bắt buộc',
            '*.url' => 'Đường dẫn không hợp lệ',
        ];
    }
}
