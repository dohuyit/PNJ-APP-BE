<?php

namespace App\Helpers;

use Illuminate\Support\Collection;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Đổi thứ tự hiển thị (field order) lên / xuống 1 bậc cho các danh sách sắp theo order
 */
class SortOrderHelper
{
    public const string DIRECTION_UP = 'up';
    public const string DIRECTION_DOWN = 'down';

    /**
     * $items: danh sách đã sắp theo order. Đánh lại order 1..n rồi đổi chỗ $item với phần tử liền kề.
     * $update(Model $item, int $order): ghi order mới. Trả null nếu thành công, chuỗi lỗi nếu không di chuyển được.
     */
    public static function move(Collection $items, Model $item, string $direction, callable $update): ?string
    {
        $items = $items->values();
        $index = $items->search(fn(Model $row) => (string) $row->getAttribute('_id') === (string) $item->getAttribute('_id'));
        if ($index === false) {
            return 'Không tìm thấy mục cần di chuyển';
        }
        $targetIndex = $direction === self::DIRECTION_UP ? $index - 1 : $index + 1;
        if ($targetIndex < 0 || $targetIndex >= $items->count()) {
            return $direction === self::DIRECTION_UP ? 'Mục đã ở vị trí đầu tiên' : 'Mục đã ở vị trí cuối cùng';
        }

        $ordered = $items->all();
        [$ordered[$index], $ordered[$targetIndex]] = [$ordered[$targetIndex], $ordered[$index]];
        foreach ($ordered as $i => $row) {
            if ((int) $row->getAttribute('order') !== $i + 1) {
                $update($row, $i + 1);
            }
        }
        return null;
    }
}
