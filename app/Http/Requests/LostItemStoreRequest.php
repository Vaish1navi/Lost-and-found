<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LostItemStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'reward_amount' => ['nullable', 'numeric', 'min:0'],
            'reward_currency' => ['nullable', 'string', 'max:10'],
            'location_name' => ['nullable', 'string', 'max:255'],
            'found_location' => ['nullable', 'string', 'max:255'],
            'return_message' => ['nullable', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'lost_date' => ['nullable', 'date'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'in:open,returned'],
            'cover_image_path' => ['nullable', 'image', 'max:5120'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'max:5120'],
        ];
    }
}

