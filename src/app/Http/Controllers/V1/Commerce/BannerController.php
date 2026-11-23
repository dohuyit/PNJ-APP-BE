<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Repositories\BannerRepositoryInterface;
use App\Services\V1\Commerce\BannerService;
use App\Transformer\BannerRepositoryTransformer;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    protected BannerService $bannerService;
    protected BannerRepositoryInterface $bannerRepository;

    public function __construct(BannerService $bannerService, BannerRepositoryInterface $bannerRepository)
    {
        $this->bannerService = $bannerService;
        $this->bannerRepository = $bannerRepository;
    }

    public function getBannerList(Request $request)
    {
        $params = $request->validate([
            'position' => 'nullable|string|max:50',
            'status' => 'nullable|string',
        ]);
        $result = $this->bannerService->getBannerList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getBannerDetail(string $_id)
    {
        $b = $this->getBannerById($_id);
        if (!$b) {
            return $this->responseFail(message: 'Banner không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['banner' => BannerRepositoryTransformer::convertDetail($b)]);
    }

    public function createBanner(Request $request)
    {
        $data = $request->validate([
            'position' => 'required|string|max:50',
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
        ]);
        $result = $this->bannerService->createBanner($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateBanner(string $_id, Request $request)
    {
        $b = $this->getBannerById($_id);
        if (!$b) {
            return $this->responseFail(message: 'Banner không tồn tại', statusCode: 404);
        }
        $data = $request->validate([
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
        ]);
        $result = $this->bannerService->updateBanner($b, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteBanner(string $_id)
    {
        $b = $this->getBannerById($_id);
        if (!$b) {
            return $this->responseFail(message: 'Banner không tồn tại', statusCode: 404);
        }
        $result = $this->bannerService->deleteBanner($b);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getBannerById(string $_id): ?Banner
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->bannerRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
