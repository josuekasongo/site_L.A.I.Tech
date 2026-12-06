<?php

namespace App\Filament\Resources;

use App\Filament\Actions\ReplyActionHelper;
use App\Filament\Resources\ContactResource\Pages;
use App\Filament\Resources\ContactResource\RelationManagers;
use App\Models\Contact;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationGroup = 'Interactions';
    protected static ?string $navigationLabel = 'Messages reçus (Contacts)';
    protected static ?string $modelLabel = 'Message de Contact';
    protected static ?string $pluralModelLabel = 'Messages de Contact';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Message de Contact')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('name')->label('Nom')->required(),
                            Forms\Components\TextInput::make('email')->label('Email')->email()->required(),
                            Forms\Components\TextInput::make('subject')->label('Sujet')->required()->columnSpanFull(),
                        ]),
                        Forms\Components\Textarea::make('message')->label('Message')->required()->columnSpanFull()->rows(5),
                    ]),
                ReplyActionHelper::replyHistorySection(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nom')->searchable(),
                Tables\Columns\TextColumn::make('email')->label('Email')->searchable(),
                Tables\Columns\TextColumn::make('subject')->label('Sujet')->searchable()->limit(30),
                Tables\Columns\TextColumn::make('message')
                    ->label('Message')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->message)
                    ->searchable(),
                ReplyActionHelper::statusColumn(),
                Tables\Columns\TextColumn::make('created_at')->label('Reçu le')->dateTime()->sortable(),
            ])
            ->filters([
                ReplyActionHelper::repliedFilter(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                ReplyActionHelper::tableAction(
                    'message de contact',
                    fn (Contact $record): string => 'Re: ' . $record->subject . ' - L.A.I. TECH',
                    fn (Contact $record): string => $record->message,
                ),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContacts::route('/'),
            'create' => Pages\CreateContact::route('/create'),
            'edit' => Pages\EditContact::route('/{record}/edit'),
        ];
    }
}
