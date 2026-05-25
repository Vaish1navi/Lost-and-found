<?php

namespace App\Services;

class OcrService
{
    /**
     * Provider-ready placeholder. Wire to Textract, Tesseract, or a vision API in production.
     *
     * @param  array<int, string>  $imagePaths
     */
    public function extract(array $imagePaths): string
    {
        return collect($imagePaths)
            ->map(fn (string $path) => pathinfo($path, PATHINFO_FILENAME))
            ->implode(' ');
    }
}
