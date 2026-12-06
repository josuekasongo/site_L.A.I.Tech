<?php

namespace App\Filament\Resources;

use App\Filament\Actions\ReplyActionHelper;
use App\Filament\Resources\IdeaResource\Pages;
use App\Filament\Resources\IdeaResource\RelationManagers;
use App\Models\Idea;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IdeaResource extends Resource
{
    protected static ?string $model = Idea::class;

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';
    protected static ?string $navigationGroup = 'Interactions';
    protected static ?string $navigationLabel = 'Boîte à Idées (Labo)';
    protected static ?string $modelLabel = 'Idée / Proposition';
    protected static ?string $pluralModelLabel = 'Idées du Labo';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Détails de l\'idée')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('name')->label('Nom complet')->required(),
                            Forms\Components\TextInput::make('email')->label('Email')->email()->required(),
                            Forms\Components\TextInput::make('sector')->label('Secteur')->required(),
                        ]),
                        Forms\Components\RichEditor::make('description')->label('Description du projet')->required()->columnSpanFull(),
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
                Tables\Columns\TextColumn::make('sector')->label('Secteur')->searchable()->badge(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->html()
                    ->limit(60)
                    ->tooltip(fn ($record) => strip_tags($record->description))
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
                    'idée / proposition',
                    fn (Idea $record): string => 'Re: Votre idée (' . $record->sector . ') - L.A.I. TECH',
                    fn (Idea $record): string => trim(html_entity_decode(strip_tags($record->description))),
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
            'index' => Pages\ListIdeas::route('/'),
            'create' => Pages\CreateIdea::route('/create'),
            'edit' => Pages\EditIdea::route('/{record}/edit'),
        ];
    }
}
