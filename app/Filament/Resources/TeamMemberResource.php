<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamMemberResource\Pages;
use App\Filament\Resources\TeamMemberResource\RelationManagers;
use App\Models\TeamMember;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TeamMemberResource extends Resource
{
    protected static ?string $model = TeamMember::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'L.A.I TECH';
    protected static ?string $navigationLabel = 'Membres de l\'équipe';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du membre')
                    ->schema([
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nom Complet')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\TextInput::make('role')
                                ->label('Rôle / Titre du poste')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\Select::make('category')
                                ->label('Catégorie')
                                ->options([
                                    'fondateur' => 'Membre Fondateur',
                                    'equipe' => 'Équipe Opérationnelle',
                                ])
                                ->default('equipe')
                                ->required(),
                        ]),
                        Forms\Components\Textarea::make('bio')
                            ->label('Biographie / Description')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\TextInput::make('email')
                                ->label('Adresse Email')
                                ->email(),
                            Forms\Components\TextInput::make('phone')
                                ->label('Numéro de Téléphone'),
                            Forms\Components\TextInput::make('linkedin_url')
                                ->label('Lien LinkedIn'),
                        ]),
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\FileUpload::make('image')
                                ->label('Photo de Profil')
                                ->image()
                                ->disk('public')
                                ->directory('team')
                                ->imagePreviewHeight('120')
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                ->maxSize(2048),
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
                    ->label('Photo')
                    ->circular()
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
                    ->defaultImageUrl(asset('assets/images/avatar_placeholder.png')),
                Tables\Columns\TextColumn::make('name')->label('Nom')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('role')->label('Rôle')->searchable(),
                Tables\Columns\TextColumn::make('category')
                    ->label('Catégorie')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'fondateur' => 'Fondateur',
                        'equipe' => 'Équipe',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'fondateur' => 'danger',
                        'equipe' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\IconColumn::make('is_active')->label('Visible')->boolean()->sortable(),
                Tables\Columns\TextColumn::make('order')->label('#')->sortable(),
            ])
            ->defaultSort('order', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'fondateur' => 'Fondateurs',
                        'equipe' => 'Équipe',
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
            'index' => Pages\ListTeamMembers::route('/'),
            'create' => Pages\CreateTeamMember::route('/create'),
            'edit' => Pages\EditTeamMember::route('/{record}/edit'),
        ];
    }
}
