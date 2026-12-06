<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_update_site_settings_and_public_pages_reflect_changes(): void
    {
        $admin = User::first() ?? User::factory()->create();
        $this->actingAs($admin);

        Cache::forget(SiteSetting::CACHE_KEY);

        $this->get(ManageSiteSettings::getUrl())->assertOk();

        Livewire::test(ManageSiteSettings::class)
            ->assertSuccessful()
            ->fillForm([
                'hero_title_line1' => 'Nouveau Laboratoire',
                'phone' => '+243 990001122',
                'whatsapp_number' => '243990001122',
                'email' => 'contact-test@laitech.org',
                'facebook_url' => 'https://facebook.com/laitech.official',
                'tiktok_url' => 'https://tiktok.com/@laitech',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        Cache::forget(SiteSetting::CACHE_KEY);

        $this->get('/')
            ->assertOk()
            ->assertSee('Nouveau Laboratoire')
            ->assertSee('+243 990001122')
            ->assertSee('https://facebook.com/laitech.official', false)
            ->assertSee('https://tiktok.com/@laitech', false);

        foreach (['/labo', '/atelier', '/expertises', '/boutique', '/apropos', '/membres', '/contact'] as $route) {
            $this->get($route)
                ->assertOk()
                ->assertSee('contact-test@laitech.org');
        }
    }
}
