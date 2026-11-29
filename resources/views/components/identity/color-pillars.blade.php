@props([
    'content' => null,
    'pillars' => null,
])

@php
    $c = $content ?? [];
    $pillars = app(\App\Services\WebContentService::class)->resolveColorPillars(
        $pillars ?? ($c['pillars'] ?? null),
    );

    $pillarCount = count($pillars);
    $pillarGridClass = match (true) {
        $pillarCount <= 1 => 'grid-cols-1 max-w-md',
        $pillarCount === 2 => 'grid-cols-1 md:grid-cols-2',
        $pillarCount === 4 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
        default => 'grid-cols-1 md:grid-cols-3',
    };
    $pillarHeadingPrefix = $pillarCount === 3 ? 'Tiga Pilar Warna Resmi' : 'Pilar Warna Resmi';

    $chantTitle = (string) ($c['chant_title'] ?? config('content.identity.color_pillars.chant_title', 'Lagu & Yel-Yel Resmi COMETS 2026'));
    $chantDescription = (string) ($c['chant_description'] ?? config('content.identity.color_pillars.chant_description', 'Tiga bait nyanyian kebersamaan dan ketangguhan yang merangkum suka duka, solidaritas, serta semangat juang mahasiswa Teknik Komputer 2026.'));
    $chantJargon = (string) ($c['chant_jargon'] ?? config('content.identity.color_pillars.chant_jargon', 'COMETS! SOLID LIKE A BEE, BE LIKE WE WANT TO BE, COMETS! STRONG AND FREE!'));

    $rawStanzas = array_values(array_filter(
        is_array($c['chant_stanzas'] ?? null) ? $c['chant_stanzas'] : [],
        static fn (mixed $stanza): bool => is_array($stanza) && ! empty($stanza['lines']),
    ));

    $chantStanzas = $rawStanzas !== []
        ? $rawStanzas
        : config('content.identity.color_pillars.chant_stanzas', []);

    $chantCount = count($chantStanzas);

    $fullChantText = collect($chantStanzas)
        ->map(static function (array $stanza): string {
            $lines = is_array($stanza['lines'] ?? null)
                ? $stanza['lines']
                : array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($stanza['lines'] ?? '')) ?: []), 'filled'));

            return implode("\n", $lines);
        })
        ->implode("\n\n") . "\n\n" . $chantJargon;
@endphp

<section
    id="identity-color-pillars-section"
    aria-labelledby="color-pillars-heading"
    {{ $attributes->merge(['class' => 'relative w-full bg-ambient-matrix text-text-primary py-14 sm:py-20 border-t border-white/10 overflow-hidden']) }}
>
    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-10 border-b border-white/10 pb-6">
            <p class="font-display text-xs font-semibold uppercase tracking-widest text-brand-gold mb-2">
                Sistem Warna &amp; Yel-Yel
            </p>
            <h2
                id="color-pillars-heading"
                class="font-display text-2xl sm:text-4xl font-bold text-text-primary tracking-tight leading-tight"
            >
                {{ $pillarHeadingPrefix }} &amp; Yel-Yel {{ $cohortName ?? 'COMETS 2026' }}
            </h2>
        </div>

        {{-- Color Pillars Grid (Dynamic HEX Swatch with Automatic High-Contrast Text) --}}
        <div class="grid {{ $pillarGridClass }} gap-6 items-stretch mb-12">
            @foreach ($pillars as $pillar)
                <article class="min-w-0 rounded-2xl border border-white/10 bg-surface-card/75 p-5 sm:p-6 flex flex-col justify-between gap-5">
                    <div class="min-w-0">
                        <div
                            class="h-32 w-full rounded-xl p-4 flex flex-col justify-between {{ $pillar['swatchTextClass'] }} mb-5"
                            style="background-color: {{ $pillar['hexLabel'] }};"
                        >
                            <span class="font-mono text-xs font-semibold opacity-80">
                                {{ $pillar['index'] }}
                            </span>
                            <div class="flex items-end justify-between gap-2">
                                <span class="font-mono text-sm font-bold tracking-wider">
                                    {{ strtoupper($pillar['hexLabel']) }}
                                </span>
                            </div>
                        </div>

                        <h3 class="font-display text-xl font-bold text-text-primary mb-1 break-words">
                            {{ $pillar['name'] }}
                        </h3>

                        <p class="font-display text-xs font-semibold text-brand-gold mb-3 break-words">
                            {{ str_replace('//', '·', $pillar['role']) }}
                        </p>

                        <p class="font-body text-sm leading-relaxed text-text-secondary break-words">
                            {{ $pillar['philosophy'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- 2. Yel-Yel & Jargon Resmi (Clean Editorial Split, Zero Fake Audio Console) --}}
        <div
            x-data="{
                activeStanza: 'all',
                copiedChant: false,
                copyChantText() {
                    navigator.clipboard.writeText(@js($fullChantText));
                    this.copiedChant = true;
                    setTimeout(() => this.copiedChant = false, 2000);
                }
            }"
            class="rounded-2xl border border-white/10 bg-surface-card/80 p-6 sm:p-8 lg:p-10"
        >
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                {{-- Left: Summary, Jargon & Copy CTA --}}
                <div class="lg:col-span-5 space-y-6">
                    <div>
                        <p class="font-display text-xs font-semibold uppercase tracking-wider text-brand-gold mb-2">
                            Yel-Yel Angkatan
                        </p>
                        <h3 class="font-display text-2xl sm:text-3xl font-bold text-text-primary tracking-tight break-words">
                            {{ $chantTitle }}
                        </h3>
                        <p class="mt-2.5 font-body text-sm text-text-secondary leading-relaxed break-words">
                            {{ $chantDescription }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-brand-gold/30 bg-brand-gold/10 p-4 sm:p-5">
                        <p class="font-display text-xs font-semibold uppercase tracking-wider text-brand-gold mb-1.5">
                            Jargon Utama
                        </p>
                        <p class="font-display text-base sm:text-lg font-bold text-text-primary tracking-tight leading-snug break-words">
                            “{{ $chantJargon }}”
                        </p>
                    </div>

                    <div>
                        <button
                            type="button"
                            @click="copyChantText()"
                            class="inline-flex items-center justify-center gap-2 min-h-11 px-5 py-2.5 rounded-xl bg-brand-red hover:bg-brand-red-hover border border-brand-red-hover font-display text-sm font-semibold text-text-primary transition-colors cursor-pointer"
                        >
                            <span x-show="!copiedChant">Salin Lirik Lengkap</span>
                            <span x-cloak x-show="copiedChant" class="text-brand-gold">Lirik Tersalin!</span>
                        </button>
                    </div>
                </div>

                {{-- Right: Dynamic Stanzas with Accessible Tabs (>= 36px touch height) --}}
                <div class="lg:col-span-7 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
                        <span class="font-display text-sm font-semibold text-text-primary">
                            Lirik {{ $chantCount }} Bait
                        </span>

                        <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter bait yel-yel">
                            <button
                                type="button"
                                role="tab"
                                @click="activeStanza = 'all'"
                                :aria-selected="activeStanza === 'all' ? 'true' : 'false'"
                                :class="activeStanza === 'all'
                                    ? 'bg-brand-gold/20 border-brand-gold text-brand-gold font-semibold'
                                    : 'bg-canvas-base/60 border-white/10 text-text-secondary hover:text-text-primary'"
                                class="min-h-9 px-3 py-1.5 rounded-lg border font-display text-xs transition-colors cursor-pointer whitespace-nowrap"
                            >
                                Semua ({{ $chantCount }} Bait)
                            </button>
                            @foreach ($chantStanzas as $stanza)
                                @php
                                    $stanzaNumber = (string) ($stanza['number'] ?? str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT));
                                @endphp
                                <button
                                    type="button"
                                    role="tab"
                                    @click="activeStanza = '{{ $stanzaNumber }}'"
                                    :aria-selected="activeStanza === '{{ $stanzaNumber }}' ? 'true' : 'false'"
                                    :class="activeStanza === '{{ $stanzaNumber }}'
                                        ? 'bg-brand-red border-brand-red-hover text-text-primary font-semibold'
                                        : 'bg-canvas-base/60 border-white/10 text-text-secondary hover:text-text-primary'"
                                    class="min-h-9 px-3 py-1.5 rounded-lg border font-display text-xs transition-colors cursor-pointer whitespace-nowrap"
                                >
                                    Bait {{ $stanzaNumber }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach ($chantStanzas as $stanza)
                            @php
                                $stanzaNumber = (string) ($stanza['number'] ?? str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT));
                                $stanzaLines = is_array($stanza['lines'] ?? null)
                                    ? $stanza['lines']
                                    : array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($stanza['lines'] ?? '')) ?: []), 'filled'));
                            @endphp
                            <article
                                x-show="activeStanza === 'all' || activeStanza === '{{ $stanzaNumber }}'"
                                x-transition.opacity.duration.200ms
                                class="p-4 sm:p-5 rounded-xl border {{ ($stanza['accent'] ?? 'gold') === 'red' ? 'border-brand-red-hover/40 bg-brand-red/12' : 'border-brand-gold/25 bg-brand-gold/8' }}"
                            >
                                <h4 class="font-display text-xs font-semibold uppercase tracking-wider text-brand-gold mb-3 pb-2 border-b border-white/10 break-words">
                                    {{ $stanza['title'] ?? ('Bait ' . $stanzaNumber) }}
                                </h4>

                                <div class="space-y-1.5 font-display text-base sm:text-lg font-medium text-text-primary leading-relaxed break-words">
                                    @foreach ($stanzaLines as $line)
                                        <p class="{{ str_ends_with($line, '!') ? 'font-bold text-brand-gold' : 'text-text-primary' }}">
                                            {{ $line }}
                                        </p>
                                    @endforeach
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
