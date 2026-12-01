@props(['items' => []])

<nav aria-label="Breadcrumb" class="py-3">
    <ol class="flex flex-wrap items-center gap-2 text-[11px] text-text-muted">
        <li>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 transition-colors hover:text-primary">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span>Beranda</span>
            </a>
        </li>

        @foreach($items as $item)
            <li class="flex items-center gap-2">
                <svg class="h-3 w-3 shrink-0 text-border-strong" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                @if(!empty($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}" class="transition-colors hover:text-primary">{{ $item['title'] }}</a>
                @else
                    <span class="max-w-[200px] truncate font-medium text-text-main sm:max-w-none">{{ $item['title'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
