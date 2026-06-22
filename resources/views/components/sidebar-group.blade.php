@props(['label'])

<div x-data="{ open: true }" class="mb-1">
    <button @click="open = !open" type="button"
            class="flex items-center justify-between w-full px-3 py-2 text-xs font-semibold uppercase tracking-wider text-blue-300/60 hover:text-blue-200 transition-colors">
        <span>{{ $label }}</span>
        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ '-rotate-90': !open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div x-show="open" x-collapse>
        <div class="space-y-0.5">
            {{ $slot }}
        </div>
    </div>
</div>
