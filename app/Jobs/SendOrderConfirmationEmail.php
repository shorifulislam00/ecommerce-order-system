<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function handle(): void
    {
        // In a real application, you would send an actual email
        // For this example, we'll just log it
        \Log::info("Order confirmation email sent for order: {$this->order->order_number}");
        
        // Example email sending:
        // Mail::to($this->order->customer_email)->send(new OrderConfirmationMail($this->order));
    }
}