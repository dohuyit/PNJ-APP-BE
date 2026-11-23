<?php

namespace App\Services\Landing;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Models\Lead;
use App\Repositories\FaqRepositoryInterface;
use App\Repositories\GoldPriceRepositoryInterface;
use App\Repositories\LeadRepositoryInterface;
use App\Repositories\PageRepositoryInterface;
use App\Repositories\StoreRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\LandingPageTransformer;
use App\Transformer\StoreRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Landing misc — stores, FAQ, policy, provinces, gold-price, contact-submit, newsletter.
 */
class LandingMiscService
{
    protected StoreRepositoryInterface $storeRepository;
    protected FaqRepositoryInterface $faqRepository;
    protected PageRepositoryInterface $pageRepository;
    protected GoldPriceRepositoryInterface $goldPriceRepository;
    protected LeadRepositoryInterface $leadRepository;

    public function __construct(
        StoreRepositoryInterface $storeRepository,
        FaqRepositoryInterface $faqRepository,
        PageRepositoryInterface $pageRepository,
        GoldPriceRepositoryInterface $goldPriceRepository,
        LeadRepositoryInterface $leadRepository
    ) {
        $this->storeRepository = $storeRepository;
        $this->faqRepository = $faqRepository;
        $this->pageRepository = $pageRepository;
        $this->goldPriceRepository = $goldPriceRepository;
        $this->leadRepository = $leadRepository;
    }

    public function getStoreListForLanding(array $params): DataAggregate
    {
        $result = new DataAggregate();
        $filter = array_filter([
            'query' => $params['query'] ?? null,
            'province_code' => $params['province_code'] ?? null,
            'type' => $params['type'] ?? null,
            'service' => $params['service'] ?? null,
        ], fn($v) => $v !== null && $v !== '');
        $filter['status'] = 'active';

        $items = $this->storeRepository->getStoreList($filter);
        $provinces = $this->storeRepository->getProvinceList();

        $result->setResultSuccess([
            'stores' => StoreRepositoryTransformer::getStoreList($items),
            'provinces' => StoreRepositoryTransformer::getProvinceList($provinces),
        ]);
        return $result;
    }

    public function getProvinceListForLanding(): DataAggregate
    {
        $result = new DataAggregate();
        $items = $this->storeRepository->getProvinceList();
        $result->setResultSuccess(['items' => StoreRepositoryTransformer::getProvinceList($items)]);
        return $result;
    }

    public function getFaqListForLanding(?string $query): DataAggregate
    {
        $result = new DataAggregate();
        $groups = $this->faqRepository->getPublicFaqGrouped($query);
        $result->setResultSuccess(['groups' => LandingPageTransformer::toFaqGroupList($groups)]);
        return $result;
    }

    public function getPolicyForLanding(string $key): DataAggregate
    {
        $result = new DataAggregate();
        $p = $this->pageRepository->getByConditions(['slug' => $key, 'type' => 'policy', 'status' => 'active']);
        if (!$p) {
            $result->setResultError(message: 'Chính sách không tồn tại', code: 'NOT_FOUND');
            return $result;
        }
        $result->setResultSuccess(['page' => [
            'title' => $p->getTitle(),
            'slug' => $p->getSlug(),
            'content_html' => $p->getContentHtml(),
            'updated_at' => $p->updated_at ?? null,
            'seo' => BaseTransformer::convertSeo($p->getSeo()),
        ]]);
        return $result;
    }

    public function getGoldPriceCurrentForLanding(string $regionCode): DataAggregate
    {
        $result = new DataAggregate();
        $items = $this->goldPriceRepository->getCurrentByRegion($regionCode);
        $result->setResultSuccess([
            'region_code' => $regionCode,
            'items' => LandingPageTransformer::toGoldPriceQuickList($items),
        ]);
        return $result;
    }

    public function submitContactFromLanding(array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $now = Carbon::now()->getTimestamp();
        $ok = $this->leadRepository->create([
            'type' => $data['type'] ?? Lead::TYPE_CALLBACK,
            'full_name' => $data['full_name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'company' => $data['company'] ?? null,
            'product_id' => BaseTransformer::normalizeId($data['product_id'] ?? null),
            'store_id' => BaseTransformer::normalizeId($data['store_id'] ?? null),
            'message' => $data['message'] ?? null,
            'status' => Lead::STATUS_NEW,
            'notes' => [],
            'source_url' => $data['source_url'] ?? null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$ok) {
            $result->setMessage('Gửi yêu cầu thất bại, vui lòng thử lại');
            return $result;
        }
        $result->setResultSuccess('Đã gửi yêu cầu. Chúng tôi sẽ liên hệ lại sớm nhất!');
        return $result;
    }

    public function subscribeNewsletterFromLanding(array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $now = Carbon::now()->getTimestamp();

        ## shortcut: dedup theo email+type=newsletter; nếu sau này tách collection thì chuyển sang NewsletterSubscriberRepo.
        $existing = DB::table('leads')->where('email', $data['email'])->where('type', 'newsletter')->first();
        if ($existing) {
            $result->setResultSuccess('Email đã đăng ký nhận bản tin');
            return $result;
        }

        $this->leadRepository->create([
            'type' => 'newsletter',
            'full_name' => $data['full_name'] ?? 'Newsletter',
            'phone' => '',
            'email' => $data['email'],
            'status' => Lead::STATUS_NEW,
            'notes' => [],
            'source_url' => $data['source_url'] ?? null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $result->setResultSuccess('Đăng ký nhận bản tin thành công!');
        return $result;
    }
}
