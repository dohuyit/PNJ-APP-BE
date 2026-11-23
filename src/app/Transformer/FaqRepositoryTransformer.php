<?php

namespace App\Transformer;

use App\Models\Faq;
use Illuminate\Support\Collection;

class FaqRepositoryTransformer
{
    public static function getFaqList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'question' => $it['question'] ?? null,
                'answer_html' => $it['answer_html'] ?? null,
                'group' => $it['group'] ?? null,
                'category_ids' => BaseTransformer::convertListObjectIdToString((array) ($it['category_ids'] ?? [])),
                'sort' => (int) ($it['sort'] ?? 0),
                'status' => $it['status'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Faq $f): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($f->getId()),
            'question' => $f->getQuestion(),
            'answer_html' => $f->getAnswerHtml(),
            'group' => $f->getGroup(),
            'category_ids' => BaseTransformer::convertListObjectIdToString($f->getCategoryIds()),
            'sort' => $f->getSort(),
            'status' => $f->getStatus(),
        ];
    }
}
