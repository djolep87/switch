<?php

namespace App\Notifications;

/** Neko je ostavio komentar o korisniku posle razmene */
class NewCommentNotification extends TradeNotification
{
    /** @var \App\Models\Comment */
    protected $comment;

    public function __construct($offer, $actor, $comment)
    {
        parent::__construct($offer, $actor);
        $this->comment = $comment;
    }

    public function kind(): string
    {
        return 'new_comment';
    }

    protected function extra($notifiable): array
    {
        return [
            'comment_id' => $this->comment->id,
            'comment_product_id' => $this->comment->product_id,
            'preview' => \Illuminate\Support\Str::limit(trim(strip_tags($this->comment->body)), 80),
        ];
    }
}
