@props([
    'id' => null,
    'badge' => null,
    'title' => null,
    'subtitle' => null,
    'dark' => false,
    'bg' => '',
    'class' => '',
    'center' => false,
])

<section @if($id) id="{{ $id }}" @endif
         class="section relative {{ $dark ? 'bg-dark text-white' : ($bg ?: 'bg-canvas') }} {{ $class }}">
    <div class="container-page relative z-10">

        @if($title || $badge)
            <div data-reveal class="mb-12 {{ $center ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
                @if($badge)
                    <p class="eyebrow {{ $dark ? 'text-accent' : '' }}">{{ $badge }}</p>
                @endif

                @if($title)
                    <h2 class="display-2 mt-3 {{ $dark ? 'text-white' : 'text-text-main' }}">
                        {!! $title !!}
                    </h2>
                @endif

                @if($subtitle)
                    <p class="mt-4 text-sm leading-relaxed {{ $dark ? 'text-white/65' : 'text-text-body' }}">
                        {!! $subtitle !!}
                    </p>
                @endif
            </div>
        @endif

        {{ $slot }}
    </div>
</section>
