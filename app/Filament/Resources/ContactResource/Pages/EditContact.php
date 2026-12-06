<?php

namespace App\Filament\Resources\ContactResource\Pages;

use App\Filament\Actions\ReplyActionHelper;
use App\Filament\Resources\ContactResource;
use App\Models\Contact;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditContact extends EditRecord
{
    protected static string $resource = ContactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ReplyActionHelper::headerAction(
                'message de contact',
                fn (Contact $record): string => 'Re: ' . $record->subject . ' - L.A.I. TECH',
                fn (Contact $record): string => $record->message,
            ),
            Actions\DeleteAction::make(),
        ];
    }
}
