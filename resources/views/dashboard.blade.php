<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-bold uppercase text-blue-700">FindIt Command Center</p>
                <h2 class="mt-1 text-2xl font-black tracking-tight text-slate-950">
                    Welcome back, {{ auth()->user()->name }}
                </h2>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('lost-items.create') }}" class="rounded-full bg-slate-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-lg shadow-slate-950/15">Report lost</a>
                <a href="{{ route('found-items.create') }}" class="rounded-full bg-blue-600 px-5 py-2.5 text-sm font-extrabold text-white shadow-lg shadow-blue-600/20">Report found</a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @php
                $stats = [
                    ['label' => 'My Lost Items', 'value' => \App\Models\LostItem::query()->where('user_id', auth()->id())->count(), 'tone' => 'from-blue-600 to-indigo-600'],
                    ['label' => 'My Found Items', 'value' => \App\Models\FoundItem::query()->where('user_id', auth()->id())->count(), 'tone' => 'from-emerald-500 to-teal-600'],
                    ['label' => 'My Claims', 'value' => \App\Models\Claim::query()->where('claimed_by_user_id', auth()->id())->count(), 'tone' => 'from-sky-500 to-blue-600'],
                    ['label' => 'Bookmarks', 'value' => \App\Models\Bookmark::query()->where('user_id', auth()->id())->count(), 'tone' => 'from-amber-400 to-emerald-500'],
                ];

                $recentLost = \App\Models\LostItem::query()->with('category')->where('user_id', auth()->id())->latest()->limit(4)->get();
                $recentFound = \App\Models\FoundItem::query()->with('category')->where('user_id', auth()->id())->latest()->limit(4)->get();
            @endphp

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($stats as $stat)
                    <div class="overflow-hidden rounded-[1.75rem] border border-white/70 bg-white/80 p-5 shadow-xl shadow-slate-900/5 backdrop-blur">
                        <div class="h-1.5 w-20 rounded-full bg-gradient-to-r {{ $stat['tone'] }}"></div>
                        <p class="mt-5 text-sm font-bold text-slate-500">{{ $stat['label'] }}</p>
                        <p class="mt-2 text-4xl font-black text-slate-950">{{ $stat['value'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <section class="lg:col-span-2 rounded-[2rem] border border-white/70 bg-white/80 p-6 shadow-xl shadow-slate-900/5 backdrop-blur">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-bold uppercase text-blue-700">Reports</p>
                            <h3 class="mt-1 text-xl font-black text-slate-950">Your active recovery board</h3>
                        </div>
                        <a href="{{ route('lost-items.index') }}" class="text-sm font-extrabold text-blue-700">View all</a>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        @forelse($recentLost->merge($recentFound)->sortByDesc('created_at')->take(6) as $item)
                            @php
                                $isLostReport = $item instanceof \App\Models\LostItem;
                                $isClosed = $isLostReport ? $item->status === 'returned' : $item->status === 'claimed';
                                $statusLabel = $isClosed ? 'Closed' : 'Open';
                                $statusHelp = $isClosed
                                    ? 'Closed: this report has been completed.'
                                    : 'Open: this report is still active.';
                                $statusUrl = $isLostReport ? route('lost-items.show', $item) : route('found-items.show', $item);
                            @endphp
                            <article class="rounded-3xl bg-slate-50 p-4 ring-1 ring-slate-200">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-black uppercase text-slate-400">{{ $item->category->name ?? 'Report' }}</p>
                                        <h4 class="mt-1 font-black text-slate-950">{{ $item->title }}</h4>
                                    </div>
                                    <a href="{{ $statusUrl }}" title="{{ $statusHelp }}" class="rounded-full px-3 py-1 text-xs font-black uppercase transition hover:-translate-y-0.5 {{ $isClosed ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-100' }}">{{ $statusLabel }}</a>
                                </div>
                                <p class="mt-3 text-sm font-semibold text-slate-500">{{ $item->location_name ?? 'Location hidden' }}</p>
                            </article>
                        @empty
                            <div class="md:col-span-2 rounded-3xl bg-slate-50 p-8 text-center ring-1 ring-slate-200">
                                <p class="font-bold text-slate-500">No reports yet. Create one to start matching.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-[2rem] border border-white/70 bg-white/80 p-6 shadow-xl shadow-slate-900/5 backdrop-blur">
                    <p class="text-sm font-bold uppercase text-emerald-700">Notifications</p>
                    <h3 class="mt-1 text-xl font-black text-slate-950">Match alerts</h3>

                    <div class="mt-5 space-y-3">
                        @php
                            $notifications = \App\Models\Notification::query()->where('user_id', auth()->id())->latest()->limit(8)->get();
                        @endphp

                        @forelse($notifications as $notification)
                            <div class="rounded-3xl bg-slate-50 p-4 ring-1 ring-slate-200">
                                <p class="text-sm font-black text-slate-950">{{ $notification->data['title'] ?? $notification->type }}</p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">{{ $notification->data['message'] ?? '' }}</p>
                                @if(!empty($notification->data['url']))
                                    <a href="{{ $notification->data['url'] }}" class="mt-3 inline-flex text-xs font-black text-blue-700">Open match</a>
                                @endif
                            </div>
                        @empty
                            <p class="rounded-3xl bg-slate-50 p-5 text-sm font-semibold text-slate-500 ring-1 ring-slate-200">No alerts yet.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
