<?php

namespace App\Services;

class ImageSimilarityService
{
    /**
     * Provider-ready placeholder for perceptual hashes or vision embeddings.
     *
     * @param  array<int, string>  $imagePaths
     * @return array<string, mixed>
     */
    public function signature(array $imagePaths): array
    {
        return [
            'provider' => config('services.vision.provider', 'local-placeholder'),
            'hashes' => array_map(fn (string $path) => hash('sha256', $path), $imagePaths),
        ];
    }
}
