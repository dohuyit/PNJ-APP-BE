<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Lead;
use App\Repositories\LeadRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\LeadRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class LeadService
{
    protected LeadRepositoryInterface $leadRepository;

    public function __construct(LeadRepositoryInterface $leadRepository)
    {
        $this->leadRepository = $leadRepository;
    }

    public function getLeadList(int $page, int $limit, array $filter): ListAggregate
    {
        $items = $this->leadRepository->getLeadList($page, $limit, $filter);
        $total = $this->leadRepository->getLeadTotal($filter);
        $data = LeadRepositoryTransformer::getLeadList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function changeLeadStatus(Lead $l, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!in_array($status, [Lead::STATUS_NEW, Lead::STATUS_CONTACTED, Lead::STATUS_CONVERTED, Lead::STATUS_CLOSED], true)) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $ok = $this->leadRepository->updateByConditions(['_id' => $l->getId()], [
            'status' => $status,
            'assigned_admin_id' => BaseTransformer::normalizeId((string) Auth::id()),
            'updated_at' => Carbon::now()->getTimestamp(),
        ]);
        if (!$ok) {
            $result->setMessage('Đổi trạng thái lead thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái lead thành công!');
        return $result;
    }

    public function addLeadNote(Lead $l, string $content): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if ($content === '') {
            $result->setMessage('Nội dung ghi chú rỗng');
            return $result;
        }
        $notes = $l->getNotes();
        $notes[] = [
            'admin_id' => BaseTransformer::normalizeId((string) Auth::id()),
            'content' => $content,
            'at' => Carbon::now()->getTimestamp(),
        ];
        $ok = $this->leadRepository->updateByConditions(['_id' => $l->getId()], [
            'notes' => $notes,
            'updated_at' => Carbon::now()->getTimestamp(),
        ]);
        if (!$ok) {
            $result->setMessage('Thêm ghi chú thất bại');
            return $result;
        }
        $result->setResultSuccess('Thêm ghi chú thành công!');
        return $result;
    }
}
