<?php

namespace App\Actions;

use App\Models\Order;
use App\Services\OrderService;

class UpdateOrderStatusAction
{
    public function __construct(private OrderService $orderService) {}

    public function execute(int $orderId, string $status, ?string $reason = null): Order
    {
        return $this->orderService->updateOrderStatus($orderId, $status, $reason);
    }
}