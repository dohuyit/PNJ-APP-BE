<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Customer;
use App\Repositories\CustomerRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\CustomerRepositoryTransformer;
use Carbon\Carbon;

class CustomerService
{
    protected CustomerRepositoryInterface $customerRepository;

    public function __construct(CustomerRepositoryInterface $repo)
    {
        $this->customerRepository = $repo;
    }

    public function getCustomerList(array $params): ListAggregate
    {
        $page = !empty($params['page']) ? (int) $params['page'] : 1;
        $limit = !empty($params['limit']) ? (int) $params['limit'] : 20;
        $items = $this->customerRepository->getCustomerList($page, $limit, $params);
        $total = $this->customerRepository->getCustomerTotal($params);
        $data = CustomerRepositoryTransformer::getCustomerList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function getCustomerStatusCount(array $params): DataAggregate
    {
        $counts = $this->customerRepository->getCustomerStatusCount($params);
        $data = ['all' => array_sum($counts)];
        foreach (array_keys(Customer::getAllStatus()) as $status) {
            $data[$status] = $counts[$status] ?? 0;
        }
        $result = new DataAggregate();
        $result->setResultSuccess($data);
        return $result;
    }

    public function updateCustomer(Customer $c, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['full_name', 'phone', 'salutation', 'gender', 'birthday', 'note', 'source'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('tags', $data)) {
            $updateData['tags'] = (array) $data['tags'];
        }
        if (array_key_exists('addresses', $data)) {
            $updateData['addresses'] = (array) $data['addresses'];
        }
        if (array_key_exists('company_invoice', $data)) {
            $updateData['company_invoice'] = (array) $data['company_invoice'];
        }
        if (array_key_exists('marketing_opt_in', $data)) {
            $updateData['marketing_opt_in'] = (bool) $data['marketing_opt_in'];
        }
        if (array_key_exists('avatar_file_id', $data)) {
            $updateData['avatar_file_id'] = BaseTransformer::normalizeId($data['avatar_file_id']);
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->customerRepository->updateByConditions(['_id' => $c->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật khách hàng thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật khách hàng thành công!');
        return $result;
    }

    public function changeStatus(Customer $c, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!in_array($status, array_keys(Customer::getAllStatus()), true)) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $ok = $this->customerRepository->updateByConditions(['_id' => $c->getId()], [
            'status' => $status,
            'updated_at' => Carbon::now()->getTimestamp(),
        ]);
        if (!$ok) {
            $result->setMessage('Đổi trạng thái thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái thành công!');
        return $result;
    }

    public function deleteCustomer(Customer $c): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $now = Carbon::now()->getTimestamp();
        $ok = $this->customerRepository->updateByConditions(['_id' => $c->getId()], [
            'deleted_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$ok) {
            $result->setMessage('Xoá khách hàng thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá khách hàng thành công!');
        return $result;
    }
}
