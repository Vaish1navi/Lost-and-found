<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-gray-100">
                {{ __('My Lost Items') }}
            </h2>
            <a href="{{ route('lost-items.create') }}"
               class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                {{ __('Report Lost') }}
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-xl bg-emerald-50 px-4 py-3 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            <div class="mb-6 rounded-2xl bg-white/70 dark:bg-slate-900/40 backdrop-blur p-5 ring-1 ring-black/5">
                <form method="GET" action="{{ route('lost-items.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div class="w-full sm:max-w-lg">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200" for="q">
                            {{ __('Search') }}
                        </label>
                        <input id="q" name="q" value="{{ request('q') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                               placeholder="{{ __('Title or description...') }}"/>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit"
                                class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">
                            {{ __('Search') }}
                        </button>
                        @if(request()->filled('q'))
                            <a href="{{ route('lost-items.index') }}"
                               class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-800 ring-1 ring-gray-200 hover:bg-gray-50 dark:bg-slate-800 dark:text-slate-100 dark:ring-slate-700 dark:hover:bg-slate-700">
                                {{ __('Clear') }}
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="rounded-2xl bg-white/70 dark:bg-slate-900/40 backdrop-blur p-5 ring-1 ring-black/5">
                @if($items->count() === 0)
                    <div class="text-sm text-slate-600 dark:text-slate-300">
                        {{ __('No lost items found.') }}
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left">
                            <thead class="text-sm text-slate-600 dark:text-slate-300">
                                <tr>
                                    <th class="py-3 pr-6">{{ __('Item') }}</th>
                                    <th class="py-3 pr-6">{{ __('Category') }}</th>
                                    <th class="py-3 pr-6">{{ __('Status') }}</th>
                                    <th class="py-3 pr-6">{{ __('Date') }}</th>
                                    <th class="py-3">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60">
                                @foreach($items as $item)
                                    @php
                                        $isClosed = $item->status === 'returned';
                                        $statusLabel = $isClosed ? 'Closed' : 'Open';
                                        $statusHelp = $isClosed
                                            ? 'Closed: this lost request has been completed.'
                                            : 'Open: this lost request is still active.';
                                    @endphp
                                    <tr class="align-top">
                                        <td class="py-4 pr-6">
                                            <div class="flex items-center gap-3">
                                                <div class="h-12 w-12 rounded-lg overflow-hidden bg-slate-200 dark:bg-slate-800 ring-1 ring-black/5">
                                                    @if($item->cover_image_path)
                                                        <img src="{{ asset('storage/'.$item->cover_image_path) }}" alt="{{ $item->title }}" class="h-full w-full object-cover" />
                                                    @else
                                                        <div class="h-full w-full flex items-center justify-center text-xs text-slate-500">—</div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="font-semibold text-slate-900 dark:text-slate-100">{{ $item->title }}</div>
                                                    @if(!empty($item->description))
                                                        <div class="text-xs text-slate-500 dark:text-slate-300 line-clamp-2">{{ 
                                                            
                                                        Str::limit($item->description, 80)
                                                    }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 pr-6 text-sm text-slate-700 dark:text-slate-200">
                                            {{ $item->category->name ?? '—' }}
                                        </td>
                                        <td class="py-4 pr-6 text-sm text-slate-700 dark:text-slate-200">
                                            <a href="{{ route('lost-items.show', $item->id) }}" title="{{ $statusHelp }}" class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 transition hover:-translate-y-0.5 {{ $isClosed ? 'bg-emerald-50 text-emerald-700 ring-emerald-100 dark:bg-emerald-500/10 dark:text-emerald-200 dark:ring-emerald-500/20' : 'bg-blue-50 text-blue-700 ring-blue-100 dark:bg-blue-500/10 dark:text-blue-200 dark:ring-blue-500/20' }}">
                                                {{ $statusLabel }}
                                            </a>
                                        </td>
                                        <td class="py-4 pr-6 text-sm text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                            {{ optional($item->created_at)->toDateString() }}
                                        </td>
                                        <td class="py-4">
                                            <div class="flex flex-wrap gap-2">
                                                <a href="{{ route('lost-items.edit', $item->id) }}"
                                                   class="inline-flex items-center rounded-md bg-white px-3 py-2 text-xs font-semibold ring-1 ring-gray-200 hover:bg-gray-50 dark:bg-slate-800 dark:text-slate-100 dark:ring-slate-700 dark:hover:bg-slate-700">
                                                    {{ __('Edit') }}
                                                </a>
                                                <a href="{{ route('lost-items.show', $item->id) }}"
                                                   class="inline-flex items-center rounded-md bg-gray-900 px-3 py-2 text-xs font-semibold text-white hover:bg-gray-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">
                                                    {{ __('View') }}
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $items->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

