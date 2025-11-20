<?php

namespace App\Actions;

use App\Models\Order;
use App\Services\OrderService;

class CreateOrderAction
{
    public function __construct(private OrderService $orderService) {}

    public function execute(array $data): Order
    {
        return $this->orderService->createOrder($data);
    }
}