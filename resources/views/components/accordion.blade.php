@props([
    'title',
    'index' => 0,
])

<div class="overflow-hidden rounded-xl border border-border bg-white transition-colors duration-200">
    <button type="button"
            @click="activeIndex = (activeIndex === {{ $index }} ? null : {{ $index }})"
            class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left transition-colors duration-200 hover:bg-paper sm:px-6"
            :class="{ 'bg-paper': activeIndex === {{ $index }} }"
            :aria-expanded="activeIndex === {{ $index }}">

        <span class="block font-display text-[15px] font-semibold leading-snug text-text-main">
            {{ $title }}
        </span>

        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md border transition-colors duration-200"
              :class="activeIndex === {{ $index }} ? 'border-primary bg-primary text-white' : 'border-border bg-paper text-primary'">
            <svg class="h-3.5 w-3.5 transition-transform duration-200"
                 :class="{ 'rotate-180': activeIndex === {{ $index }} }"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </span>
    </button>

    <div x-show="activeIndex === {{ $index }}" x-collapse>
        <div class="border-t border-border bg-paper px-5 py-5 text-[13px] leading-relaxed text-text-body sm:px-6">
            {{ $slot }}
        </div>
    </div>
</div>
