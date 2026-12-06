<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Filament\Resources\ServiceResource\RelationManagers;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';
    protected static ?string $navigationGroup = 'L.A.I TECH';
    protected static ?string $navigationLabel = 'Expertises (Services)';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Détails de l\'expertise')
                    ->schema([
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Titre du Domaine / Service')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\TextInput::make('icon')
                                ->label('Icône / Emoji (ex: 💻, ⚡, 🤖)')
                                ->placeholder('💻')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('order')
                                ->label('Ordre d\'affichage')
                                ->numeric()
                                ->default(0),
                        ]),
                        Forms\Components\Textarea::make('description')
                            ->label('Description courte')
                            ->rows(3)
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\TagsInput::make('key_points')
                            ->label('Points clés & compétences (Appuyez sur Entrée pour chaque compétence)')
                            ->placeholder('Ajouter une compétence...')
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('image')
                            ->label('Image d\'illustration')
                            ->image()
                            ->disk('public')
                            ->directory('services')
                            ->imagePreviewHeight('120')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(3072)
                            ->columnSpan(1),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Actif et visible sur le site')
                            ->default(true)
                            ->columnSpan(1),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order')
                    ->label('#')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('image')
                    ->label('Illustration')
                    ->getStateUsing(function ($record) {
                        if (empty($record->image)) {
                            return null;
                        }
                        if (str_starts_with($record->image, 'http://') || str_starts_with($record->image, 'https://')) {
                            return $record->image;
                        }
                        if (str_starts_with($record->image, '/assets/') || str_starts_with($record->image, 'assets/')) {
                            return url(ltrim($record->image, '/'));
                        }
                        return asset('storage/' . ltrim($record->image, '/'));
                    })
                    ->defaultImageUrl(asset('assets/images/placeholder.png')),
                Tables\Columns\TextColumn::make('icon')
                    ->label('Icône')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Domaine d\'expertise')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Visible')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('order', 'asc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
