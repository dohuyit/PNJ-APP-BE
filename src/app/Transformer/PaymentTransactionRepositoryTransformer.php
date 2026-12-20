<?php

namespace App\Transformer;

use App\Models\PaymentTransaction;
use Illuminate\Support\Collection;

class PaymentTransactionRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'order_id' => BaseTransformer::convertIdToString($it['order_id'] ?? null),
                'order_no' => $it['order_no'] ?? null,
                'method_code' => $it['method_code'] ?? null,
                'gateway' => $it['gateway'] ?? null,
                'gateway_txn_id' => $it['gateway_txn_id'] ?? null,
                'amount' => isset($it['amount']) ? (int) $it['amount'] : null,
                'status' => $it['status'] ?? null,
                'signature_valid' => isset($it['signature_valid']) ? (bool) $it['signature_valid'] : null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(PaymentTransaction $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'order_id' => BaseTransformer::convertIdToString($e->getOrderId()),
            'order_no' => $e->getOrderNo(),
            'method_code' => $e->getMethodCode(),
            'gateway' => $e->getGateway(),
            'gateway_txn_id' => $e->getGatewayTxnId(),
            'amount' => $e->getAmount(),
            'status' => $e->getStatus(),
            'request_payload' => $e->getRequestPayload(),
            'response_payload' => $e->getResponsePayload(),
            'ipn_payload' => $e->getIpnPayload(),
            'signature_valid' => $e->getSignatureValid(),
            'created_at' => $e->getCreatedAt(),
        ];
    }
}
