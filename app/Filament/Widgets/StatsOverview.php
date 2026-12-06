<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use App\Models\Idea;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Produits', Product::count())
                ->description('Produits en boutique')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('success'),
            Stat::make('Nouveaux Messages', Contact::count())
                ->description('Demandes de contact reçues')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('primary'),
            Stat::make('Idées Soumises', Idea::count())
                ->description('Propositions du labo')
                ->descriptionIcon('heroicon-m-light-bulb')
                ->color('warning'),
        ];
    }
}
