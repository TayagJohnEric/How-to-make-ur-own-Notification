<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * A user can create many posts
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    /**
     * A user can create many comments
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * A user can have many notifications
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
  /**
 * Users that this user is following
 */
public function following()
{
    return $this->belongsToMany(
        User::class,        // Related model
        'follows',          // Pivot table
        'follower_id',      // Foreign key on pivot table for "this user"
        'followed_id'       // Foreign key on pivot table for "related user"
    );
}

/**
 * Users that are following this user
 */
public function followers()
{
    return $this->belongsToMany(
        User::class,        // Related model
        'follows',          // Pivot table
        'followed_id',      // Foreign key on pivot table for "this user"
        'follower_id'       // Foreign key on pivot table for "related user"
    );
}
    
}
