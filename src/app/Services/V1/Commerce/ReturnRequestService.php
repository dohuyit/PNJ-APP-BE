<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\ReturnRequest;
use App\Repositories\ReturnRequestRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\ReturnRequestRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReturnRequestService
{
    protected ReturnRequestRepositoryInterface $returnRequestRepository;

    public function __construct(ReturnRequestRepositoryInterface $returnRequestRepository)
    {
        $this->returnRequestRepository = $returnRequestRepository;
    }

    public function getReturnRequestList(int $page, int $limit, array $filter): ListAggregate
    {
        $items = $this->returnRequestRepository->getReturnRequestList($page, $limit, $filter);
        $total = $this->returnRequestRepository->getReturnRequestTotal($filter);
        $data = ReturnRequestRepositoryTransformer::getReturnRequestList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function changeReturnRequestStatus(ReturnRequest $rr, string $status, ?string $note): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!in_array($status, array_keys(ReturnRequest::getAllStatus()), true)) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $now = Carbon::now()->getTimestamp();
        $adminId = BaseTransformer::normalizeId((string) Auth::id());
        $history = $rr->getHistory();
        $history[] = [
            'at' => $now,
            'by' => $adminId,
            'action' => $status,
            'note' => $note,
        ];
        $ok = $this->returnRequestRepository->updateByConditions(['_id' => $rr->getId()], [
            'status' => $status,
            'handled_by' => $adminId,
            'history' => $history,
            'updated_at' => $now,
        ]);
        if (!$ok) {
            $result->setMessage('Cập nhật yêu cầu thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật yêu cầu thành công!');
        return $result;
    }
}
