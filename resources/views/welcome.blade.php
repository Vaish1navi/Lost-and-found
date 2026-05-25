@php
    $categories = [
        ['name' => 'Electronics', 'icon' => 'M9 17h6m-6-4h6m2 8H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2Z', 'tone' => 'from-blue-500 to-indigo-600'],
        ['name' => 'Wallets', 'icon' => 'M3 7h18v12H3V7Zm0 0l3-4h12l3 4M16 13h2', 'tone' => 'from-emerald-500 to-teal-600'],
        ['name' => 'IDs', 'icon' => 'M4 5h16v14H4V5Zm4 4h4m-4 4h8m-8 3h5', 'tone' => 'from-sky-500 to-blue-600'],
        ['name' => 'Pets', 'icon' => 'M8.5 10.5C7 10.5 6 9.4 6 8s1-2.5 2.5-2.5S11 6.6 11 8s-1 2.5-2.5 2.5Zm7 0C14 10.5 13 9.4 13 8s1-2.5 2.5-2.5S18 6.6 18 8s-1 2.5-2.5 2.5ZM12 13c3 0 5 2 5 4.2 0 1.2-.9 1.8-2 1.8h-6c-1.1 0-2-.6-2-1.8C7 15 9 13 12 13Z', 'tone' => 'from-rose-500 to-orange-500'],
        ['name' => 'Vehicles', 'icon' => 'M5 13h14l-2-5H7l-2 5Zm1 0v4m12-4v4M7 17h.01M17 17h.01', 'tone' => 'from-cyan-500 to-emerald-600'],
        ['name' => 'Documents', 'icon' => 'M7 3h7l3 3v15H7V3Zm7 0v4h4M9 11h6M9 15h6', 'tone' => 'from-indigo-500 to-slate-700'],
        ['name' => 'Jewelry', 'icon' => 'M6 3h12l3 6-9 12L3 9l3-6Zm-3 6h18M8 3l4 18 4-18', 'tone' => 'from-amber-400 to-emerald-500'],
        ['name' => 'Bags', 'icon' => 'M7 8V6a5 5 0 0 1 10 0v2m-12 0h14l-1 13H6L5 8Z', 'tone' => 'from-teal-500 to-blue-600'],
    ];

    $featured = \Illuminate\Support\Facades\Schema::hasTable('lost_items')
        ? \App\Models\LostItem::query()->with('category')->latest()->limit(3)->get()
        : collect();
    if ($featured->isEmpty()) {
        $featured = collect([
            (object) ['title' => 'Blue Backpack', 'status' => 'open', 'location_name' => 'Downtown Transit Hub', 'lost_date' => now()->subDays(2), 'reward_amount' => 40, 'reward_currency' => 'USD', 'category' => (object) ['name' => 'Bags']],
            (object) ['title' => 'Student ID Card', 'status' => 'open', 'location_name' => 'North Campus Library', 'lost_date' => now()->subDay(), 'reward_amount' => 0, 'reward_currency' => 'USD', 'category' => (object) ['name' => 'IDs']],
            (object) ['title' => 'Wireless Earbuds', 'status' => 'open', 'location_name' => 'City Mall Food Court', 'lost_date' => now()->subDays(4), 'reward_amount' => 25, 'reward_currency' => 'USD', 'category' => (object) ['name' => 'Electronics']],
        ]);
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ dark: localStorage.theme === 'dark', query: '', testimonial: 0, startVoice() { const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition; if (!SpeechRecognition) return; const recognition = new SpeechRecognition(); recognition.lang = 'en-US'; recognition.onresult = event => this.query = event.results[0][0].transcript; recognition.start(); } }" x-init="$watch('dark', value => { localStorage.theme = value ? 'dark' : 'light'; document.documentElement.classList.toggle('dark', value) }); document.documentElement.classList.toggle('dark', dark)" :class="{ 'dark': dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2563eb">
    <title>FindIt - Lost & Found Platform</title>
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-950 antialiased">
    <div class="min-h-screen overflow-hidden bg-[linear-gradient(135deg,#f8fafc_0%,#eef6ff_44%,#e8fff7_100%)] dark:bg-[linear-gradient(135deg,#020617_0%,#0f172a_52%,#042f2e_100%)]">
        <nav class="sticky top-0 z-50 border-b border-white/50 bg-white/75 shadow-sm backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/70">
            <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="/" class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-blue-600 to-emerald-500 text-lg font-black text-white shadow-lg shadow-blue-600/20">F</span>
                    <span>
                        <span class="block text-lg font-extrabold tracking-tight text-slate-950 dark:text-white">FindIt</span>
                        <span class="block text-xs font-semibold text-slate-500 dark:text-slate-400">Lost & Found Platform</span>
                    </span>
                </a>

                <div class="hidden items-center gap-8 text-sm font-semibold text-slate-600 dark:text-slate-300 md:flex">
                    <a href="#categories" class="hover:text-blue-700 dark:hover:text-blue-300">Categories</a>
                    <a href="#workflow" class="hover:text-blue-700 dark:hover:text-blue-300">How it works</a>
                    <a href="#reports" class="hover:text-blue-700 dark:hover:text-blue-300">Reports</a>
                    <a href="#contact" class="hover:text-blue-700 dark:hover:text-blue-300">Contact</a>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" @click="dark = !dark" class="grid h-10 w-10 place-items-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-white/10 dark:bg-white/10 dark:text-white" aria-label="Toggle theme">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.4-6.4-1.4 1.4M7 17l-1.4 1.4m0-12.8L7 7m10 10 1.4 1.4M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/></svg>
                    </button>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full bg-slate-950 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-slate-950/15 transition hover:-translate-y-0.5 dark:bg-white dark:text-slate-950">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="hidden text-sm font-bold text-slate-700 hover:text-blue-700 dark:text-slate-200 sm:inline">Log in</a>
                        <a href="{{ route('register') }}" class="rounded-full bg-slate-950 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-slate-950/15 transition hover:-translate-y-0.5 dark:bg-white dark:text-slate-950">Get started</a>
                    @endauth
                </div>
            </div>
        </nav>

        <main>
            <section class="relative px-4 pb-16 pt-14 sm:px-6 lg:px-8 lg:pb-24">
                <div class="absolute inset-x-0 top-0 -z-10 h-80 bg-[radial-gradient(circle_at_20%_20%,rgba(37,99,235,0.22),transparent_30%),radial-gradient(circle_at_80%_10%,rgba(16,185,129,0.22),transparent_28%)]"></div>
                <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[1.05fr_0.95fr]">
                    <div class="findit-reveal">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/70 bg-white/75 px-4 py-2 text-sm font-bold text-blue-800 shadow-sm backdrop-blur dark:border-white/10 dark:bg-white/10 dark:text-blue-200">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Community powered recovery network
                        </div>
                        <h1 class="mt-8 max-w-4xl text-5xl font-black leading-[0.98] tracking-tight text-slate-950 dark:text-white sm:text-6xl lg:text-7xl">
                            Reconnect People With Their Belongings
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600 dark:text-slate-300">
                            Report lost or found items, receive smart match alerts, and coordinate safe handoffs through one trusted platform.
                        </p>

                        <div class="mt-8 rounded-[2rem] border border-white/80 bg-white/85 p-3 shadow-2xl shadow-blue-900/10 backdrop-blur-xl dark:border-white/10 dark:bg-white/10">
                            <form action="{{ route('login') }}" class="relative flex flex-col gap-3 sm:flex-row">
                                <div class="relative flex-1">
                                    <svg class="pointer-events-none absolute left-5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.3-4.3M10 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/></svg>
                                    <input x-model="query" type="search" placeholder="Search for keys, IDs, bags, pets..." class="h-14 w-full rounded-2xl border-0 bg-slate-50 pl-12 pr-14 text-base font-semibold text-slate-900 shadow-inner outline-none ring-1 ring-slate-200 transition focus:ring-2 focus:ring-blue-500 dark:bg-slate-950/60 dark:text-white dark:ring-white/10">
                                    <button type="button" @click="startVoice()" class="absolute right-3 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-xl bg-white text-slate-500 shadow-sm ring-1 ring-slate-200 transition hover:text-blue-700 dark:bg-white/10 dark:text-slate-200 dark:ring-white/10" aria-label="Voice search">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3a3 3 0 0 0-3 3v5a3 3 0 0 0 6 0V6a3 3 0 0 0-3-3Zm7 8a7 7 0 0 1-14 0m7 7v3m-4 0h8"/></svg>
                                    </button>
                                    <div x-show="query.length > 1" x-transition class="absolute left-0 right-0 top-16 z-20 rounded-2xl border border-slate-200 bg-white p-3 shadow-xl dark:border-white/10 dark:bg-slate-900">
                                        <p class="px-3 py-2 text-xs font-bold uppercase text-slate-400">Suggestions</p>
                                        <template x-for="item in ['wallet near metro', 'student ID card', 'black backpack', 'wireless earbuds'].filter(i => i.includes(query.toLowerCase()) || query.length > 1).slice(0,3)">
                                            <button type="button" class="block w-full rounded-xl px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 dark:text-slate-200 dark:hover:bg-white/10" x-text="item"></button>
                                        </template>
                                    </div>
                                </div>
                                <button class="h-14 rounded-2xl bg-blue-600 px-7 text-sm font-extrabold text-white shadow-lg shadow-blue-600/25 transition hover:-translate-y-0.5 hover:bg-blue-700">Search</button>
                            </form>
                        </div>

                        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                            <a href="{{ route('lost-items.create') }}" class="rounded-full bg-slate-950 px-6 py-3 text-center text-sm font-extrabold text-white shadow-xl shadow-slate-950/15 transition hover:-translate-y-0.5 dark:bg-white dark:text-slate-950">Report Lost Item</a>
                            <a href="{{ route('found-items.create') }}" class="rounded-full border border-slate-200 bg-white/80 px-6 py-3 text-center text-sm font-extrabold text-slate-900 shadow-sm backdrop-blur transition hover:-translate-y-0.5 hover:shadow-md dark:border-white/10 dark:bg-white/10 dark:text-white">Report Found Item</a>
                        </div>
                    </div>

                    <div class="relative findit-float">
                        <div class="rounded-[2.5rem] border border-white/80 bg-white/75 p-5 shadow-2xl shadow-blue-950/15 backdrop-blur-xl dark:border-white/10 dark:bg-white/10">
                            <div class="rounded-[2rem] bg-slate-950 p-5 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-blue-200">Live recovery map</p>
                                        <p class="text-2xl font-black">FindIt Pulse</p>
                                    </div>
                                    <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-200">98% verified</span>
                                </div>
                                <div class="relative mt-6 h-72 overflow-hidden rounded-[1.5rem] bg-[linear-gradient(135deg,#172554,#0f766e)]">
                                    <div class="absolute inset-0 opacity-30" style="background-image: linear-gradient(rgba(255,255,255,.22) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.22) 1px, transparent 1px); background-size: 38px 38px;"></div>
                                    <div class="absolute left-[18%] top-[22%] h-4 w-4 animate-ping rounded-full bg-emerald-300"></div>
                                    <div class="absolute left-[18%] top-[22%] h-4 w-4 rounded-full border-4 border-white bg-emerald-400"></div>
                                    <div class="absolute right-[24%] top-[36%] h-4 w-4 animate-ping rounded-full bg-blue-300"></div>
                                    <div class="absolute right-[24%] top-[36%] h-4 w-4 rounded-full border-4 border-white bg-blue-400"></div>
                                    <div class="absolute bottom-[20%] left-[43%] h-4 w-4 animate-ping rounded-full bg-amber-300"></div>
                                    <div class="absolute bottom-[20%] left-[43%] h-4 w-4 rounded-full border-4 border-white bg-amber-400"></div>
                                    <div class="absolute bottom-5 left-5 right-5 rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur">
                                        <div class="flex items-center justify-between gap-4">
                                            <div>
                                                <p class="text-xs font-bold uppercase text-blue-100">Best match</p>
                                                <p class="font-extrabold">Blue backpack near transit hub</p>
                                            </div>
                                            <span class="rounded-full bg-white px-3 py-1 text-sm font-black text-slate-950">92%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="px-4 py-10 sm:px-6 lg:px-8">
                <div class="mx-auto grid max-w-7xl gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach([['12.8K','Total recovered items'],['1.9K','Active reports'],['36K','Happy users'],['84','Cities covered']] as $stat)
                        <div class="rounded-3xl border border-white/70 bg-white/75 p-6 shadow-lg shadow-slate-900/5 backdrop-blur dark:border-white/10 dark:bg-white/10">
                            <p class="text-3xl font-black text-slate-950 dark:text-white">{{ $stat[0] }}</p>
                            <p class="mt-1 text-sm font-semibold text-slate-500 dark:text-slate-300">{{ $stat[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section id="categories" class="px-4 py-16 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-7xl">
                    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                        <div>
                            <p class="text-sm font-black uppercase text-blue-700 dark:text-blue-300">Common reports</p>
                            <h2 class="mt-3 text-4xl font-black tracking-tight text-slate-950 dark:text-white">Built around the items people actually lose.</h2>
                        </div>
                        <a href="{{ route('register') }}" class="text-sm font-extrabold text-blue-700 dark:text-blue-300">Start a report</a>
                    </div>
                    <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach($categories as $category)
                            <div class="group rounded-3xl border border-white/70 bg-white/75 p-5 shadow-lg shadow-slate-900/5 backdrop-blur transition hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/10">
                                <div class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br {{ $category['tone'] }} text-white shadow-lg">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $category['icon'] }}"/></svg>
                                </div>
                                <h3 class="mt-5 text-lg font-black text-slate-950 dark:text-white">{{ $category['name'] }}</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-300">Fast category matching with location and keyword signals.</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="workflow" class="px-4 py-16 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-7xl rounded-[2.5rem] bg-slate-950 p-8 text-white shadow-2xl shadow-slate-950/20 lg:p-12">
                    <p class="text-sm font-black uppercase text-emerald-300">How it works</p>
                    <h2 class="mt-3 max-w-3xl text-4xl font-black tracking-tight">A recovery workflow that feels calm, guided, and human.</h2>
                    <div class="mt-10 grid gap-5 md:grid-cols-4">
                        @foreach([['01','Report item'],['02','Smart matching'],['03','Connect users'],['04','Recover belongings']] as $step)
                            <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur transition hover:-translate-y-1">
                                <span class="text-sm font-black text-emerald-300">{{ $step[0] }}</span>
                                <h3 class="mt-8 text-xl font-black">{{ $step[1] }}</h3>
                                <p class="mt-3 text-sm leading-6 text-slate-300">Clear forms, helpful prompts, and secure handoff tools keep every step simple.</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="reports" class="px-4 py-16 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-7xl">
                    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                        <div>
                            <p class="text-sm font-black uppercase text-blue-700 dark:text-blue-300">Featured reports</p>
                            <h2 class="mt-3 text-4xl font-black tracking-tight text-slate-950 dark:text-white">Recent community signals.</h2>
                        </div>
                    </div>
                    <div class="mt-10 grid gap-5 md:grid-cols-3">
                        @foreach($featured as $item)
                            <article class="overflow-hidden rounded-3xl border border-white/70 bg-white/80 shadow-xl shadow-slate-900/5 backdrop-blur transition hover:-translate-y-1 dark:border-white/10 dark:bg-white/10">
                                <div class="h-44 bg-gradient-to-br from-blue-600 via-sky-500 to-emerald-400 p-5">
                                    <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-black uppercase text-blue-800">{{ $item->status }}</span>
                                </div>
                                <div class="p-5">
                                    <p class="text-xs font-bold uppercase text-slate-400">{{ $item->category->name ?? 'Report' }}</p>
                                    <h3 class="mt-2 text-xl font-black text-slate-950 dark:text-white">{{ $item->title }}</h3>
                                    <p class="mt-3 text-sm font-semibold text-slate-500 dark:text-slate-300">{{ $item->location_name ?? 'Location hidden' }}</p>
                                    <div class="mt-5 flex items-center justify-between text-sm">
                                        <span class="font-bold text-slate-500 dark:text-slate-300">{{ optional($item->lost_date)->diffForHumans() ?? 'Recently' }}</span>
                                        <span class="font-black text-emerald-600 dark:text-emerald-300">{{ ($item->reward_amount ?? 0) > 0 ? $item->reward_currency.' '.$item->reward_amount : 'No reward' }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="px-4 py-16 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-4xl text-center">
                    <p class="text-sm font-black uppercase text-blue-700 dark:text-blue-300">Trusted by communities</p>
                    <template x-for="(quote, index) in [
                        ['FindIt turned a stressful airport loss into a calm, traceable recovery in two hours.', 'vaishnavi'],
                        ['The matching alerts are thoughtful. We connected the owner before the item reached our desk.', 'nirdesh'],
                        ['It feels safe, polished, and built for real people instead of bureaucracy.', 'aditya']
                    ]" :key="index">
                        <div x-show="testimonial === index" x-transition>
                            <p class="mt-6 text-3xl font-black leading-tight text-slate-950 dark:text-white" x-text="quote[0]"></p>
                            <p class="mt-5 text-sm font-bold text-slate-500 dark:text-slate-300" x-text="quote[1]"></p>
                        </div>
                    </template>
                    <div class="mt-8 flex justify-center gap-2">
                        <template x-for="index in 3" :key="index">
                            <button type="button" @click="testimonial = index - 1" class="h-3 rounded-full transition-all" :class="testimonial === index - 1 ? 'w-10 bg-blue-600' : 'w-3 bg-slate-300 dark:bg-white/20'" aria-label="Show testimonial"></button>
                        </template>
                    </div>
                </div>
            </section>
        </main>

        <footer id="contact" class="border-t border-white/60 bg-white/70 px-4 py-12 backdrop-blur dark:border-white/10 dark:bg-slate-950/70 sm:px-6 lg:px-8">
            <div class="mx-auto grid max-w-7xl gap-8 md:grid-cols-[1.2fr_0.8fr_0.8fr_1.2fr]">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-2xl bg-gradient-to-br from-blue-600 to-emerald-500 font-black text-white">F</span>
                        <span class="text-lg font-black text-slate-950 dark:text-white">FindIt</span>
                    </div>
                    <p class="mt-4 max-w-sm text-sm leading-6 text-slate-500 dark:text-slate-300">A safer way for cities, campuses, venues, and communities to reunite people with what matters.</p>
                </div>
                <div>
                    <h3 class="font-black text-slate-950 dark:text-white">Quick links</h3>
                    <div class="mt-4 space-y-3 text-sm font-semibold text-slate-500 dark:text-slate-300">
                        <a href="#categories" class="block hover:text-blue-700">Categories</a>
                        <a href="#workflow" class="block hover:text-blue-700">How it works</a>
                        <a href="{{ route('login') }}" class="block hover:text-blue-700">Login</a>
                    </div>
                </div>
                <div>
                    <h3 class="font-black text-slate-950 dark:text-white">Contact</h3>
                    <div class="mt-4 space-y-3 text-sm font-semibold text-slate-500 dark:text-slate-300">
                        <p>hello@findit.local</p>
                        <p>+1 555 014 9821</p>
                        <p>Twitter · LinkedIn · Instagram</p>
                    </div>
                </div>
                <form class="rounded-3xl border border-white/70 bg-white/75 p-4 shadow-lg shadow-slate-900/5 dark:border-white/10 dark:bg-white/10">
                    <h3 class="font-black text-slate-950 dark:text-white">Newsletter</h3>
                    <div class="mt-4 flex gap-2">
                        <input type="email" placeholder="Email address" class="min-w-0 flex-1 rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-semibold dark:border-white/10 dark:bg-slate-950/60 dark:text-white">
                        <button class="rounded-2xl bg-blue-600 px-4 py-3 text-sm font-black text-white">Join</button>
                    </div>
                </form>
            </div>
        </footer>
    </div>
</body>
</html>
