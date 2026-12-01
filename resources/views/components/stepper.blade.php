@props(['steps' => []])

<div class="relative" data-reveal-stagger="80">
    @foreach($steps as $index => $step)
        <div data-reveal-child class="grid grid-cols-1 items-start gap-3 border-t border-border pt-6 mt-6 first:mt-0 first:border-0 first:pt-0 sm:grid-cols-12 sm:gap-6">

            <div class="flex shrink-0 items-center sm:col-span-1">
                <span class="num block font-display text-2xl font-semibold leading-none text-border-strong" aria-hidden="true">
                    {{ $step['step'] }}
                </span>
            </div>

            <div class="sm:col-span-11">
                <h3 class="font-display text-[15px] font-semibold leading-snug text-text-main">
                    {{ $step['title'] }}
                </h3>
                <p class="mt-1.5 max-w-2xl text-[13px] leading-relaxed text-text-body">
                    {{ $step['desc'] }}
                </p>
            </div>
        </div>
    @endforeach
</div>
