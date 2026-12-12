<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'house_post_id',
        'title',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function housePost(): BelongsTo
    {
        return $this->belongsTo(HousePost::class);
    }

    /**
     * Notify all active users (except the publisher) that a post is published.
     */
    public static function notifyPostPublished(HousePost $post): void
    {
        $title = 'New house available';
        $message = 'A new house post "'
            . optional($post->house)->title
            . '" has been published.';

        User::where('status', 'active')
            ->where('id', '!=', $post->user_id)
            ->pluck('id')
            ->each(function ($userId) use ($post, $title, $message) {
                self::firstOrCreate(
                    [
                        'user_id' => $userId,
                        'house_post_id' => $post->id,
                    ],
                    [
                        'title' => $title,
                        'message' => $message,
                    ]
                );
            });
    }
}
