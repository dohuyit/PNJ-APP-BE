<?php

namespace App\Helpers;

use Carbon\Carbon;

class Signature
{

    public static function generateAuthSignature(array $data, string $secretKey): string
    {
        ksort($data);
        array_walk($data, function (&$item, $key) {
            $item = $key . '=' . $item;
        });
        $signData = implode('&', $data);

        return hash_hmac('SHA256', $signData, $secretKey);
    }

    public static function verifyAuthSignature(string $clientSignature, array $dataSign, string $secretKey): bool
    {
        $signature = self::generateAuthSignature($dataSign, $secretKey);
        return $signature === $clientSignature;
    }

    public static function generateAuthExportSignature(array $params, string $userId): array
    {
        $secretKey = env('APP_KEY');

        $dataSign = array_merge($params, [
            'expired_at'   => Carbon::now()->addMinutes(3)->getTimestamp(),
            'user_gen_id'  => $userId,
        ]);

        $signature = self::generateAuthSignature(data: $dataSign, secretKey: $secretKey);

        return [
            'expired_at' => $dataSign['expired_at'],
            'user_gen_id' => $userId,
            'sign' => $signature,
        ];
    }

    public static function generateSignatureData(array $data): string
    {
        ksort($data);
        array_walk($data, function (&$item, $key) {
            $item = $key . '=' . $item;
        });
        $signData = implode('&', $data);

        return $signData;
    }
}
