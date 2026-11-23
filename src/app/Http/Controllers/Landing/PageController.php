<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Services\Landing\LandingPageService;

class PageController extends Controller
{
    protected LandingPageService $landingPageService;

    public function __construct(LandingPageService $landingPageService)
    {
        $this->landingPageService = $landingPageService;
    }

    public function getHomePageForLanding()
    {
        $result = $this->landingPageService->getHomePageForLanding();
        return $this->responseSuccess($result->getData());
    }

    public function getAboutPageForLanding()
    {
        $result = $this->landingPageService->getAboutPageForLanding();
        return $this->responseSuccess($result->getData());
    }

    public function getContactPageForLanding()
    {
        $result = $this->landingPageService->getContactPageForLanding();
        return $this->responseSuccess($result->getData());
    }
}
