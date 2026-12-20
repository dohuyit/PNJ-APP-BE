<?php

namespace App\Repositories;

use App\Models\EmailMarketingCampaign;
use Illuminate\Support\Collection;

interface EmailMarketingCampaignRepositoryInterface
{
    public function getByConditions(array $conditions): ?EmailMarketingCampaign;
    public function create(array $data): ?EmailMarketingCampaign;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getEmailMarketingCampaignList(array $filter = []): Collection;
    public function getEmailMarketingCampaignStatusCount(array $filter = []): array;
    public function getEmailMarketingCampaignFilter(array $filter = []): Collection;
}
