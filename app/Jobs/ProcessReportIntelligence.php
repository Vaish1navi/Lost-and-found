<?php

namespace App\Jobs;

use App\Models\FoundItem;
use App\Models\LostItem;
use App\Services\ImageSimilarityService;
use App\Services\OcrService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessReportIntelligence implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $reportType, public int $reportId)
    {
    }

    public function handle(ImageSimilarityService $imageSimilarity, OcrService $ocr): void
    {
        $model = $this->reportType === 'found' ? FoundItem::class : LostItem::class;
        $report = $model::query()->find($this->reportId);

        if (!$report) {
            return;
        }

        $images = array_values(array_filter(array_merge(
            [$report->cover_image_path],
            $report->image_paths ?? [],
        )));

        $report->forceFill([
            'ai_image_signature' => $imageSimilarity->signature($images),
            'ocr_text' => $ocr->extract($images),
        ])->save();
    }
}
