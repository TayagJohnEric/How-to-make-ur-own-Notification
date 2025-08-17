<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Comment extends Model
{
use HasFactory;

    protected $fillable = [
        'post_id',
        'user_id',
        'body',
    ];

    /**
     * A comment belongs to a post
     */
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * A comment belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * A comment may have many notifications
     * (polymorphic relation: notifications can belong to posts OR comments)
     */
    public function notifications()
    {
        return $this->morphMany(Notification::class, 'related_entity');
    }
}
