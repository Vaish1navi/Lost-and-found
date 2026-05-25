<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-900">Report a Lost Item</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('lost-items.store') }}" enctype="multipart/form-data" class="rounded-2xl bg-white/85 p-6 shadow-sm ring-1 ring-black/5 backdrop-blur">
                @include('lost-items._form', ['buttonText' => 'Publish lost report'])
            </form>
        </div>
    </div>
</x-app-layout>
