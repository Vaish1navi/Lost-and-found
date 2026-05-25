<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold text-slate-900">My Found Items</h2>
            <a href="{{ route('found-items.create') }}" class="rounded-md bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-500">Report Found</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-xl bg-emerald-50 px-4 py-3 text-emerald-800 ring-1 ring-emerald-200">{{ session('status') }}</div>
            @endif

            <form method="GET" action="{{ route('found-items.index') }}" class="mb-6 rounded-2xl bg-white/85 p-5 shadow-sm ring-1 ring-black/5 backdrop-blur">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <x-input-label for="q" value="Search found reports" />
                        <x-text-input id="q" name="q" value="{{ request('q') }}" class="mt-1 block w-full" placeholder="Title or description..." />
                    </div>
                    <x-primary-button>Search</x-primary-button>
                    @if(request()->filled('q'))
                        <a href="{{ route('found-items.index') }}" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Clear</a>
                    @endif
                </div>
            </form>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                @forelse($items as $item)
                    @php
                        $isClosed = $item->status === 'claimed';
                        $statusLabel = $isClosed ? 'Closed' : 'Open';
                        $statusHelp = $isClosed
                            ? 'Closed: this found report has been collected.'
                            : 'Open: this found report is still active.';
                    @endphp
                    <article class="overflow-hidden rounded-2xl bg-white/85 shadow-sm ring-1 ring-black/5 backdrop-blur">
                        <a href="{{ route('found-items.show', $item) }}" class="block aspect-[4/3] bg-slate-100">
                            @if($item->cover_image_path)
                                <img src="{{ asset('storage/'.$item->cover_image_path) }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full items-center justify-center text-slate-500">No photo</div>
                            @endif
                        </a>
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-semibold text-slate-900">{{ $item->title }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ $item->category->name ?? 'Uncategorized' }}</p>
                                </div>
                                <a href="{{ route('found-items.show', $item) }}" title="{{ $statusHelp }}" class="rounded-full px-3 py-1 text-xs font-semibold transition hover:-translate-y-0.5 {{ $isClosed ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-100' }}">{{ $statusLabel }}</a>
                            </div>
                            <p class="mt-3 line-clamp-2 text-sm text-slate-600">{{ $item->description ?: 'No description provided.' }}</p>
                            <div class="mt-5 flex items-center justify-between gap-3">
                                <span class="text-xs text-slate-500">{{ $item->location_name ?: 'Location not set' }}</span>
                                <a href="{{ route('found-items.edit', $item) }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">Edit</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl bg-white/85 p-8 text-slate-600 shadow-sm ring-1 ring-black/5 md:col-span-2 xl:col-span-3">
                        No found items yet.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">{{ $items->links() }}</div>
        </div>
    </div>
</x-app-layout>
