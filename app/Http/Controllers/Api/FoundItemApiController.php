<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FoundItemStoreRequest;
use App\Http\Resources\FoundItemResource;
use App\Jobs\ProcessReportIntelligence;
use App\Models\FoundItem;
use App\Repositories\ReportSearchRepository;
use App\Services\FileUploadService;
use App\Services\SmartMatchService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FoundItemApiController extends Controller
{
    public function index(Request $request, ReportSearchRepository $reports)
    {
        return FoundItemResource::collection($reports->found($request));
    }

    public function store(FoundItemStoreRequest $request, FileUploadService $uploader, SmartMatchService $matcher)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image_path')) {
            $data['cover_image_path'] = $uploader->upload($request->file('cover_image_path'), 'found-items/covers');
        }

        if ($request->file('images', []) !== []) {
            $data['image_paths'] = $uploader->uploadMany($request->file('images'), 'found-items/gallery');
            $data['cover_image_path'] = $data['cover_image_path'] ?? $data['image_paths'][0] ?? null;
        }

        unset($data['images']);
        $data['user_id'] = $request->user()->id;
        $data['status'] = $data['status'] ?? 'open';
        $data['qr_code_token'] = (string) Str::uuid();
        $data['search_vector'] = $matcher->vectorize($data['title'], $data['description'] ?? '', $data['location_name'] ?? '');

        $item = FoundItem::query()->create($data);
        ProcessReportIntelligence::dispatch('found', $item->id);
        $matcher->notifyForFoundItem($item);

        return FoundItemResource::make($item->load(['category', 'user']))->response()->setStatusCode(201);
    }

    public function show(FoundItem $foundItem)
    {
        return FoundItemResource::make($foundItem->load(['category', 'user']));
    }
}
