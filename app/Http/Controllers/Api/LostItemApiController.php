<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LostItemStoreRequest;
use App\Http\Resources\LostItemResource;
use App\Jobs\ProcessReportIntelligence;
use App\Models\LostItem;
use App\Repositories\ReportSearchRepository;
use App\Services\FileUploadService;
use App\Services\SmartMatchService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LostItemApiController extends Controller
{
    public function index(Request $request, ReportSearchRepository $reports)
    {
        return LostItemResource::collection($reports->lost($request));
    }

    public function store(LostItemStoreRequest $request, FileUploadService $uploader, SmartMatchService $matcher)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image_path')) {
            $data['cover_image_path'] = $uploader->upload($request->file('cover_image_path'), 'lost-items/covers');
        }

        if ($request->file('images', []) !== []) {
            $data['image_paths'] = $uploader->uploadMany($request->file('images'), 'lost-items/gallery');
            $data['cover_image_path'] = $data['cover_image_path'] ?? $data['image_paths'][0] ?? null;
        }

        unset($data['images']);
        $data['user_id'] = $request->user()->id;
        $data['status'] = $data['status'] ?? 'open';
        $data['qr_code_token'] = (string) Str::uuid();
        $data['search_vector'] = $matcher->vectorize($data['title'], $data['description'] ?? '', $data['location_name'] ?? '');

        $item = LostItem::query()->create($data);
        ProcessReportIntelligence::dispatch('lost', $item->id);
        $matcher->notifyForLostItem($item);

        return LostItemResource::make($item->load(['category', 'user']))->response()->setStatusCode(201);
    }

    public function show(LostItem $lostItem)
    {
        return LostItemResource::make($lostItem->load(['category', 'user']));
    }
}
