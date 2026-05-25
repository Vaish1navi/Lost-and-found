<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LostItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\LostItem::query()->with('category')->where('user_id', $request->user()->id)->latest();

        $search = (string) $request->query('q', '');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $items = $query->paginate(10)->withQueryString();

        return view('lost-items.index', ['items' => $items]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = \App\Models\Category::query()->orderBy('name')->get();

        return view('lost-items.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\App\Http\Requests\LostItemStoreRequest $request, \App\Services\FileUploadService $uploader, \App\Services\SmartMatchService $matcher)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image_path')) {
            $data['cover_image_path'] = $uploader->upload($request->file('cover_image_path'), 'lost-items/covers');
        }

        $images = $request->file('images', []);
        if ($images !== []) {
            $data['image_paths'] = $uploader->uploadMany($images, 'lost-items/gallery');
            $data['cover_image_path'] = $data['cover_image_path'] ?? $data['image_paths'][0] ?? null;
        }

        unset($data['images']);
        $data['user_id'] = $request->user()->id;
        $data['status'] = $data['status'] ?? 'open';
        $data['qr_code_token'] = (string) Str::uuid();
        $data['search_vector'] = $matcher->vectorize($data['title'] ?? '', $data['description'] ?? '', $data['location_name'] ?? '');

        $item = \App\Models\LostItem::query()->create($data);
        \App\Jobs\ProcessReportIntelligence::dispatch('lost', $item->id);
        $matches = $matcher->notifyForLostItem($item);

        return redirect()->route('lost-items.index')->with('status', 'Lost item report created. '.$matches->count().' possible matches checked.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = \App\Models\LostItem::query()->with('category')->where('id', $id)->firstOrFail();

        return view('lost-items.show', ['item' => $item]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = $this->editableLostItemQuery(request())->where('id', $id)->firstOrFail();
        $categories = \App\Models\Category::query()->orderBy('name')->get();

        return view('lost-items.edit', [
            'item' => $item,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(\App\Http\Requests\LostItemStoreRequest $request, string $id, \App\Services\FileUploadService $uploader)
    {
        $item = $this->editableLostItemQuery($request)->where('id', $id)->firstOrFail();
        $wasReturned = $item->status === 'returned';

        $data = $request->validated();
        if ($request->user()->isAdmin() && ($data['status'] ?? $item->status) === 'returned') {
            $request->validate([
                'found_location' => ['required', 'string', 'max:255'],
                'return_message' => ['nullable', 'string', 'max:1000'],
            ]);

            $data['found_location'] = $request->input('found_location');
            $data['return_message'] = $request->input('return_message')
                ?: "Your lost item was found at {$data['found_location']}. Please come collect your item.";
            $data['returned_at'] = $item->returned_at ?? now();
        }

        if ($request->hasFile('cover_image_path')) {
            $data['cover_image_path'] = $uploader->upload($request->file('cover_image_path'), 'lost-items/covers');
        }

        $images = $request->file('images', []);
        if ($images !== []) {
            $existing = $item->image_paths ?? [];
            $data['image_paths'] = array_values(array_merge($existing, $uploader->uploadMany($images, 'lost-items/gallery')));
            $data['cover_image_path'] = $data['cover_image_path'] ?? $data['image_paths'][0] ?? null;
        }

        unset($data['images']);
        $item->fill($data);
        $item->save();

        if ($request->user()->isAdmin() && ! $wasReturned && $item->status === 'returned') {
            \App\Models\Notification::query()->create([
                'user_id' => $item->user_id,
                'type' => 'admin_updated',
                'data' => [
                    'title' => 'Your lost item was found',
                    'message' => $item->return_message,
                    'found_location' => $item->found_location,
                    'url' => route('lost-items.show', $item),
                ],
            ]);
        }

        $route = $request->user()->isAdmin() ? 'admin.index' : 'lost-items.index';

        return redirect()->route($route)->with('status', 'Lost item report updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = \App\Models\LostItem::query()->where('id', $id)->where('user_id', request()->user()->id)->firstOrFail();
        $item->delete();

        return redirect()->route('lost-items.index')->with('status', 'Lost item report deleted.');
    }

    private function editableLostItemQuery(Request $request): \Illuminate\Database\Eloquent\Builder
    {
        $query = \App\Models\LostItem::query();

        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        return $query;
    }

}
