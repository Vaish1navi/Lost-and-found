@csrf

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <x-input-label for="title" value="Item title" />
        <x-text-input id="title" name="title" class="mt-1 block w-full" value="{{ old('title', $item->title ?? '') }}" required placeholder="Keys with blue tag, backpack, headphones..." />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="category_id" value="Category" />
        <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            <option value="">Choose category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="found_date" value="Found date" />
        <x-text-input id="found_date" name="found_date" type="date" class="mt-1 block w-full" value="{{ old('found_date', isset($item) && $item->found_date ? $item->found_date->format('Y-m-d') : '') }}" />
        <x-input-error :messages="$errors->get('found_date')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="description" value="Description" />
        <textarea id="description" name="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="What does it look like? Keep private details for claim verification.">{{ old('description', $item->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="location_name" value="Found location" />
        <x-text-input id="location_name" name="location_name" class="mt-1 block w-full" value="{{ old('location_name', $item->location_name ?? '') }}" placeholder="Cafeteria, parking area, train station..." />
        <x-input-error :messages="$errors->get('location_name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="cover_image_path" value="Photo" />
        <input id="cover_image_path" name="cover_image_path" type="file" accept="image/*" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm" />
        <x-input-error :messages="$errors->get('cover_image_path')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="images" value="Additional photos" />
        <input id="images" name="images[]" type="file" accept="image/*" multiple class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm" />
        <p class="mt-2 text-xs text-slate-500">Upload up to 6 extra angles for smarter matching.</p>
        <x-input-error :messages="$errors->get('images')" class="mt-2" />
        <x-input-error :messages="$errors->get('images.*')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="contact_email" value="Contact email" />
        <x-text-input id="contact_email" name="contact_email" type="email" class="mt-1 block w-full" value="{{ old('contact_email', $item->contact_email ?? auth()->user()->email) }}" />
        <x-input-error :messages="$errors->get('contact_email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="contact_phone" value="Contact phone" />
        <x-text-input id="contact_phone" name="contact_phone" class="mt-1 block w-full" value="{{ old('contact_phone', $item->contact_phone ?? '') }}" />
        <x-input-error :messages="$errors->get('contact_phone')" class="mt-2" />
    </div>

    @isset($item)
        <div>
            <x-input-label for="status" value="Status" />
            <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="open" @selected(old('status', $item->status) === 'open')>Open</option>
                <option value="claimed" @selected(old('status', $item->status) === 'claimed')>Claimed</option>
            </select>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>
    @endisset
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
    <x-primary-button>{{ $buttonText ?? 'Save report' }}</x-primary-button>
    <a href="{{ route('found-items.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Cancel</a>
</div>
