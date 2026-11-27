<?php

namespace App\Notifications;

use App\Support\NotificationPresenter;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Osnova za obaveštenja o razmeni. Čuva samo podatke (ko, koja ponuda, koji oglasi);
 * naslov i tekst pravi NotificationPresenter, pa su uvek ispravni i jednaki u
 * meniju, na stranici obaveštenja i u emailu.
 */
abstract class TradeNotification extends Notification
{
    use Queueable;

    /** @var \App\Models\Offer|null */
    protected $offer;

    /** @var \App\Models\User|null */
    protected $actor;

    /** Da li se šalje i email */
    protected $mail = false;

    public function __construct($offer = null, $actor = null)
    {
        $this->offer = $offer;
        $this->actor = $actor;
    }

    abstract public function kind(): string;

    public function via($notifiable)
    {
        return $this->mail ? ['database', 'mail'] : ['database'];
    }

    public function toArray($notifiable)
    {
        $offer = $this->offer;
        $data = [
            'type' => $this->kind(),
            'actor_id' => $this->actor ? $this->actor->id : null,
            'actor_name' => $this->actor ? trim($this->actor->firstName) : null,
            'offer_id' => $offer ? $offer->id : null,
            'product_name' => $offer && $offer->product ? $offer->product->name : null,
            'offer_product_name' => $offer && $offer->sendproduct ? $offer->sendproduct->name : null,
            'recipient_is_offerer' => $offer ? (int) $offer->user_id === (int) $notifiable->id : null,
        ] + $this->extra($notifiable);

        // Gotov tekst za stare prikaze i kao rezerva
        $presented = NotificationPresenter::fromData($data);
        $data['title'] = $presented['title'];
        $data['message'] = $presented['message'];
        $data['url'] = $presented['url'];

        return $data;
    }

    protected function extra($notifiable): array
    {
        return [];
    }

    public function toMail($notifiable)
    {
        $p = NotificationPresenter::fromData($this->toArray($notifiable));

        return (new MailMessage)
            ->subject($p['title'])
            ->greeting('Zdravo ' . trim($notifiable->firstName) . ',')
            ->line($p['message'])
            ->action($p['action'] ?? 'Pogledaj', url($p['url']))
            ->line('Hvala što razmenjuješ na Trange Frange.')
            ->salutation("Pozdrav,\n\n**Trange Frange**");
    }
}
