<?php

namespace App\Helpers;

use MongoDB\BSON\ObjectId;
use MongoDB\BSON\Regex;

class MongoDBHelper
{
    public static function isObjectIdValid(string $_id): bool
    {
        try {
            new ObjectId($_id);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function safeRegex(mixed $input, string $options = 'i'): Regex {
        $str = is_string($input) ? $input : '';        // chặn {"$gt":""}
        $str = mb_substr($str, 0, 200);                // chặn ReDoS bằng độ dài
        return new Regex(preg_quote($str, ''), $options);
    }
}
