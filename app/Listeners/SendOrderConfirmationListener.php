<?php

namespace App\Listeners;

use App\Events\OrderCreatedEvent;
use App\Jobs\SendOrderConfirmationEmail;

class SendOrderConfirmationListener
{
    public function handle(OrderCreatedEvent $event): void
    {
        SendOrderConfirmationEmail::dispatch($event->order);
    }
}