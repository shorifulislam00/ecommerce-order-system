<?php

namespace App\Repositories;

use App\Contracts\OrderRepositoryInterface;
use App\Models\Order;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function __construct()
    {
        $this->model = new Order();
    }

    public function getCustomerOrders(int $customerId, array $filters = []): LengthAwarePaginator
    {
        return $this->model
            ->with(['items.product', 'items.variant'])
            ->where('customer_id', $customerId)
            ->when(isset($filters['status']), function ($q) use ($filters) {
                $q->where('status', $filters['status']);
            })
            ->when(isset($filters['date_from']), function ($q) use ($filters) {
                $q->where('created_at', '>=', $filters['date_from']);
            })
            ->when(isset($filters['date_to']), function ($q) use ($filters) {
                $q->where('created_at', '<=', $filters['date_to']);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function getVendorOrders(int $vendorId, array $filters = []): LengthAwarePaginator
    {
        return $this->model
            ->with(['items.product', 'items.variant', 'customer'])
            ->whereHas('items.product', function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
            })
            ->when(isset($filters['status']), function ($q) use ($filters) {
                $q->where('status', $filters['status']);
            })
            ->when(isset($filters['date_from']), function ($q) use ($filters) {
                $q->where('created_at', '>=', $filters['date_from']);
            })
            ->when(isset($filters['date_to']), function ($q) use ($filters) {
                $q->where('created_at', '<=', $filters['date_to']);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function updateStatus(int $orderId, string $status): bool
    {
        $order = $this->find($orderId);
        if (!$order) {
            return false;
        }

        return $order->update(['status' => $status]);
    }

    public function getOrdersByStatus(string $status, array $filters = []): LengthAwarePaginator
    {
        return $this->model
            ->with(['customer', 'items.product'])
            ->where('status', $status)
            ->when(isset($filters['date_from']), function ($q) use ($filters) {
                $q->where('created_at', '>=', $filters['date_from']);
            })
            ->when(isset($filters['date_to']), function ($q) use ($filters) {
                $q->where('created_at', '<=', $filters['date_to']);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }
}