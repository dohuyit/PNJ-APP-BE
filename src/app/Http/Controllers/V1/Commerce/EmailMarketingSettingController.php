<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Http\Controllers\Controller;
use App\Services\V1\Commerce\EmailMarketingSettingService;
use Illuminate\Http\Request;

class EmailMarketingSettingController extends Controller
{
    protected EmailMarketingSettingService $service;

    public function __construct(EmailMarketingSettingService $service)
    {
        $this->service = $service;
    }

    public function getFooterDetail()
    {
        $result = $this->service->getFooter();
        return $this->responseSuccess($result->getData());
    }

    public function updateFooter(Request $request)
    {
        $data = $request->validate([
            'footer' => 'nullable|array',
        ]);
        // Accept either {footer: {...}} or raw body as the footer payload.
        $payload = array_key_exists('footer', $data) ? $data : ['footer' => $request->all()];
        $result = $this->service->updateFooter($payload);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }
}
