<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClaimSubmitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lost_item_id' => ['required', 'integer', 'exists:lost_items,id'],
            'found_item_id' => ['required', 'integer', 'exists:found_items,id'],
            'status' => ['nullable', 'string', 'max:50'],
            'verification_questions_answers' => ['nullable', 'array'],
            'verification_questions_answers.*' => ['nullable', 'string', 'max:2000'],
            'proof_image_path' => ['nullable', 'image', 'max:5120'],
        ];
    }
}

