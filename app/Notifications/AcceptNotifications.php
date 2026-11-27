<?php

namespace App\Notifications;

/** Ponuda je prihvaćena (prima onaj ko je poslao ponudu) */
class AcceptNotifications extends TradeNotification
{
    protected $mail = true;

    public function kind(): string
    {
        return 'exchange_accepted';
    }
}
