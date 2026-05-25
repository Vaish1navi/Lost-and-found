<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FoundItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\FoundItem::query()->with('category')->where('user_id', $request->user()->id)->latest();

        $search = (string) $request->query('q', '');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $items = $query->paginate(10)->withQueryString();

        return view('found-items.index', [
            'items' => $items,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = \App\Models\Category::query()->orderBy('name')->get();

        return view('found-items.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\App\Http\Requests\FoundItemStoreRequest $request, \App\Services\FileUploadService $uploader, \App\Services\SmartMatchService $matcher)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image_path')) {
            $data['cover_image_path'] = $uploader->upload($request->file('cover_image_path'), 'found-items/covers');
        }

        $images = $request->file('images', []);
        if ($images !== []) {
            $data['image_paths'] = $uploader->uploadMany($images, 'found-items/gallery');
            $data['cover_image_path'] = $data['cover_image_path'] ?? $data['image_paths'][0] ?? null;
        }

        unset($data['images']);
        $data['user_id'] = $request->user()->id;
        $data['status'] = $data['status'] ?? 'open';
        $data['qr_code_token'] = (string) Str::uuid();
        $data['search_vector'] = $matcher->vectorize($data['title'] ?? '', $data['description'] ?? '', $data['location_name'] ?? '');

        $item = \App\Models\FoundItem::query()->create($data);
        \App\Jobs\ProcessReportIntelligence::dispatch('found', $item->id);
        $matches = $matcher->notifyForFoundItem($item);

        return redirect()->route('found-items.index')->with('status', 'Found item report created. '.$matches->count().' possible matches checked.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = \App\Models\FoundItem::query()->with('category')->where('id', $id)->firstOrFail();

        return view('found-items.show', ['item' => $item]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = \App\Models\FoundItem::query()->where('id', $id)->where('user_id', request()->user()->id)->firstOrFail();
        $categories = \App\Models\Category::query()->orderBy('name')->get();

        return view('found-items.edit', [
            'item' => $item,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(\App\Http\Requests\FoundItemStoreRequest $request, string $id, \App\Services\FileUploadService $uploader)
    {
        $item = \App\Models\FoundItem::query()->where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();

        $data = $request->validated();
        if ($request->hasFile('cover_image_path')) {
            $data['cover_image_path'] = $uploader->upload($request->file('cover_image_path'), 'found-items/covers');
        }

        $images = $request->file('images', []);
        if ($images !== []) {
            $existing = $item->image_paths ?? [];
            $data['image_paths'] = array_values(array_merge($existing, $uploader->uploadMany($images, 'found-items/gallery')));
            $data['cover_image_path'] = $data['cover_image_path'] ?? $data['image_paths'][0] ?? null;
        }

        unset($data['images']);
        $item->fill($data);
        $item->save();

        return redirect()->route('found-items.index')->with('status', 'Found item report updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = \App\Models\FoundItem::query()->where('id', $id)->where('user_id', request()->user()->id)->firstOrFail();
        $item->delete();

        return redirect()->route('found-items.index')->with('status', 'Found item report deleted.');
    }

}
