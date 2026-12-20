<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Models\EmailMarketingCampaign;
use App\Repositories\EmailMarketingCampaignRepositoryInterface;
use Illuminate\Support\Facades\DB;

class EmailMarketingStatsService
{
    protected EmailMarketingCampaignRepositoryInterface $campaignRepo;

    public function __construct(EmailMarketingCampaignRepositoryInterface $campaignRepo)
    {
        $this->campaignRepo = $campaignRepo;
    }

    public function getOverview(array $params): DataAggregate
    {
        $result = new DataAggregate();
        $statusCount = $this->campaignRepo->getEmailMarketingCampaignStatusCount($params);
        // Roll up stats across all campaigns.
        $pipeline = [
            ['$group' => [
                '_id' => null,
                'sent' => ['$sum' => ['$ifNull' => ['$stats.sent', 0]]],
                'delivered' => ['$sum' => ['$ifNull' => ['$stats.delivered', 0]]],
                'opened' => ['$sum' => ['$ifNull' => ['$stats.opened', 0]]],
                'clicked' => ['$sum' => ['$ifNull' => ['$stats.clicked', 0]]],
                'bounced' => ['$sum' => ['$ifNull' => ['$stats.bounced', 0]]],
                'unsubscribed' => ['$sum' => ['$ifNull' => ['$stats.unsubscribed', 0]]],
            ]],
        ];
        $rows = collect(DB::table('email_marketing_campaigns')->raw(fn($c) => $c->aggregate($pipeline)));
        $totals = $rows->first() ?? [];

        $result->setResultSuccess([
            'status_count' => $statusCount,
            'totals' => [
                'sent' => (int) ($totals['sent'] ?? 0),
                'delivered' => (int) ($totals['delivered'] ?? 0),
                'opened' => (int) ($totals['opened'] ?? 0),
                'clicked' => (int) ($totals['clicked'] ?? 0),
                'bounced' => (int) ($totals['bounced'] ?? 0),
                'unsubscribed' => (int) ($totals['unsubscribed'] ?? 0),
            ],
        ]);
        return $result;
    }

    public function getCampaignStats(EmailMarketingCampaign $e): DataAggregate
    {
        $result = new DataAggregate();
        $result->setResultSuccess(['stats' => $e->getStats()]);
        return $result;
    }
}
