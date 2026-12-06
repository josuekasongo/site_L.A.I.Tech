<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Resources\ContactResource;
use App\Filament\Resources\IdeaResource;
use App\Filament\Resources\ProductResource;
use App\Filament\Resources\ProjectResource;
use App\Filament\Resources\ServiceResource;
use App\Filament\Resources\TeamMemberResource;
use App\Models\Contact;
use App\Models\Idea;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static bool $isLazy = false;

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        $pendingContacts = Contact::whereNull('replied_at')->count();
        $pendingIdeas = Idea::whereNull('replied_at')->count();

        $cardAttributes = [
            'class' => 'cursor-pointer transition hover:ring-2 hover:ring-primary-500/60',
        ];

        return [
            Stat::make('Total Produits', Product::count())
                ->description('Produits en boutique')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('success')
                ->url(ProductResource::getUrl('index'))
                ->extraAttributes($cardAttributes),

            Stat::make('Messages de Contact', Contact::count())
                ->description($pendingContacts > 0 ? "{$pendingContacts} en attente de réponse" : 'Toutes les demandes traitées')
                ->descriptionIcon('heroicon-m-envelope')
                ->color($pendingContacts > 0 ? 'primary' : 'success')
                ->url(ContactResource::getUrl('index'))
                ->extraAttributes($cardAttributes),

            Stat::make('Idées Soumises', Idea::count())
                ->description($pendingIdeas > 0 ? "{$pendingIdeas} en attente de réponse" : 'Toutes les idées traitées')
                ->descriptionIcon('heroicon-m-light-bulb')
                ->color($pendingIdeas > 0 ? 'warning' : 'success')
                ->url(IdeaResource::getUrl('index'))
                ->extraAttributes($cardAttributes),

            Stat::make("Domaines d'Expertise", Service::count())
                ->description('Services & compétences')
                ->descriptionIcon('heroicon-m-wrench-screwdriver')
                ->color('info')
                ->url(ServiceResource::getUrl('index'))
                ->extraAttributes($cardAttributes),

            Stat::make('Projets du Labo', Project::where('type', 'labo')->count())
                ->description('Pôle R&D')
                ->descriptionIcon('heroicon-m-beaker')
                ->color('info')
                ->url(ProjectResource::getUrl('index', ['tableFilters' => ['type' => ['value' => 'labo']]]))
                ->extraAttributes($cardAttributes),

            Stat::make("Projets de l'Atelier", Project::where('type', 'atelier')->count())
                ->description('Prototypage & fabrication')
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('warning')
                ->url(ProjectResource::getUrl('index', ['tableFilters' => ['type' => ['value' => 'atelier']]]))
                ->extraAttributes($cardAttributes),

            Stat::make("Membres de l'équipe", TeamMember::count())
                ->description('Fondateurs & équipe')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->url(TeamMemberResource::getUrl('index'))
                ->extraAttributes($cardAttributes),

            Stat::make('Infos & Diaporama', 'Site')
                ->description('Réseaux, contacts & accueil')
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('info')
                ->url(ManageSiteSettings::getUrl())
                ->extraAttributes($cardAttributes),

            Stat::make('Site Public', 'En ligne')
                ->description('Voir le site L.A.I. TECH')
                ->descriptionIcon('heroicon-m-globe-alt')
                ->color('gray')
                ->url(route('home'), shouldOpenInNewTab: true)
                ->extraAttributes($cardAttributes),
        ];
    }
}
