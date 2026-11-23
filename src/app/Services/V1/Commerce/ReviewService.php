<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Review;
use App\Repositories\ReviewRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\ReviewRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use MongoDB\BSON\ObjectId;

class ReviewService
{
    protected ReviewRepositoryInterface $reviewRepository;

    public function __construct(ReviewRepositoryInterface $reviewRepository)
    {
        $this->reviewRepository = $reviewRepository;
    }

    public function getReviewList(int $page, int $limit, array $filter): ListAggregate
    {
        $items = $this->reviewRepository->getReviewList($page, $limit, $filter);
        $total = $this->reviewRepository->getReviewTotal($filter);
        $data = ReviewRepositoryTransformer::getReviewList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function changeReviewStatus(ObjectId $id, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!in_array($status, array_keys(Review::getAllStatus()), true)) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $ok = $this->reviewRepository->updateByConditions(['_id' => $id], [
            'status' => $status,
            'updated_at' => Carbon::now()->getTimestamp(),
        ]);
        if (!$ok) {
            $result->setMessage('Đổi trạng thái đánh giá thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái đánh giá thành công!');
        return $result;
    }

    public function replyReview(ObjectId $id, string $content): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->reviewRepository->updateByConditions(['_id' => $id], [
            'reply' => [
                'content' => $content,
                'admin_id' => BaseTransformer::normalizeId((string) Auth::id()),
                'replied_at' => Carbon::now()->getTimestamp(),
            ],
            'updated_at' => Carbon::now()->getTimestamp(),
        ]);
        if (!$ok) {
            $result->setMessage('Trả lời đánh giá thất bại');
            return $result;
        }
        $result->setResultSuccess('Trả lời đánh giá thành công!');
        return $result;
    }
}
