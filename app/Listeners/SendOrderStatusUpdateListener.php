<?php

namespace App\Listeners;

use App\Events\OrderStatusUpdatedEvent;
use App\Jobs\SendOrderStatusUpdateEmail;

class SendOrderStatusUpdateListener
{
    public function handle(OrderStatusUpdatedEvent $event): void
    {
        SendOrderStatusUpdateEmail::dispatch($event->order, $event->oldStatus);
    }
}