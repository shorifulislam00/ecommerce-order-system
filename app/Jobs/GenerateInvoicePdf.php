<?php

namespace App\Jobs;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateInvoicePdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function handle(): void
    {
        $pdf = Pdf::loadView('invoices.order', ['order' => $this->order]);
        
        $filename = "invoices/order-{$this->order->order_number}.pdf";
        Storage::disk('local')->put($filename, $pdf->output());
        
        // Store the file path in the order or send via email
        \Log::info("Invoice generated for order: {$this->order->order_number}");
    }
}