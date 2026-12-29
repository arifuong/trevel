@props(['steps' => []])

<ol class="tpl-timeline" data-reveal-stagger="110">
    @foreach($steps as $index => $step)
        @php
            $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            $image = $step['image'] ?? "images/steps/step-{$number}.jpg";
        @endphp

        <li data-reveal-child class="tpl-timeline-item">
            <span class="tpl-timeline-node" aria-hidden="true">{{ $step['step'] }}</span>

            <article class="tpl-timeline-card">
                <div class="tpl-timeline-media">
                    <img src="{{ asset($image) }}"
                         alt="Ilustrasi langkah {{ $index + 1 }}: {{ $step['title'] }}"
                         width="600"
                         height="400"
                         loading="lazy"
                         decoding="async"
                         draggable="false">
                    <span class="tpl-timeline-tag">Langkah {{ $step['step'] }}</span>
                </div>
                <div class="tpl-timeline-body">
                    <h3 class="tpl-timeline-title">{{ $step['title'] }}</h3>
                    <p class="tpl-timeline-desc">{{ $step['desc'] }}</p>
                </div>
            </article>
        </li>
    @endforeach

    {{-- Pengisi kolom kiri baris kedua (desktop): panel penutup bertema Baitullah --}}
    <li class="tpl-timeline-fill" data-reveal-child aria-hidden="true">
        <div class="tpl-timeline-fill-media">
            <img src="{{ asset('images/steps/fill-baitullah.jpg') }}"
                 alt=""
                 width="800"
                 height="1000"
                 loading="lazy"
                 decoding="async"
                 draggable="false">
        </div>
        <div class="tpl-timeline-fill-body">
            <span class="tpl-timeline-fill-eyebrow">Menuju Baitullah</span>
            <p class="tpl-timeline-fill-quote">Labbaik Allahumma Labbaik</p>
            <p class="tpl-timeline-fill-meaning">“Aku datang memenuhi panggilan-Mu, ya Allah.”</p>
        </div>
    </li>
</ol>
