<?php

namespace App\Filament\Resources\IdeaResource\Pages;

use App\Filament\Actions\ReplyActionHelper;
use App\Filament\Resources\IdeaResource;
use App\Models\Idea;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIdea extends EditRecord
{
    protected static string $resource = IdeaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ReplyActionHelper::headerAction(
                'idée / proposition',
                fn (Idea $record): string => 'Re: Votre idée (' . $record->sector . ') - L.A.I. TECH',
                fn (Idea $record): string => trim(html_entity_decode(strip_tags($record->description))),
            ),
            Actions\DeleteAction::make(),
        ];
    }
}
