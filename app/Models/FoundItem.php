<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FoundItem extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'location_name',
        'latitude',
        'longitude',
        'found_date',
        'contact_email',
        'contact_phone',
        'status',
        'cover_image_path',
        'image_paths',
        'search_vector',
        'ai_image_signature',
        'ocr_text',
        'qr_code_token',
        'is_featured',
        'moderated_at',
        'moderation_status',
    ];

    protected $casts = [
        'found_date' => 'date',
        'image_paths' => 'array',
        'search_vector' => 'array',
        'ai_image_signature' => 'array',
        'is_featured' => 'boolean',
        'moderated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class, 'found_item_id');
    }

    public function latestClaim(): HasOne
    {
        return $this->hasOne(Claim::class, 'found_item_id')->latest('created_at');
    }
}
