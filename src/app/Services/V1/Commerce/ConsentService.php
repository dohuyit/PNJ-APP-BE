<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Consent;
use App\Repositories\ConsentRepositoryInterface;
use App\Transformer\ConsentRepositoryTransformer;
use Carbon\Carbon;

class ConsentService
{
    protected ConsentRepositoryInterface $consentRepository;

    public function __construct(ConsentRepositoryInterface $consentRepository)
    {
        $this->consentRepository = $consentRepository;
    }

    public function getConsentList(array $params): ListAggregate
    {
        $items = $this->consentRepository->getConsentList($params);
        $data = ConsentRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function revokeConsent(Consent $c, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        // Append-only model (NĐ 13): revoke is recorded by writing granted=false + metadata.
        // TODO: business logic — decide whether to flip the row or append a new revoke event row.
        $ok = $this->consentRepository->updateByConditions(
            ['_id' => $c->getId()],
            [
                'granted' => false,
                'updated_at' => Carbon::now()->getTimestamp(),
            ]
        );
        if (!$ok) {
            $result->setMessage('Rút lại đồng ý thất bại');
            return $result;
        }
        $result->setResultSuccess('Rút lại đồng ý thành công!');
        return $result;
    }

    public function exportConsent(array $params): DataAggregate
    {
        $result = new DataAggregate();
        // TODO: wire export writer (CSV/XLSX) — generate file, return download URL.
        $result->setResultSuccess(['url' => null], 'Xuất dữ liệu đang được xử lý');
        return $result;
    }
}
