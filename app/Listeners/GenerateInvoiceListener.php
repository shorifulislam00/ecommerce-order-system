<?php

namespace App\Listeners;

use App\Events\OrderCreatedEvent;
use App\Jobs\GenerateInvoicePdf;

class GenerateInvoiceListener
{
    public function handle(OrderCreatedEvent $event): void
    {
        GenerateInvoicePdf::dispatch($event->order);
    }
}