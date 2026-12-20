<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\EmailMarketingCampaign;
use App\Repositories\EmailMarketingCampaignRepositoryInterface;
use App\Services\V1\Commerce\EmailMarketingStatsService;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class EmailMarketingStatsController extends Controller
{
    protected EmailMarketingStatsService $service;
    protected EmailMarketingCampaignRepositoryInterface $campaignRepo;

    public function __construct(EmailMarketingStatsService $service, EmailMarketingCampaignRepositoryInterface $campaignRepo)
    {
        $this->service = $service;
        $this->campaignRepo = $campaignRepo;
    }

    public function getOverview(Request $request)
    {
        $params = $request->validate([
            'date_from' => 'nullable|integer',
            'date_to' => 'nullable|integer',
        ]);
        $result = $this->service->getOverview($params);
        return $this->responseSuccess($result->getData());
    }

    public function getCampaignStats(string $_id)
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        }
        $e = $this->campaignRepo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
        if (!$e) return $this->responseFail(message: 'Chiến dịch email không tồn tại', statusCode: 404);
        $result = $this->service->getCampaignStats($e);
        return $this->responseSuccess($result->getData());
    }
}
