<?php

namespace App\Transformer;

use App\Models\EInvoice;
use Illuminate\Support\Collection;

class EInvoiceRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'order_id' => BaseTransformer::convertIdToString($it['order_id'] ?? null),
                'customer_id' => BaseTransformer::convertIdToString($it['customer_id'] ?? null),
                'invoice_no' => $it['invoice_no'] ?? null,
                'series' => $it['series'] ?? null,
                'issued_at' => isset($it['issued_at']) ? (int) $it['issued_at'] : null,
                'buyer_type' => $it['buyer_type'] ?? null,
                'company_name' => $it['company_name'] ?? null,
                'tax_code' => $it['tax_code'] ?? null,
                'total' => isset($it['total']) ? (int) $it['total'] : null,
                'vat_amount' => isset($it['vat_amount']) ? (int) $it['vat_amount'] : null,
                'pdf_file_id' => BaseTransformer::convertIdToString($it['pdf_file_id'] ?? null),
                'xml_file_id' => BaseTransformer::convertIdToString($it['xml_file_id'] ?? null),
                'provider' => $it['provider'] ?? null,
                'status' => $it['status'] ?? null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(EInvoice $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'order_id' => BaseTransformer::convertIdToString($e->getOrderId()),
            'customer_id' => BaseTransformer::convertIdToString($e->getCustomerId()),
            'invoice_no' => $e->getInvoiceNo(),
            'series' => $e->getSeries(),
            'issued_at' => $e->getIssuedAt(),
            'buyer_type' => $e->getBuyerType(),
            'company_name' => $e->getCompanyName(),
            'tax_code' => $e->getTaxCode(),
            'total' => $e->getTotal(),
            'vat_amount' => $e->getVatAmount(),
            'pdf_file_id' => BaseTransformer::convertIdToString($e->getPdfFileId()),
            'xml_file_id' => BaseTransformer::convertIdToString($e->getXmlFileId()),
            'provider' => $e->getProvider(),
            'status' => $e->getStatus(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
