<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function store(\App\Http\Requests\ClaimSubmitRequest $request)
    {
        $data = $request->validated();

        // Upload proof image if provided
        if ($request->hasFile('proof_image_path')) {
            $uploader = new \App\Services\FileUploadService();
            $data['proof_image_path'] = $uploader->upload($request->file('proof_image_path'), 'claims/proofs');
        }

        $claim = \App\Models\Claim::query()->create([
            'claimed_by_user_id' => $request->user()->id,
            'lost_item_id' => $data['lost_item_id'],
            'found_item_id' => $data['found_item_id'],
            'status' => $data['status'] ?? 'pending',
            'proof_image_path' => $data['proof_image_path'] ?? null,
            'verification_questions_answers' => $data['verification_questions_answers'] ?? null,
        ]);


        return redirect()->route('dashboard')->with('status', 'Claim submitted successfully.');
    }
}

