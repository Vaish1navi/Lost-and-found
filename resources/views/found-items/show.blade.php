<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-slate-900">{{ $item->title }}</h2>
            <div class="flex flex-wrap gap-2">
                @if($item->user_id === auth()->id() || auth()->user()->isAdmin())
                    @if($item->status !== 'claimed')
                        <form method="POST" action="{{ route('found-items.mark-claimed', $item) }}">
                            @csrf
                            <button class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                Mark collected
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('found-items.edit', $item) }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Edit</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto grid max-w-6xl gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            @if (session('status'))
                <div class="lg:col-span-3 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700 ring-1 ring-emerald-100">
                    {{ session('status') }}
                </div>
            @endif

            <div class="lg:col-span-2 rounded-2xl bg-white/85 p-6 shadow-sm ring-1 ring-black/5 backdrop-blur">
                <div class="aspect-video overflow-hidden rounded-xl bg-slate-100">
                    @if($item->cover_image_path)
                        <img src="{{ asset('storage/'.$item->cover_image_path) }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center text-slate-500">No photo uploaded</div>
                    @endif
                </div>
                <p class="mt-6 whitespace-pre-line text-slate-700">{{ $item->description ?: 'No description provided.' }}</p>
            </div>

            <aside class="rounded-2xl bg-white/85 p-6 shadow-sm ring-1 ring-black/5 backdrop-blur">
                <dl class="space-y-4 text-sm">
                    <div><dt class="font-semibold text-slate-900">Category</dt><dd class="text-slate-600">{{ $item->category->name ?? 'Not set' }}</dd></div>
                    <div><dt class="font-semibold text-slate-900">Status</dt><dd class="text-slate-600">{{ $item->status === 'claimed' ? 'Closed' : 'Open' }}</dd></div>
                    <div><dt class="font-semibold text-slate-900">Found date</dt><dd class="text-slate-600">{{ $item->found_date ? $item->found_date->toFormattedDateString() : 'Not set' }}</dd></div>
                    <div><dt class="font-semibold text-slate-900">Location</dt><dd class="text-slate-600">{{ $item->location_name ?: 'Not set' }}</dd></div>
                    <div><dt class="font-semibold text-slate-900">Contact</dt><dd class="text-slate-600">{{ $item->contact_email ?: 'No email' }}<br>{{ $item->contact_phone ?: 'No phone' }}</dd></div>
                </dl>
            </aside>
        </div>
    </div>
</x-app-layout>
