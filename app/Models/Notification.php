<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'related_entity_type',
        'related_entity_id',
        'read_at',
    ];

    /**
     * A notification belongs to a user (the recipient)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * A notification can be related to different models (Post, Comment, etc.)
     */
    public function relatedEntity()
    {
        return $this->morphTo();
    }
}
