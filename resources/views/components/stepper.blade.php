@props(['steps' => []])

<ol class="tpl-journey-road" data-reveal-stagger="110">
    @foreach($steps as $index => $step)
        @php
            $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            $image = $step['image'] ?? "images/steps/step-{$number}.jpg";
        @endphp

        <li data-reveal-child class="tpl-journey-stop">
            <div class="tpl-journey-media">
                <img src="{{ asset($image) }}"
                     alt="Ilustrasi langkah {{ $index + 1 }}: {{ $step['title'] }}"
                     width="600"
                     height="400"
                     loading="lazy"
                     decoding="async"
                     draggable="false">
                <span class="tpl-journey-tag">Langkah {{ $step['step'] }}</span>
            </div>

            <span class="tpl-journey-node" aria-hidden="true">{{ $step['step'] }}</span>

            <div class="tpl-journey-label">
                <h3 class="tpl-journey-title">{{ $step['title'] }}</h3>
            </div>
        </li>
    @endforeach

    {{-- Tujuan akhir perjalanan: Baitullah --}}
    <li data-reveal-child class="tpl-journey-stop tpl-journey-stop--final">
        <div class="tpl-journey-media tpl-journey-media--final">
            <img src="{{ asset('images/steps/fill-baitullah.jpg') }}"
                 alt=""
                 width="800"
                 height="1000"
                 loading="eager"
                 decoding="async"
                 draggable="false">
            <div class="tpl-journey-final-copy">
                <span class="tpl-journey-final-eyebrow">Tujuan akhir</span>
                <p class="tpl-journey-final-quote">Labbaik Allahumma Labbaik</p>
            </div>
        </div>

        <span class="tpl-journey-node tpl-journey-node--final" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 2.25l2.03 5.79 5.79 2.03-5.79 2.03L12 17.89l-2.03-5.79L4.18 10.07l5.79-2.03L12 2.25z"/>
            </svg>
        </span>

        <div class="tpl-journey-label">
            <h3 class="tpl-journey-title">Menuju Baitullah</h3>
        </div>
    </li>
</ol>
