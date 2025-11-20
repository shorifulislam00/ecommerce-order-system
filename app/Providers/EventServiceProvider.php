<?php

namespace App\Providers;

use App\Events\LowStockAlertEvent;
use App\Events\OrderCancelledEvent;
use App\Events\OrderCreatedEvent;
use App\Events\OrderStatusUpdatedEvent;
use App\Listeners\CreateLowStockAlertListener;
use App\Listeners\GenerateInvoiceListener;
use App\Listeners\SendOrderConfirmationListener;
use App\Listeners\SendOrderStatusUpdateListener;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        OrderCreatedEvent::class => [
            SendOrderConfirmationListener::class,
            GenerateInvoiceListener::class,
        ],
        OrderStatusUpdatedEvent::class => [
            SendOrderStatusUpdateListener::class,
        ],
        OrderCancelledEvent::class => [
            // Additional cancellation handlers can be added here
        ],
        LowStockAlertEvent::class => [
            CreateLowStockAlertListener::class,
        ],
    ];

    public function boot(): void
    {
        //
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}