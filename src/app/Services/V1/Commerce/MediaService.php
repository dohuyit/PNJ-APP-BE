<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Repositories\MediaRepositoryInterface;
use App\Transformer\MediaRepositoryTransformer;
use MongoDB\BSON\ObjectId;

class MediaService
{
    protected MediaRepositoryInterface $mediaRepository;

    public function __construct(MediaRepositoryInterface $mediaRepository)
    {
        $this->mediaRepository = $mediaRepository;
    }

    public function getMediaList(int $page, int $limit, array $filter): ListAggregate
    {
        $items = $this->mediaRepository->getMediaList($page, $limit, $filter);
        $total = $this->mediaRepository->getMediaTotal($filter);
        $data = MediaRepositoryTransformer::getMediaList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function getFolderList(): ListAggregate
    {
        $items = $this->mediaRepository->getFolderList();
        $data = MediaRepositoryTransformer::getFolderList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function deleteMedia(ObjectId $id): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->mediaRepository->deleteMediaById($id);
        if (!$ok) {
            $result->setMessage('Xoá file thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá file thành công!');
        return $result;
    }
}
