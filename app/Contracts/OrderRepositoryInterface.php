<?php

namespace App\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface extends RepositoryInterface
{
    public function getCustomerOrders(int $customerId, array $filters = []): LengthAwarePaginator;

    public function getVendorOrders(int $vendorId, array $filters = []): LengthAwarePaginator;

    public function updateStatus(int $orderId, string $status): bool;

    public function getOrdersByStatus(string $status, array $filters = []): LengthAwarePaginator;
}