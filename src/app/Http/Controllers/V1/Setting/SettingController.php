<?php

namespace App\Http\Controllers\V1\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Setting\UpdateFormOptionsSettingRequest;
use App\Http\Requests\V1\Setting\UpdatePlatformCategoriesSettingRequest;
use App\Http\Requests\V1\Setting\UpdateSchemaOrgSettingRequest;
use App\Http\Requests\V1\Setting\UpdateSeoDefaultsSettingRequest;
use App\Http\Requests\V1\Setting\UpdateSeoFilesSettingRequest;
use App\Http\Requests\V1\Setting\UpdateSiteMetaSettingRequest;
use App\Http\Requests\V1\Setting\UpdateSitemapSettingRequest;
use App\Http\Requests\V1\Setting\UpdateVerificationSettingRequest;
use App\Http\Requests\V1\Setting\UpdateWebhookSettingRequest;
use App\Models\Permission;
use App\Models\Setting;
use App\Services\V1\Setting\SettingService;

class SettingController extends Controller
{
    protected SettingService $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function getSettingDetail()
    {
        $result = $this->settingService->getSettingDetail();
        return $this->responseSuccess($result->getData());
    }

    public function updateSiteMeta(UpdateSiteMetaSettingRequest $request)
    {
        return $this->updateSettingSection(Setting::SECTION_SITE_META, Permission::MODULE_SEO_META, $request->validated()['data']);
    }

    public function updateSeoDefaults(UpdateSeoDefaultsSettingRequest $request)
    {
        return $this->updateSettingSection(Setting::SECTION_SEO_DEFAULTS, Permission::MODULE_SEO_META, $request->validated()['data']);
    }

    public function updateVerification(UpdateVerificationSettingRequest $request)
    {
        return $this->updateSettingSection(Setting::SECTION_VERIFICATION, Permission::MODULE_SEO_META, $request->validated()['data']);
    }

    public function updateSchemaOrg(UpdateSchemaOrgSettingRequest $request)
    {
        return $this->updateSettingSection(Setting::SECTION_SCHEMA_ORG, Permission::MODULE_SEO_SCHEMA, $request->validated()['data']);
    }

    public function updateSitemap(UpdateSitemapSettingRequest $request)
    {
        return $this->updateSettingSection(Setting::SECTION_SITEMAP, Permission::MODULE_SEO_TECH, $request->validated()['data']);
    }

    public function updateSeoFiles(UpdateSeoFilesSettingRequest $request)
    {
        return $this->updateSettingSection(Setting::SECTION_SEO_FILES, Permission::MODULE_SEO_TECH, $request->validated()['data']);
    }

    public function updateFormOptions(UpdateFormOptionsSettingRequest $request)
    {
        return $this->updateSettingSection(Setting::SECTION_FORM_OPTIONS, Permission::MODULE_LEADS, $request->validated()['data']);
    }

    public function updateWebhook(UpdateWebhookSettingRequest $request)
    {
        return $this->updateSettingSection(Setting::SECTION_WEBHOOK, Permission::MODULE_LEADS, $request->validated()['data']);
    }

    public function updatePlatformCategories(UpdatePlatformCategoriesSettingRequest $request)
    {
        return $this->updateSettingSection(Setting::SECTION_PLATFORM_CATEGORIES, Permission::MODULE_PLATFORM_UPDATES, $request->validated()['data']);
    }

    private function updateSettingSection(string $section, string $module, array $data)
    {
        $result = $this->settingService->updateSettingSection($section, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }
}
