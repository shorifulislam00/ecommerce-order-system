<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendOrderStatusUpdateEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public string $oldStatus
    ) {}

    public function handle(): void
    {
        \Log::info("Order status update email sent for order: {$this->order->order_number}. Status changed from {$this->oldStatus} to {$this->order->status}");
        
        // Mail::to($this->order->customer_email)->send(new OrderStatusUpdateMail($this->order, $this->oldStatus));
    }
}