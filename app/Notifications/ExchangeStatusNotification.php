<?php

namespace App\Notifications;

/** Druga strana je označila razmenu kao obavljenu ili neuspešnu */
class ExchangeStatusNotification extends TradeNotification
{
    /** @var bool */
    protected $done;

    public function __construct($offer = null, $actor = null, bool $done = true)
    {
        parent::__construct($offer, $actor);
        $this->done = $done;
    }

    public function kind(): string
    {
        return $this->done ? 'exchange_done' : 'exchange_failed';
    }
}
