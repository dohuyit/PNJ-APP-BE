<?php

namespace App\Http\Requests\V1\Commerce\NotificationTemplate;

use App\Http\Requests\BaseFormRequest;

class UpdateNotificationTemplateRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'code' => 'nullable|string|max:100',
            'channel' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:500',
            'body' => 'nullable|string',
            'zns_template_id' => 'nullable|string|max:100',
            'status' => 'nullable|string|max:50',
        ];
    }
}
