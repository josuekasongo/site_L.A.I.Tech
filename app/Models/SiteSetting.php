<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    public const CACHE_KEY = 'site_settings.current';

    protected $fillable = [
        'site_name',
        'hero_badge',
        'hero_title_line1',
        'hero_title_line2',
        'hero_subtitle',
        'hero_description',
        'hero_slides',
        'phone',
        'whatsapp_number',
        'email',
        'address',
        'full_address',
        'opening_hours_weekdays',
        'opening_hours_saturday',
        'opening_status',
        'footer_description',
        'facebook_url',
        'instagram_url',
        'linkedin_url',
        'tiktok_url',
    ];

    protected $casts = [
        'hero_slides' => 'array',
    ];

    protected static function booted(): void
    {
        $flush = static fn () => Cache::forget(self::CACHE_KEY);

        static::saved($flush);
        static::deleted($flush);
    }

    /**
     * Default attribute values used as fallback when seeding or before migration.
     *
     * @return array<string, mixed>
     */
    public static function defaultAttributes(): array
    {
        return [
            'site_name' => 'L.A.I. TECH',
            'hero_badge' => 'Innovation et Technologie',
            'hero_title_line1' => 'Laboratoire et Atelier des',
            'hero_title_line2' => 'Innovations Technologiques',
            'hero_subtitle' => "« De l'idée à l'innovation, de l'innovation à la réalisation. »",
            'hero_description' => "Nous concevons, fabriquons et maintenons des solutions technologiques modernes, fiables et adaptées aux besoins des particuliers, des entreprises et des industries.",
            'hero_slides' => [
                'hero/hero_bg_1.jpg',
                'hero/hero_bg_2.jpg',
                'hero/hero_bg_3.jpg',
                'hero/hero_bg_4.jpg',
            ],
            'phone' => '+243 993676906',
            'whatsapp_number' => '243993676906',
            'email' => 'laitech64@gmail.com',
            'address' => 'Goma, RDC',
            'full_address' => 'Goma, République Démocratique du Congo',
            'opening_hours_weekdays' => 'Lundi - Vendredi : 8h00 - 17h00',
            'opening_hours_saturday' => 'Samedi : 9h00 - 14h00',
            'opening_status' => 'Atelier ouvert aux visites',
            'footer_description' => 'Laboratoire et Atelier des Innovations Technologiques. Recherche, Conception, Prototypage et Maintenance.',
            'facebook_url' => null,
            'instagram_url' => null,
            'linkedin_url' => null,
            'tiktok_url' => null,
        ];
    }

    /**
     * Retrieve the cached active site settings row (or defaults if unavailable).
     */
    public static function current(): self
    {
        try {
            if (! Schema::hasTable('site_settings')) {
                return new self(self::defaultAttributes());
            }

            return Cache::rememberForever(self::CACHE_KEY, function (): self {
                return self::query()->first() ?? self::query()->create(self::defaultAttributes());
            });
        } catch (\Throwable) {
            return new self(self::defaultAttributes());
        }
    }

    public function whatsappDigits(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp_number);

        return $digits !== '' ? $digits : '243993676906';
    }

    public function whatsappUrl(?string $message = null): string
    {
        $url = 'https://wa.me/' . $this->whatsappDigits();

        return $message !== null && $message !== ''
            ? $url . '?text=' . urlencode($message)
            : $url;
    }

    public function telHref(): string
    {
        $clean = preg_replace('/[^\d+]/', '', (string) $this->phone);

        return 'tel:' . ($clean !== '' ? $clean : '+243993676906');
    }

    /**
     * Resolve public URLs for the home hero slideshow images.
     *
     * @return list<string>
     */
    public function heroSlideUrls(): array
    {
        $slides = is_array($this->hero_slides) ? array_values(array_filter($this->hero_slides)) : [];

        if ($slides === []) {
            return [
                '/assets/images/hero_bg_1.jpg',
                '/assets/images/hero_bg_2.jpg',
                '/assets/images/hero_bg_3.jpg',
                '/assets/images/hero_bg_4.jpg',
            ];
        }

        return array_map(static function (string $path): string {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
                return $path;
            }

            return asset('storage/' . ltrim($path, '/'));
        }, $slides);
    }
}
