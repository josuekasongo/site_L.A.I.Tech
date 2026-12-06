<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Resources\ProjectResource\RelationManagers;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'L.A.I TECH';
    protected static ?string $navigationLabel = 'Projets / Réalisations';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Détails du Projet / Innovation')
                    ->schema([
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Titre du Projet')
                                ->required()
                                ->columnSpan(2)
                                ->maxLength(255),
                            Forms\Components\Select::make('type')
                                ->label('Pôle concerné')
                                ->options([
                                    'labo' => '🧪 Pôle LAB (Recherche & Dév.)',
                                    'atelier' => '🛠️ Pôle ATELIER (Fabrication & Prototypage)',
                                ])
                                ->default('labo')
                                ->required(),
                        ]),
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\TextInput::make('category')
                                ->label('Catégorie / Gamme (ex: L.A.I Smart - Domotique)')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('status')
                                ->label('Statut (ex: Tests, Modélisation, En cours, Livré)')
                                ->default('En cours')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('client')
                                ->label('Client / Partenaire (Optionnel)')
                                ->maxLength(255),
                        ]),
                        Forms\Components\Textarea::make('description')
                            ->label('Description du projet')
                            ->rows(3)
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\FileUpload::make('image')
                                ->label('Image du projet')
                                ->image()
                                ->disk('public')
                                ->directory('projects')
                                ->imagePreviewHeight('120')
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                ->maxSize(3072),
                            Forms\Components\TextInput::make('order')
                                ->label('Ordre d\'affichage')
                                ->numeric()
                                ->default(0),
                            Forms\Components\Toggle::make('is_active')
                                ->label('Visible sur le site')
                                ->default(true),
                        ]),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Image')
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
                Tables\Columns\TextColumn::make('title')->label('Titre')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Pôle')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'labo' => '🧪 LAB (R&D)',
                        'atelier' => '🛠️ ATELIER',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'labo' => 'info',
                        'atelier' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('status')->label('Statut')->badge()->color('success'),
                Tables\Columns\TextColumn::make('category')->label('Catégorie')->searchable(),
                Tables\Columns\IconColumn::make('is_active')->label('Visible')->boolean()->sortable(),
                Tables\Columns\TextColumn::make('order')->label('#')->sortable(),
            ])
            ->defaultSort('order', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'labo' => 'Pôle LAB (R&D)',
                        'atelier' => 'Pôle ATELIER',
                    ]),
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
