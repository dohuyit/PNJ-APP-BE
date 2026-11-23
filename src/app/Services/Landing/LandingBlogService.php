<?php

namespace App\Services\Landing;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Models\Post;
use App\Repositories\PostCategoryRepositoryInterface;
use App\Repositories\PostRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\PostRepositoryTransformer;
use Illuminate\Support\Facades\DB;

class LandingBlogService
{
    protected PostRepositoryInterface $postRepository;
    protected PostCategoryRepositoryInterface $postCategoryRepository;

    public function __construct(
        PostRepositoryInterface $postRepository,
        PostCategoryRepositoryInterface $postCategoryRepository
    ) {
        $this->postRepository = $postRepository;
        $this->postCategoryRepository = $postCategoryRepository;
    }

    public function getBlogListForLanding(array $params): DataAggregate
    {
        $result = new DataAggregate();
        $page = !empty($params['page']) ? (int) $params['page'] : 1;
        $limit = min(24, !empty($params['limit']) ? (int) $params['limit'] : 12);
        $filter = array_merge(
            array_filter([
                'category_slug' => $params['category_slug'] ?? null,
                'tag' => $params['tag'] ?? null,
                'query' => $params['query'] ?? null,
                'sort' => $params['sort'] ?? null,
            ], fn($v) => $v !== null && $v !== ''),
            ['status' => Post::STATUS_PUBLISHED]
        );

        $items = $this->postRepository->getPostList($page, $limit, $filter);
        $total = $this->postRepository->getPostTotal($filter);
        $featured = PostRepositoryTransformer::getPostList($this->postRepository->getFeaturedPosts(5));

        $cats = [];
        foreach ($this->postCategoryRepository->getPostCategoryList() as $c) {
            $cats[] = [
                'id' => BaseTransformer::convertIdToString($c['_id'] ?? null),
                'name' => $c['name'] ?? null,
                'slug' => $c['slug'] ?? null,
                'post_count' => (int) ($c['post_count'] ?? 0),
            ];
        }

        $result->setResultSuccess([
            'articles' => PostRepositoryTransformer::getPostList($items),
            'featured_articles' => $featured,
            'categories' => $cats,
            'meta' => [
                'page' => $page,
                'perPage' => $limit,
                'total' => $total,
                'has_more' => ($page * $limit) < $total,
            ],
        ]);
        return $result;
    }

    public function getBlogDetailForLanding(string $slug): DataAggregate
    {
        $result = new DataAggregate();
        $raw = $this->postRepository->getPostDetail($slug);
        if (!$raw) {
            $result->setResultError(message: 'Bài viết không tồn tại', code: 'NOT_FOUND');
            return $result;
        }

        DB::table('posts')->raw(fn($c) => $c->updateOne(
            ['_id' => $raw['_id']],
            ['$inc' => ['view_count' => 1]]
        ));

        $article = PostRepositoryTransformer::toDetail($raw);
        $categoryId = BaseTransformer::convertIdToString($raw['category_id'] ?? null);
        $related = $categoryId
            ? PostRepositoryTransformer::getPostList(
                $this->postRepository->getRelatedPosts($categoryId, (string) ($raw['_id'] ?? ''), 3)
              )
            : [];

        $result->setResultSuccess([
            'article' => $article,
            'related_articles' => $related,
        ]);
        return $result;
    }
}
