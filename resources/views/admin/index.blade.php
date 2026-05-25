<x-app-layout>
    <div class="px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <div class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-black uppercase text-blue-700 ring-1 ring-blue-100">
                        Admin account
                    </div>
                    <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-950">FindIt Trust & Safety</h1>
                    <p class="mt-2 max-w-2xl text-sm font-semibold text-slate-500">Close reports after items are collected, moderate activity, and keep the portal status clear for everyone.</p>
                </div>
                <div class="rounded-2xl bg-white/80 px-4 py-3 text-sm font-bold text-slate-600 ring-1 ring-slate-200">
                    Logged in as {{ auth()->user()->name }} · {{ auth()->user()->role }}
                </div>
            </div>

            @if (session('status'))
                <div class="mt-6 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700 ring-1 ring-emerald-100">
                    {{ session('status') }}
                </div>
            @endif

            @php
                $users = \App\Models\User::query()->orderBy('name')->get(['id', 'name', 'email', 'role', 'created_at']);
                $cards = [
                    ['label' => 'Users', 'value' => \App\Models\User::query()->count(), 'tone' => 'from-blue-600 to-indigo-600'],
                    ['label' => 'Open Lost', 'value' => \App\Models\LostItem::query()->where('status', 'open')->count(), 'tone' => 'from-sky-500 to-blue-600'],
                    ['label' => 'Open Found', 'value' => \App\Models\FoundItem::query()->where('status', 'open')->count(), 'tone' => 'from-emerald-500 to-teal-600'],
                    ['label' => 'Closed Reports', 'value' => \App\Models\LostItem::query()->where('status', 'returned')->count() + \App\Models\FoundItem::query()->where('status', 'claimed')->count(), 'tone' => 'from-amber-400 to-emerald-500'],
                ];

                $lostReports = \App\Models\LostItem::query()->with(['category', 'user'])->latest()->limit(10)->get();
                $foundReports = \App\Models\FoundItem::query()->with(['category', 'user'])->latest()->limit(10)->get();
            @endphp

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($cards as $card)
                    @if($card['label'] === 'Users')
                        <a href="#admin-users" title="Click to view all registered users and email addresses" class="rounded-[1.75rem] border border-white/70 bg-white/80 p-5 shadow-xl shadow-slate-900/5 backdrop-blur transition hover:-translate-y-0.5 hover:ring-2 hover:ring-blue-200">
                            <div class="h-1.5 w-20 rounded-full bg-gradient-to-r {{ $card['tone'] }}"></div>
                            <p class="mt-5 text-sm font-bold text-slate-500">{{ $card['label'] }}</p>
                            <p class="mt-2 text-4xl font-black text-slate-950">{{ $card['value'] }}</p>
                        </a>
                    @else
                        <div class="rounded-[1.75rem] border border-white/70 bg-white/80 p-5 shadow-xl shadow-slate-900/5 backdrop-blur">
                            <div class="h-1.5 w-20 rounded-full bg-gradient-to-r {{ $card['tone'] }}"></div>
                            <p class="mt-5 text-sm font-bold text-slate-500">{{ $card['label'] }}</p>
                            <p class="mt-2 text-4xl font-black text-slate-950">{{ $card['value'] }}</p>
                        </div>
                    @endif
                @endforeach
            </div>

            <details id="admin-users" class="mt-8 rounded-[2rem] border border-white/70 bg-white/80 p-6 shadow-xl shadow-slate-900/5 backdrop-blur">
                <summary class="cursor-pointer list-none text-sm font-black uppercase text-blue-700" title="Click to show registered user names and email addresses">
                    Users logged into this website · {{ $users->count() }} registered
                </summary>

                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-xs font-black uppercase text-slate-500">
                            <tr>
                                <th class="py-3 pr-6">Name</th>
                                <th class="py-3 pr-6">Email</th>
                                <th class="py-3 pr-6">Role</th>
                                <th class="py-3">Joined</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/70">
                            @foreach($users as $user)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 pr-6 font-bold text-slate-900">{{ $user->name }}</td>
                                    <td class="py-3 pr-6 text-slate-600">
                                        <a href="mailto:{{ $user->email }}" class="font-semibold text-blue-700 hover:text-blue-900" title="Email {{ $user->email }}">{{ $user->email }}</a>
                                    </td>
                                    <td class="py-3 pr-6 text-slate-600">{{ ucfirst($user->role ?? 'user') }}</td>
                                    <td class="py-3 text-slate-500">{{ optional($user->created_at)->toDateString() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>

            <div class="mt-8 grid gap-6 xl:grid-cols-2">
                <section class="rounded-[2rem] border border-white/70 bg-white/80 p-6 shadow-xl shadow-slate-900/5 backdrop-blur">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-black uppercase text-blue-700">Lost reports</p>
                            <h2 class="mt-1 text-xl font-black text-slate-950">Mark returned when owner collects</h2>
                        </div>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse($lostReports as $item)
                            @php
                                $isClosed = $item->status === 'returned';
                                $statusLabel = $isClosed ? 'Closed' : 'Open';
                                $statusHelp = $isClosed
                                    ? 'Closed: this lost request has been completed and the owner was notified.'
                                    : 'Open: this lost request is still active.';
                            @endphp
                            <div class="rounded-3xl bg-slate-50 p-4 ring-1 ring-slate-200">
                                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-sm font-black text-slate-950">{{ $item->title }}</p>
                                            <a href="{{ route('lost-items.show', $item) }}" title="{{ $statusHelp }}" class="rounded-full px-3 py-1 text-xs font-black uppercase transition hover:-translate-y-0.5 {{ $isClosed ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-100' }}">
                                                {{ $statusLabel }}
                                            </a>
                                        </div>
                                        <p class="mt-1 text-xs font-semibold text-slate-500">
                                            {{ $item->category->name ?? 'Uncategorized' }} · {{ $item->location_name ?? 'No location' }} · Owner: {{ $item->user->name ?? 'Unknown' }}
                                        </p>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('lost-items.show', $item) }}" class="rounded-xl bg-white px-3 py-2 text-xs font-black text-slate-700 ring-1 ring-slate-200 hover:bg-slate-100">View</a>
                                        <a href="{{ route('lost-items.edit', $item) }}" class="rounded-xl bg-white px-3 py-2 text-xs font-black text-slate-700 ring-1 ring-slate-200 hover:bg-slate-100">Edit</a>
                                        @if($item->status !== 'returned')
                                            <a href="#close-lost-{{ $item->id }}" class="rounded-xl bg-red-600 px-3 py-2 text-xs font-black text-white hover:bg-red-700">Close</a>
                                        @endif
                                    </div>
                                </div>

                                @if($item->status !== 'returned')
                                    <details id="close-lost-{{ $item->id }}" class="mt-4 rounded-2xl bg-white p-4 ring-1 ring-slate-200">
                                        <summary class="cursor-pointer list-none rounded-xl bg-red-50 px-4 py-3 text-xs font-black uppercase text-red-700 ring-1 ring-red-100 hover:bg-red-100">
                                            Close this request
                                        </summary>

                                        <form method="POST" action="{{ route('admin.lost-items.close', $item) }}" class="mt-4">
                                            @csrf

                                            <div class="grid gap-4 md:grid-cols-2">
                                                <div>
                                                    <x-input-label for="found_location_{{ $item->id }}" value="Found / pickup location" />
                                                    <x-text-input id="found_location_{{ $item->id }}" name="found_location" class="mt-1 block w-full" value="{{ old('found_location') }}" required placeholder="Security desk, library office..." />
                                                    <x-input-error :messages="$errors->get('found_location')" class="mt-2" />
                                                </div>

                                                <div class="md:col-span-2">
                                                    <x-input-label for="return_message_{{ $item->id }}" value="Close description / message to owner" />
                                                    <textarea id="return_message_{{ $item->id }}" name="return_message" rows="3" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required placeholder="Your lost item was found at the security desk. Please come collect it during office hours.">{{ old('return_message') }}</textarea>
                                                    <x-input-error :messages="$errors->get('return_message')" class="mt-2" />
                                                </div>
                                            </div>

                                            <div class="mt-4 flex justify-end">
                                                <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-xs font-black text-white hover:bg-red-700">
                                                    Close
                                                </button>
                                            </div>
                                        </form>
                                    </details>
                                @elseif($item->found_location || $item->return_message)
                                    <div class="mt-4 rounded-2xl bg-emerald-50 p-4 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-100">
                                        <p><span class="font-black">Pickup:</span> {{ $item->found_location ?? 'Not recorded' }}</p>
                                        <p class="mt-1"><span class="font-black">Message:</span> {{ $item->return_message ?? 'Not recorded' }}</p>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="rounded-3xl bg-slate-50 p-5 text-sm font-semibold text-slate-500 ring-1 ring-slate-200">No lost reports yet.</p>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-[2rem] border border-white/70 bg-white/80 p-6 shadow-xl shadow-slate-900/5 backdrop-blur">
                    <div>
                        <p class="text-sm font-black uppercase text-emerald-700">Found reports</p>
                        <h2 class="mt-1 text-xl font-black text-slate-950">Mark collected after handoff</h2>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse($foundReports as $item)
                            @php
                                $isClosed = $item->status === 'claimed';
                                $statusLabel = $isClosed ? 'Closed' : 'Open';
                                $statusHelp = $isClosed
                                    ? 'Closed: this found report has been collected.'
                                    : 'Open: this found report is still active.';
                            @endphp
                            <div class="rounded-3xl bg-slate-50 p-4 ring-1 ring-slate-200">
                                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-sm font-black text-slate-950">{{ $item->title }}</p>
                                            <a href="{{ route('found-items.show', $item) }}" title="{{ $statusHelp }}" class="rounded-full px-3 py-1 text-xs font-black uppercase transition hover:-translate-y-0.5 {{ $isClosed ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-100' }}">
                                                {{ $statusLabel }}
                                            </a>
                                        </div>
                                        <p class="mt-1 text-xs font-semibold text-slate-500">
                                            {{ $item->category->name ?? 'Uncategorized' }} · {{ $item->location_name ?? 'No location' }} · Finder: {{ $item->user->name ?? 'Unknown' }}
                                        </p>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('found-items.show', $item) }}" class="rounded-xl bg-white px-3 py-2 text-xs font-black text-slate-700 ring-1 ring-slate-200 hover:bg-slate-100">View</a>
                                        @if($item->status !== 'claimed')
                                            <form method="POST" action="{{ route('found-items.mark-claimed', $item) }}">
                                                @csrf
                                                <button class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-black text-white hover:bg-emerald-700">Close as collected</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.found-items.destroy', $item) }}" onsubmit="return confirm('Delete this found item report permanently?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl bg-red-600 px-3 py-2 text-xs font-black text-white hover:bg-red-700">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="rounded-3xl bg-slate-50 p-5 text-sm font-semibold text-slate-500 ring-1 ring-slate-200">No found reports yet.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
