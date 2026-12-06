<?php

namespace Tests\Feature;

use App\Filament\Widgets\StatsOverview;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardStatsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dashboard_stats_overview_renders_all_clickable_cards(): void
    {
        $admin = User::first() ?? User::factory()->create();
        $this->actingAs($admin);

        Livewire::test(StatsOverview::class)
            ->assertSuccessful()
            ->assertSee('Total Produits')
            ->assertSee('Messages de Contact')
            ->assertSee('Idées Soumises')
            ->assertSee("Domaines d'Expertise")
            ->assertSee('Projets du Labo')
            ->assertSee("Projets de l'Atelier")
            ->assertSee("Membres de l'équipe")
            ->assertSee('Infos &amp; Diaporama', false)
            ->assertSee('Site Public')
            ->assertSee('/admin/products', false)
            ->assertSee('/admin/contacts', false)
            ->assertSee('/admin/ideas', false)
            ->assertSee('/admin/services', false)
            ->assertSee('/admin/projects', false)
            ->assertSee('/admin/team-members', false)
            ->assertSee('/admin/manage-site-settings', false);

        $this->get('/admin')->assertOk();
    }
}
