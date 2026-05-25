<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bookmark extends Model
{
    protected $fillable = [
        'user_id',
        'bookmark_type',
        'bookmark_item_id',
    ];

    protected $casts = [
        'bookmark_type' => 'string',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // MVP helper: resolve bookmarked model dynamically if needed later.
}

