<?php

namespace App\Services;

use App\Models\AppConfig;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Service managing dynamic web content for Landing and Identity pages,
 * with a fail-safe 3-layer fallback: Cache -> Database (app_config) -> Default Config (config/content.php).
 */
class WebContentService
{
    public const KEY_LANDING = 'web_content:landing';

    public const KEY_IDENTITY = 'web_content:identity';

    protected const CACHE_PREFIX = 'web_content:';

    /**
     * In-request memoized content sections.
     *
     * @var array<string, array<string, mixed>>
     */
    protected array $memo = [];

    /**
     * Get dynamic content for the Landing page.
     *
     * @return array<string, mixed>
     */
    public function getLandingContent(): array
    {
        if (isset($this->memo['landing'])) {
            return $this->memo['landing'];
        }

        $cached = Cache::rememberForever(
            self::CACHE_PREFIX.'landing',
            fn (): array => $this->fetchFromDatabase(self::KEY_LANDING, 'content.landing'),
        );

        $defaults = config('content.landing', []);

        return $this->memo['landing'] = is_array($cached) ? $this->mergeRecursive($defaults, $cached) : $defaults;
    }

    /**
     * Get dynamic content for the Identity & Philosophy page.
     *
     * @return array<string, mixed>
     */
    public function getIdentityContent(): array
    {
        if (isset($this->memo['identity'])) {
            return $this->memo['identity'];
        }

        $cached = Cache::rememberForever(
            self::CACHE_PREFIX.'identity',
            fn (): array => $this->fetchFromDatabase(self::KEY_IDENTITY, 'content.identity'),
        );

        $defaults = config('content.identity', []);

        return $this->memo['identity'] = is_array($cached) ? $this->mergeRecursive($defaults, $cached) : $defaults;
    }

    /**
     * Persist updated Landing page content and invalidate related cache.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateLandingContent(array $data): void
    {
        $this->saveToDatabase(self::KEY_LANDING, $data, 'Dynamic web content for landing page');
        $this->clearCache('landing');
    }

    /**
     * Persist updated Identity page content and invalidate related cache.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateIdentityContent(array $data): void
    {
        $this->saveToDatabase(self::KEY_IDENTITY, $data, 'Dynamic web content for identity page');
        $this->clearCache('identity');
    }

    /**
     * Deteksi apakah data slide masih berupa template gajah/legacy lama yang belum pernah
     * diisi gambar maupun diedit oleh admin setelah revamp COMETS 2026.
     *
     * @param  array<int, mixed>  $slides
     */
    public function isUntouchedLegacySlides(array $slides, string $section): bool
    {
        $legacyParts = match ($section) {
            'logo_symbolism' => ['WINGS', 'NUMERAL 26', 'CIRCUIT', 'FULL EMBLEM'],
            'mascot' => ['TUSK', 'TRUNK', 'JACKET', 'FULL BODY'],
            default => null,
        };

        if ($legacyParts === null || count($slides) !== count($legacyParts)) {
            return false;
        }

        $parts = [];

        foreach ($slides as $slide) {
            if (! is_array($slide)) {
                return false;
            }

            $image = (string) ($slide['image'] ?? '');
            if ($image !== '' && ! str_contains($image, 'Placeholder.png')) {
                return false;
            }

            $parts[] = $slide['part'] ?? null;
        }

        return $parts === $legacyParts;
    }

    /**
     * Resolusi daftar slide Identitas (Logo / Maskot) dengan fallback otomatis
     * ke default COMETS 2026 jika data kosong atau masih berupa template legacy lama.
     *
     * @param  array<int, mixed>|null  $slides
     * @return array<int, array<string, mixed>>
     */
    public function resolveIdentitySlides(?array $slides, string $section): array
    {
        $normalized = array_values(array_filter(
            $slides ?? [],
            static fn (mixed $slide): bool => is_array($slide) && filled($slide['title'] ?? null),
        ));

        if ($normalized === [] || $this->isUntouchedLegacySlides($normalized, $section)) {
            /** @var array<int, array<string, mixed>> $defaults */
            $defaults = config("content.identity.{$section}.slides", []);

            return $defaults;
        }

        return $normalized;
    }

    /**
     * Normalisasi kode warna HEX menjadi format 6-digit kapital (#RRGGBB).
     * Mengembalikan null jika format tidak valid.
     */
    public function normalizeHexColor(?string $hex): ?string
    {
        if (! is_string($hex)) {
            return null;
        }

        $trimmed = ltrim(trim($hex), '#');

        if (preg_match('/^[0-9a-fA-F]{3}$/', $trimmed) === 1) {
            $trimmed = $trimmed[0].$trimmed[0].$trimmed[1].$trimmed[1].$trimmed[2].$trimmed[2];
        }

        if (preg_match('/^[0-9a-fA-F]{6}$/', $trimmed) !== 1) {
            return null;
        }

        return '#'.strtoupper($trimmed);
    }

    /**
     * Tentukan apakah warna HEX tergolong terang sehingga membutuhkan teks gelap agar kontras.
     */
    public function isLightHexColor(string $hex): bool
    {
        $normalized = $this->normalizeHexColor($hex);
        if ($normalized === null) {
            return false;
        }

        $r = hexdec(substr($normalized, 1, 2));
        $g = hexdec(substr($normalized, 3, 2));
        $b = hexdec(substr($normalized, 5, 2));

        $luminance = ((0.299 * $r) + (0.587 * $g) + (0.114 * $b)) / 255;

        return $luminance >= 0.58;
    }

    /**
     * Deteksi apakah data pilar warna masih berupa template legacy 4 warna lama
     * (Sky Wash, Butter Cream, Deep Plum, Snow White) yang belum pernah diubah.
     *
     * @param  array<int, mixed>  $pillars
     */
    public function isUntouchedLegacyColorPillars(array $pillars): bool
    {
        $legacyNames = ['Sky Wash', 'Butter Cream', 'Deep Plum', 'Snow White'];

        if (count($pillars) !== count($legacyNames)) {
            return false;
        }

        $names = [];
        foreach ($pillars as $pillar) {
            if (! is_array($pillar)) {
                return false;
            }
            $names[] = $pillar['name'] ?? null;
        }

        return $names === $legacyNames;
    }

    /**
     * Resolusi daftar pilar warna Identitas dengan normalisasi HEX otomatis,
     * kontras teks, dan fallback ke 3 warna resmi COMETS 2026 jika kosong/legacy.
     *
     * @param  array<int, mixed>|null  $pillars
     * @return array<int, array<string, mixed>>
     */
    public function resolveColorPillars(?array $pillars): array
    {
        $normalized = array_values(array_filter(
            $pillars ?? [],
            static fn (mixed $pillar): bool => is_array($pillar) && filled($pillar['name'] ?? null),
        ));

        if ($normalized === [] || $this->isUntouchedLegacyColorPillars($normalized)) {
            /** @var array<int, array<string, mixed>> $normalized */
            $normalized = config('content.identity.color_pillars.pillars', []);
        }

        return array_map(function (array $pillar, int $idx): array {
            $hex = $this->normalizeHexColor(is_string($pillar['hexLabel'] ?? null) ? $pillar['hexLabel'] : null)
                ?? '#252525';
            $isLight = $this->isLightHexColor($hex);

            return [
                'index' => (string) ($pillar['index'] ?? str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT)),
                'name' => (string) ($pillar['name'] ?? ''),
                'role' => (string) ($pillar['role'] ?? ''),
                'hexLabel' => $hex,
                'philosophy' => (string) ($pillar['philosophy'] ?? ''),
                'isLight' => $isLight,
                'swatchTextClass' => $isLight
                    ? 'text-canvas-base border border-white/15'
                    : 'text-text-primary border border-white/15',
            ];
        }, $normalized, array_keys($normalized));
    }

    /**
     * Invalidate content cache.
     * If $section is null, clear all content caches.
     */
    public function clearCache(?string $section = null): void
    {
        if ($section === null) {
            $this->memo = [];
            Cache::forget(self::CACHE_PREFIX.'landing');
            Cache::forget(self::CACHE_PREFIX.'identity');
            app(AppConfigService::class)->bumpStateVersion();

            return;
        }

        unset($this->memo[$section]);
        Cache::forget(self::CACHE_PREFIX.$section);
        app(AppConfigService::class)->bumpStateVersion();
    }

    /**
     * Fetch and decode JSON content from database with fallback to default config.
     *
     * @return array<string, mixed>
     */
    protected function fetchFromDatabase(string $dbKey, string $configKey): array
    {
        $defaults = config($configKey, []);

        try {
            $raw = AppConfig::query()->where('key', $dbKey)->value('value');

            if (! $raw) {
                return $defaults;
            }

            $decoded = json_decode($raw, true);

            if (! is_array($decoded)) {
                return $defaults;
            }

            return $this->mergeRecursive($defaults, $decoded);
        } catch (Throwable) {
            return $defaults;
        }
    }

    /**
     * Save content array as JSON into app_config table.
     *
     * @param  array<string, mixed>  $data
     */
    protected function saveToDatabase(string $dbKey, array $data, ?string $description = null): void
    {
        $encoded = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $attributes = ['value' => $encoded ?: '{}'];
        if ($description !== null) {
            $attributes['description'] = $description;
        }

        AppConfig::query()->updateOrCreate(['key' => $dbKey], $attributes);
    }

    /**
     * Deep merge defaults with overrides.
     * Associative arrays are merged recursively.
     * Indexed/list arrays in overrides replace defaults entirely (e.g. repeaters).
     *
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function mergeRecursive(array $defaults, array $overrides): array
    {
        $result = $defaults;

        foreach ($overrides as $key => $value) {
            if (is_array($value) && isset($result[$key]) && is_array($result[$key])) {
                if ($this->isAssoc($value) && $this->isAssoc($result[$key])) {
                    $result[$key] = $this->mergeRecursive($result[$key], $value);
                } else {
                    $result[$key] = $value;
                }
            } else {
                $result[$key] = $value ?? ($result[$key] ?? null);
            }
        }

        return $result;
    }

    /**
     * Determine if an array is associative (not a numeric list).
     *
     * @param  array<mixed>  $arr
     */
    protected function isAssoc(array $arr): bool
    {
        if ($arr === []) {
            return false;
        }

        return array_keys($arr) !== range(0, count($arr) - 1);
    }
}
