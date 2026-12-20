<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Http\Controllers\Controller;
use App\Services\V1\Commerce\InventoryService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function getInventoryList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:100',
            'sku' => 'nullable|string|max:100',
            'store_id' => 'nullable|string',
            'province_code' => 'nullable|string|max:20',
            'product_id' => 'nullable|string',
        ]);
        $page = (int) ($params['page'] ?? 1);
        $limit = (int) ($params['limit'] ?? 20);
        $filter = array_intersect_key($params, array_flip(['sku', 'store_id', 'province_code', 'product_id']));
        $result = $this->inventoryService->getInventoryList($page, $limit, $filter);
        return $this->responseSuccess($result->getResult());
    }

    public function adjustInventory(Request $request)
    {
        $data = $request->validate([
            'sku' => 'required|string|max:100',
            'store_id' => 'nullable|string',
            'qty_on_hand' => 'required|integer|min:0',
            'qty_reserved' => 'nullable|integer|min:0',
            'synced_from' => 'nullable|string|max:50',
        ]);
        $result = $this->inventoryService->adjustInventory($data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function transferInventory(Request $request)
    {
        $data = $request->validate([
            'from_store_id' => 'required|string',
            'to_store_id' => 'required|string|different:from_store_id',
            'items' => 'required|array|min:1',
            'items.*.sku_id' => 'required|string',
            'items.*.qty' => 'required|integer|min:1',
        ]);
        $result = $this->inventoryService->transfer($data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function importInventory(Request $request)
    {
        // FE actionInventoryImport is a stub; accept either a file upload or a JSON items payload.
        $data = $request->validate([
            'store_id' => 'required|string',
            'file' => 'nullable|file|mimes:csv,xlsx,txt',
            'items' => 'nullable|array',
            'items.*.sku_id' => 'required_with:items|string',
            'items.*.qty' => 'required_with:items|integer|min:0',
        ]);
        if (empty($data['file']) && empty($data['items'])) {
            return $this->responseFail(message: 'Cần truyền file hoặc danh sách items');
        }
        $result = $this->inventoryService->import($data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }
}
