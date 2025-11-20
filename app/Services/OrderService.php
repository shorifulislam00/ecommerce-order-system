<?php

namespace App\Services;

use App\Contracts\OrderRepositoryInterface;
use App\Contracts\ProductRepositoryInterface;
use App\Events\OrderCancelledEvent;
use App\Events\OrderCreatedEvent;
use App\Events\OrderStatusUpdatedEvent;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private ProductRepositoryInterface $productRepository
    ) {}

    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            // Calculate total
            $totalAmount = 0;
            $items = [];

            foreach ($data['items'] as $item) {
                if (isset($item['product_variant_id'])) {
                    $variant = \App\Models\ProductVariant::findOrFail($item['product_variant_id']);
                    $unitPrice = $variant->price;
                    $productId = $variant->product_id;
                } else {
                    $product = \App\Models\Product::findOrFail($item['product_id']);
                    $unitPrice = $product->price;
                    $productId = $product->id;
                    $variant = null;
                }

                $itemTotal = $unitPrice * $item['quantity'];
                $totalAmount += $itemTotal;

                $items[] = [
                    'product_id' => $productId,
                    'product_variant_id' => $item['product_variant_id'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPrice,
                    'total_price' => $itemTotal,
                    'product' => $product ?? null,
                    'variant' => $variant ?? null,
                ];
            }

            // Create order
            $order = $this->orderRepository->create([
                'order_number' => $this->generateOrderNumber(),
                'customer_id' => $data['customer_id'],
                'status' => 'pending',
                'total_amount' => $totalAmount + ($data['tax_amount'] ?? 0) + ($data['shipping_amount'] ?? 0),
                'tax_amount' => $data['tax_amount'] ?? 0,
                'shipping_amount' => $data['shipping_amount'] ?? 0,
                'shipping_address' => $data['shipping_address'],
                'billing_address' => $data['billing_address'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'notes' => $data['notes'] ?? null,
            ]);

            // Create order items and update inventory
            foreach ($items as $itemData) {
                $orderItem = $order->items()->create([
                    'product_id' => $itemData['product_id'],
                    'product_variant_id' => $itemData['product_variant_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'total_price' => $itemData['total_price'],
                ]);

                // Update inventory
                $this->updateInventory($itemData, $order, $orderItem);
            }

            event(new OrderCreatedEvent($order));

            return $order->load('items.product', 'items.variant');
        });
    }

    public function updateOrderStatus(int $orderId, string $status, string $reason = null): Order
    {
        return DB::transaction(function () use ($orderId, $status, $reason) {
            $order = $this->orderRepository->findOrFail($orderId);
            $oldStatus = $order->status;

            $this->orderRepository->updateStatus($orderId, $status);

            if ($status === 'cancelled' && $oldStatus !== 'cancelled') {
                $order->markAsCancelled($reason ?? 'No reason provided');
                $this->restoreInventory($order);
                event(new OrderCancelledEvent($order));
            }

            event(new OrderStatusUpdatedEvent($order, $oldStatus));

            return $order->fresh();
        });
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    }

    private function updateInventory(array $itemData, Order $order, OrderItem $orderItem): void
    {
        $product = $itemData['product'];
        $variant = $itemData['variant'];

        if ($variant) {
            $oldQuantity = $variant->stock_quantity;
            $newQuantity = $oldQuantity - $itemData['quantity'];
            
            $this->productRepository->updateVariantStock($variant->id, $newQuantity);

            \App\Models\InventoryLog::create([
                'product_id' => $product->id,
                'product_variant_id' => $variant->id,
                'order_id' => $order->id,
                'type' => 'out',
                'quantity' => $itemData['quantity'],
                'stock_quantity_after' => $newQuantity,
                'reason' => 'order_created',
                'user_id' => $order->customer_id,
            ]);
        } else {
            $oldQuantity = $product->stock_quantity;
            $newQuantity = $oldQuantity - $itemData['quantity'];
            
            $this->productRepository->updateStock($product->id, $newQuantity);

            \App\Models\InventoryLog::create([
                'product_id' => $product->id,
                'order_id' => $order->id,
                'type' => 'out',
                'quantity' => $itemData['quantity'],
                'stock_quantity_after' => $newQuantity,
                'reason' => 'order_created',
                'user_id' => $order->customer_id,
            ]);
        }
    }

    private function restoreInventory(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->variant) {
                $oldQuantity = $item->variant->stock_quantity;
                $newQuantity = $oldQuantity + $item->quantity;
                
                $this->productRepository->updateVariantStock($item->variant->id, $newQuantity);

                \App\Models\InventoryLog::create([
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->variant->id,
                    'order_id' => $order->id,
                    'type' => 'in',
                    'quantity' => $item->quantity,
                    'stock_quantity_after' => $newQuantity,
                    'reason' => 'order_cancelled',
                    'user_id' => auth()->id() ?? $order->customer_id,
                ]);
            } else {
                $oldQuantity = $item->product->stock_quantity;
                $newQuantity = $oldQuantity + $item->quantity;
                
                $this->productRepository->updateStock($item->product_id, $newQuantity);

                \App\Models\InventoryLog::create([
                    'product_id' => $item->product_id,
                    'order_id' => $order->id,
                    'type' => 'in',
                    'quantity' => $item->quantity,
                    'stock_quantity_after' => $newQuantity,
                    'reason' => 'order_cancelled',
                    'user_id' => auth()->id() ?? $order->customer_id,
                ]);
            }
        }
    }
}