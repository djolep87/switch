<?php

namespace App\Notifications;

/**
 * Nova poruka u razgovoru. Ne pravi se novo obaveštenje za svaku poruku:
 * dok je obaveštenje za razgovor nepročitano, samo se ažurira (vidi Notify::message).
 */
class NewMessageNotification extends TradeNotification
{
    /** @var string */
    protected $preview;

    public function __construct($offer, $actor, string $preview)
    {
        parent::__construct($offer, $actor);
        $this->preview = $preview;
    }

    public function kind(): string
    {
        return 'new_message';
    }

    protected function extra($notifiable): array
    {
        return ['preview' => $this->preview, 'count' => 1];
    }
}
