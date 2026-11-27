<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversationState extends Model
{
    protected $fillable = ['offer_id', 'user_id', 'cleared_until_id'];

    protected $casts = [
        'cleared_until_id' => 'integer',
    ];

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
}
