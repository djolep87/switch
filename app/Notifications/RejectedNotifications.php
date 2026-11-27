<?php

namespace App\Notifications;

/** Ponuda je odbijena (prima onaj ko je poslao ponudu) */
class RejectedNotifications extends TradeNotification
{
    protected $mail = true;

    public function kind(): string
    {
        return 'exchange_rejected';
    }
}
