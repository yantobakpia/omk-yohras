<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    public const CACHE_KEY = 'omk.settings';

    protected $fillable = [
        'key',
        'value',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * @return array<string, string|null>
     */
    public static function allCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => self::query()->pluck('value', 'key')->all());
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return self::allCached()[$key] ?? $default;
    }

    public static function put(string $key, ?string $value): void
    {
        self::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function imageUrl(string $key): ?string
    {
        $path = self::get($key);

        return $path ? Storage::disk('public')->url($path) : null;
    }

    /**
     * Palet warna situs yang bisa diubah lewat menu Identitas Situs.
     *
     * @return array<string, array{label: string, default: string}>
     */
    public static function palette(): array
    {
        return [
            'color_background' => ['label' => 'Latar halaman', 'default' => '#F7F5EF'],
            'color_background_soft' => ['label' => 'Latar panel / header', 'default' => '#EFECE2'],
            'color_heading' => ['label' => 'Judul (h1-h4)', 'default' => '#24362A'],
            'color_text' => ['label' => 'Teks utama', 'default' => '#202820'],
            'color_text_muted' => ['label' => 'Teks sekunder', 'default' => '#4D564D'],
            'color_accent' => ['label' => 'Aksen / tombol', 'default' => '#344D3B'],
            'color_accent_strong' => ['label' => 'Aksen gelap (hover)', 'default' => '#24362A'],
            'color_highlight' => ['label' => 'Sorotan / lencana', 'default' => '#B4975A'],
            'color_highlight_soft' => ['label' => 'Sorotan lembut', 'default' => '#D8C79B'],
            'color_hero_name' => ['label' => 'Nama organisasi (header beranda)', 'default' => '#FFFFFF'],
            'color_hero_parish' => ['label' => 'Nama paroki (header beranda)', 'default' => '#B4975A'],
            'color_hero_tagline' => ['label' => 'Slogan (header beranda)', 'default' => '#F7F5EF'],
            'color_hero_description' => ['label' => 'Deskripsi singkat (header beranda)', 'default' => '#F7F5EF'],
            'color_footer_background' => ['label' => 'Footer: latar', 'default' => '#24362A'],
            'color_footer_text' => ['label' => 'Footer: teks', 'default' => '#F7F5EF'],
            'color_footer_accent' => ['label' => 'Footer: judul/aksen', 'default' => '#D8C79B'],
        ];
    }

    /**
     * Nilai hero header beranda: opasitas foto dan tingkat kegelapan smoke.
     *
     * @return array{opacity: int, smoke: int}
     */
    public static function heroOverlay(): array
    {
        return [
            'opacity' => self::percentage('hero_opacity', 50),
            'smoke' => self::percentage('hero_smoke', 60),
        ];
    }

    private static function percentage(string $key, int $default): int
    {
        $value = self::get($key);

        return is_numeric($value) ? max(0, min(100, (int) $value)) : $default;
    }

    /**
     * Variabel CSS palet dari pengaturan, jatuh ke nilai bawaan bila kosong.
     *
     * @return array<string, string>
     */
    public static function paletteVariables(): array
    {
        $variables = [];

        foreach (self::palette() as $key => $meta) {
            $value = self::get($key);

            $variables['--'.$key] = self::isHexColor($value) ? $value : $meta['default'];
        }

        return $variables;
    }

    /**
     * @return array<string, string>
     */
    public static function contrastVariables(): array
    {
        $colors = self::paletteVariables();

        return [
            '--color-on-accent' => self::isDark($colors['--color_accent']) ? '#F7F5EF' : '#202820',
            '--color-on-highlight' => self::isDark($colors['--color_highlight']) ? '#F7F5EF' : '#202820',
        ];
    }

    /**
     * Peta variabel tema situs: warna lama (dipakai kelas Tailwind) -> sumber palet.
     *
     * @return array<string, string>
     */
    public static function themeAliases(): array
    {
        return [
            '--color-forest' => 'var(--color_accent, #344d3b)',
            '--color-forest-deep' => 'var(--color_accent_strong, #24362a)',
            '--color-heading' => 'var(--color_heading, #24362a)',
            '--color-sage' => 'var(--color_text_muted, #78866b)',
            '--color-ivory' => 'var(--color_background, #f7f5ef)',
            '--color-ivory-deep' => 'var(--color_background_soft, #efece2)',
            '--color-ink' => 'var(--color_text, #202820)',
            '--color-ink-soft' => 'var(--color_text_muted, #4d564d)',
            '--color-gold' => 'var(--color_highlight, #b4975a)',
            '--color-gold-soft' => 'var(--color_highlight_soft, #d8c79b)',
            '--color-hero-name' => 'var(--color_hero_name, #ffffff)',
            '--color-hero-parish' => 'var(--color_hero_parish, #b4975a)',
            '--color-hero-tagline' => 'var(--color_hero_tagline, #f7f5ef)',
            '--color-hero-description' => 'var(--color_hero_description, #f7f5ef)',
            '--color-footer-bg' => 'var(--color_footer_background, #24362a)',
            '--color-footer-text' => 'var(--color_footer_text, #f7f5ef)',
            '--color-footer-accent' => 'var(--color_footer_accent, #d8c79b)',
        ];
    }

    public static function isHexColor(?string $value): bool
    {
        return is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1;
    }

    /**
     * Baris repeater panel admin: satu baris dua pemilih warna (latar + teks).
     *
     * @return array<int, array<string, string|null>>
     */
    public static function paletteEditorRows(): array
    {
        return array_map(fn (array $group): array => [
            'label' => $group['label'],
            'background_key' => $group['background'],
            'background' => self::settingColor($group['background']),
            'text_key' => $group['text'],
            'text' => self::settingColor($group['text']),
        ], self::paletteGroups());
    }

    /**
     * @return array<int, array{label: string, background: string, text: string}>
     */
    public static function paletteGroups(): array
    {
        return [
            ['label' => 'Latar halaman', 'background' => 'color_background', 'text' => 'color_text'],
            ['label' => 'Judul', 'background' => 'color_background_soft', 'text' => 'color_heading'],
            ['label' => 'Teks sekunder', 'background' => 'color_background', 'text' => 'color_text_muted'],
            ['label' => 'Tombol / aksen', 'background' => 'color_accent', 'text' => 'color_accent_strong'],
            ['label' => 'Sorotan / lencana', 'background' => 'color_highlight', 'text' => 'color_highlight_soft'],
        ];
    }

    private static function settingColor(string $key): ?string
    {
        $value = self::get($key);

        return self::isHexColor($value) ? $value : (self::palette()[$key]['default'] ?? null);
    }

    private static function isDark(string $hex): bool
    {
        [$r, $g, $b] = array_map(static fn (string $chunk): int => hexdec($chunk), str_split(ltrim($hex, '#'), 2));

        return (0.299 * $r + 0.587 * $g + 0.114 * $b) < 140;
    }
}
