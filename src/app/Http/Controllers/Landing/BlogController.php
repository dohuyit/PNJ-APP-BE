<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Services\Landing\LandingBlogService;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    protected LandingBlogService $landingBlogService;

    public function __construct(LandingBlogService $landingBlogService)
    {
        $this->landingBlogService = $landingBlogService;
    }

    public function getBlogListForLanding(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:24',
            'category_slug' => 'nullable|string|max:100',
            'tag' => 'nullable|string|max:50',
            'query' => 'nullable|string|max:200',
            'sort' => 'nullable|string|in:latest,popular,featured',
        ]);
        $result = $this->landingBlogService->getBlogListForLanding($params);
        return $this->responseSuccess($result->getData());
    }

    public function getBlogDetailForLanding(string $slug)
    {
        $result = $this->landingBlogService->getBlogDetailForLanding($slug);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage(), statusCode: 404);
        }
        return $this->responseSuccess($result->getData());
    }
}
