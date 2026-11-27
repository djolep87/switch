<?php

namespace App\Notifications;

/** Nova ponuda za razmenu (prima vlasnik oglasa) */
class Notifications extends TradeNotification
{
    protected $mail = true;

    public function kind(): string
    {
        return 'exchange_request';
    }
}
