<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Repositories\MenuRepositoryInterface;
use App\Services\V1\Commerce\MenuService;
use App\Transformer\BaseTransformer;
use App\Transformer\MenuRepositoryTransformer;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    protected MenuService $menuService;
    protected MenuRepositoryInterface $menuRepository;

    public function __construct(MenuService $menuService, MenuRepositoryInterface $menuRepository)
    {
        $this->menuService = $menuService;
        $this->menuRepository = $menuRepository;
    }

    public function getMenuList(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
            'location' => 'nullable|string|max:100',
            'type' => 'nullable|string|max:50',
        ]);
        $result = $this->menuService->getMenuList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getMenuDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Menu không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['item' => MenuRepositoryTransformer::convertDetail($e)]);
    }

    public function createMenu(Request $request)
    {
        $data = $request->validate([
            'location' => 'required|string|max:100',
            'items' => 'nullable|array',
        ]);
        $result = $this->menuService->createMenu($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateMenu(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Menu không tồn tại', statusCode: 404);
        }
        $data = $request->validate([
            'location' => 'nullable|string|max:100',
            'items' => 'nullable|array',
        ]);
        $result = $this->menuService->updateMenu($e, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteMenu(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Menu không tồn tại', statusCode: 404);
        }
        $result = $this->menuService->deleteMenu($e);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?Menu
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->menuRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
