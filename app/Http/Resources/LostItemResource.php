<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class LostItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'reward_amount' => $this->reward_amount,
            'reward_currency' => $this->reward_currency,
            'location_name' => $this->location_name,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'lost_date' => optional($this->lost_date)->toDateString(),
            'cover_image_url' => $this->cover_image_path ? Storage::disk('public')->url($this->cover_image_path) : null,
            'images' => collect($this->image_paths ?? [])->map(fn (string $path) => Storage::disk('public')->url($path))->values(),
            'category' => CategoryResource::make($this->whenLoaded('category')),
            'owner' => [
                'id' => $this->whenLoaded('user', fn () => $this->user->id),
                'name' => $this->whenLoaded('user', fn () => $this->user->name),
            ],
            'created_at' => optional($this->created_at)->toIso8601String(),
        ];
    }
}
