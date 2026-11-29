@props([
    'content' => null,
    'mascotPlaceholder' => '/assets/Placeholder.png',
])

@php
    $c = $content ?? [];
    $rawEyebrow = $c['eyebrow'] ?? 'Karakter Maskot';
    $eyebrow = str_starts_with($rawEyebrow, '//') ? 'Karakter Maskot' : $rawEyebrow;
    $title = $c['title'] ?? 'Bedah Karakter';
    $subtitle = html_entity_decode((string) ($c['subtitle'] ?? '& Anatomi Maskot Bee-ner'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $description = $c['description'] ?? 'Setiap detail anatomi pada maskot lebah biner Bee-ner dirancang untuk memancarkan kecerdasan komputasi, potensi diri yang menyala, kekuatan memikul tanggung jawab bersama, dan kepekaan sosial koloni COMETS 2026.';

    $slides = app(\App\Services\WebContentService::class)->resolveIdentitySlides(
        $c['slides'] ?? null,
        'mascot',
    );
@endphp

<section
    id="identity-mascot-section"
    aria-labelledby="mascot-explorer-heading"
    {{ $attributes->merge(['class' => 'relative w-full bg-ambient-colony text-text-primary py-14 sm:py-20 border-t border-white/10 overflow-hidden']) }}
    x-data="{
        activeSlide: 1,
        totalSlides: {{ count($slides) }},
        next() {
            this.activeSlide = this.activeSlide === this.totalSlides ? 1 : this.activeSlide + 1;
        },
        previous() {
            this.activeSlide = this.activeSlide === 1 ? this.totalSlides : this.activeSlide - 1;
        },
        goTo(slide) {
            this.activeSlide = slide;
        }
    }"
>
    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-8 flex flex-col gap-4 border-b border-white/10 pb-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="mb-2 font-display text-xs font-semibold uppercase tracking-widest text-brand-gold">
                    {{ $eyebrow }}
                </p>
                <h2 id="mascot-explorer-heading" class="font-display text-2xl sm:text-4xl font-bold tracking-tight text-text-primary">
                    {{ $title }}
                    <span class="text-brand-gold">{{ $subtitle }}</span>
                </h2>
                <p class="mt-3 max-w-xl font-body text-sm sm:text-base leading-relaxed text-text-secondary">
                    {{ $description }}
                </p>
            </div>
        </div>

        {{-- Attribute Tabs (>= 40px touch height) --}}
        <div class="flex flex-wrap items-center gap-2 mb-6" role="tablist" aria-label="Pilih atribut maskot Bee-ner">
            @foreach ($slides as $slide)
                <button
                    type="button"
                    role="tab"
                    @click="goTo({{ $loop->iteration }})"
                    :aria-selected="activeSlide === {{ $loop->iteration }} ? 'true' : 'false'"
                    :class="activeSlide === {{ $loop->iteration }}
                        ? 'bg-brand-gold/20 border-brand-gold text-brand-gold font-semibold'
                        : 'bg-surface-card/70 border-white/10 text-text-secondary hover:border-brand-red-hover hover:text-text-primary'"
                    class="min-h-10 max-w-full px-3.5 py-2 rounded-xl border font-display text-xs transition-colors cursor-pointer inline-flex items-center gap-2 text-left break-words"
                >
                    <span class="font-mono text-brand-gold font-bold shrink-0">{{ $slide['number'] ?? str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="min-w-0 break-words">{{ $slide['part'] ?? '' }}</span>
                </button>
            @endforeach
        </div>

        {{-- Split Showcase Container --}}
        <div class="grid grid-cols-1 overflow-hidden rounded-2xl border border-white/10 bg-surface-card/80 lg:grid-cols-2">

            {{-- Left Visual Stage --}}
            <div class="relative min-w-0 min-h-[16rem] sm:min-h-[22rem] bg-canvas-base/80 border-b lg:border-b-0 lg:border-r border-white/10 grid grid-cols-1">
                @foreach ($slides as $slide)
                    @php
                        $isSlidePlaceholder = empty($slide['image']) || str_contains($slide['image'], 'Placeholder.png');
                    @endphp
                    <div
                        x-show="activeSlide === {{ $loop->iteration }}"
                        x-transition:enter="transition duration-250 ease-out"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="transition duration-150 ease-in"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="col-start-1 row-start-1 min-w-0 flex items-center justify-center p-5 sm:p-8"
                    >
                        @if ($isSlidePlaceholder)
                            <x-wireframe-slot
                                variant="mascot"
                                :label="'Atribut ' . ($slide['number'] ?? str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)) . ': ' . ($slide['part'] ?? '')"
                                :hint="$slide['detail'] ?? ''"
                                class="rounded-xl"
                            />
                        @else
                            <img
                                src="{{ asset($slide['image']) }}"
                                alt="{{ $slide['title'] ?? '' }}"
                                class="max-h-52 sm:max-h-60 max-w-full object-contain select-none"
                                loading="lazy"
                            />
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Right Attribute Dossier --}}
            <div class="min-w-0 flex flex-col justify-between p-4 sm:p-8 lg:p-10">
                <div class="min-w-0">
                    <div class="mb-5 sm:mb-6 flex items-center justify-between gap-2 border-b border-white/10 pb-4">
                        <p class="font-display text-xs font-medium text-text-muted min-w-0 truncate">
                            Detail Karakter
                        </p>
                        <span class="inline-flex items-center rounded-full bg-surface-elevated border border-white/10 px-3 py-1 font-mono text-xs font-semibold text-text-primary whitespace-nowrap shrink-0">
                            <span class="text-brand-gold mr-1" x-text="String(activeSlide).padStart(2, '0')">01</span> / {{ str_pad((string) count($slides), 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1">
                        @foreach ($slides as $slide)
                            <div
                                x-show="activeSlide === {{ $loop->iteration }}"
                                x-transition:enter="transition duration-250 ease-out"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                x-transition:leave="transition duration-150 ease-in"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                class="col-start-1 row-start-1 min-w-0 min-h-40 sm:min-h-48"
                            >
                                <p class="font-display text-xs font-semibold uppercase tracking-wider text-brand-gold break-words">
                                    {{ $slide['eyebrow'] ?? '' }}
                                </p>
                                <h3 class="mt-2.5 max-w-lg font-display text-xl sm:text-3xl font-bold leading-snug tracking-tight text-text-primary break-words">
                                    {{ $slide['title'] ?? '' }}
                                </h3>
                                <p class="mt-3 sm:mt-4 max-w-lg font-body text-sm sm:text-base leading-relaxed text-text-secondary whitespace-pre-line break-words">
                                    {{ $slide['description'] ?? '' }}
                                </p>
                                @if (!empty($slide['detail']))
                                    <div class="mt-5 sm:mt-6">
                                        <span class="inline-flex max-w-full items-center rounded-full border border-brand-red-hover/50 bg-brand-red/20 px-3.5 py-1.5 font-display text-xs font-medium text-text-primary whitespace-normal break-words">
                                            {{ $slide['detail'] }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Navigation Controls --}}
                <div class="mt-6 sm:mt-8 flex flex-wrap items-center justify-between gap-3 sm:gap-4 border-t border-white/10 pt-5 sm:pt-6">
                    <div class="flex flex-wrap items-center gap-1 min-w-0 flex-1" role="tablist" aria-label="Pilih slide maskot">
                        @foreach ($slides as $slide)
                            <button
                                type="button"
                                class="min-w-7 min-h-7 flex items-center justify-center cursor-pointer"
                                @click="goTo({{ $loop->iteration }})"
                                :aria-label="'Tampilkan slide {{ $loop->iteration }}'"
                                :aria-current="activeSlide === {{ $loop->iteration }} ? 'true' : 'false'"
                            >
                                <span
                                    :class="activeSlide === {{ $loop->iteration }} ? 'w-6 bg-brand-gold' : 'w-2 bg-white/25 hover:bg-white/50'"
                                    class="h-2 rounded-full transition-all duration-200 block"
                                ></span>
                            </button>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0 ml-auto">
                        <button
                            type="button"
                            class="grid size-11 place-items-center rounded-xl border border-white/15 bg-canvas-base text-text-primary transition hover:border-brand-gold hover:text-brand-gold active:scale-95 cursor-pointer"
                            @click="previous"
                            aria-label="Slide sebelumnya"
                        >
                            <span class="font-mono text-lg leading-none" aria-hidden="true">&larr;</span>
                        </button>
                        <button
                            type="button"
                            class="grid size-11 place-items-center rounded-xl bg-brand-red border border-brand-red-hover text-text-primary font-semibold transition hover:bg-brand-red-hover active:scale-95 cursor-pointer"
                            @click="next"
                            aria-label="Slide berikutnya"
                        >
                            <span class="font-mono text-lg leading-none" aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
