@props([
    'id',
    'name',
    'autocomplete' => null,
    'required' => false,
])

<div x-data="{ visible: false }" class="relative">
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        :type="visible ? 'text' : 'password'"
        @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if($required) required @endif
        {{ $attributes->merge(['class' => 'block mt-1 w-full rounded-md border-gray-300 pe-12 shadow-sm focus:border-indigo-500 focus:ring-indigo-500']) }}
    >

    <button
        type="button"
        @click="visible = ! visible"
        class="absolute inset-y-0 right-0 mt-1 grid w-11 place-items-center rounded-r-md text-slate-500 transition hover:bg-slate-50 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
        :aria-label="visible ? 'Hide password' : 'Show password'"
    >
        <svg x-show="!visible" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12Z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9.25a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5Z" />
        </svg>

        <svg x-cloak x-show="visible" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7.1 7.5C4.1 9.1 2.25 12 2.25 12S6 18.75 12 18.75c1.7 0 3.18-.44 4.44-1.08M19.2 15.1A16.6 16.6 0 0 0 21.75 12S18 5.25 12 5.25c-.85 0-1.66.13-2.42.35" />
        </svg>
    </button>
</div>
