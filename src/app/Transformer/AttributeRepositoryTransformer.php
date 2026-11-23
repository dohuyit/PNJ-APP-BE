<?php

namespace App\Transformer;

use App\Models\Attribute;
use Illuminate\Support\Collection;

class AttributeRepositoryTransformer
{
    public static function getAttributeList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
                'code' => $item['code'] ?? null,
                'name' => $item['name'] ?? null,
                'input_type' => $item['input_type'] ?? null,
                'input_type_label' => Attribute::getAllInputType()[$item['input_type'] ?? ''] ?? null,
                'unit' => $item['unit'] ?? null,
                'is_filterable' => (bool) ($item['is_filterable'] ?? false),
                'is_visible_on_detail' => (bool) ($item['is_visible_on_detail'] ?? false),
                'is_variant_axis' => (bool) ($item['is_variant_axis'] ?? false),
                'filter_display' => $item['filter_display'] ?? null,
                'sort' => (int) ($item['sort'] ?? 0),
                'option_count' => (int) ($item['option_count'] ?? 0),
                'created_at' => $item['created_at'] ?? null,
                'updated_at' => $item['updated_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Attribute $a): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($a->getId()),
            'code' => $a->getCode(),
            'name' => $a->getName(),
            'input_type' => $a->getInputType(),
            'unit' => $a->getUnit(),
            'options' => $a->getOptions(),
            'is_filterable' => $a->getIsFilterable(),
            'is_visible_on_detail' => $a->getIsVisibleOnDetail(),
            'is_variant_axis' => $a->getIsVariantAxis(),
            'filter_display' => $a->getFilterDisplay(),
            'sort' => $a->getSort(),
            'created_at' => $a->getCreatedAt(),
            'updated_at' => $a->getUpdatedAt(),
        ];
    }
}
