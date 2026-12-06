<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationGroup = 'Boutique & Produits';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations Principales')
                    ->description('Détails généraux du produit')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre du Produit')
                                    ->required()
                                    ->columnSpan(2),
                                Forms\Components\TextInput::make('price')
                                    ->label('Prix (ex: 45.000 FC ou 25$)')
                                    ->required()
                                    ->columnSpan(1),
                            ]),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('category')
                                    ->label('Catégorie')
                                    ->options([
                                        'elec' => 'Électricité & Énergie',
                                        'electronique' => 'Électronique & IoT',
                                        'info' => 'Informatique & Réseaux',
                                        'proto' => 'Prototypage & Impression 3D',
                                        'construction' => 'Construction & Bâtiment',
                                        'meca' => 'Mécanique & Robotique',
                                        'vitrine' => 'Vitrine & Peinture',
                                    ])
                                    ->required(),
                                Forms\Components\TextInput::make('badge')
                                    ->label('Badge promo/tag (ex: Populaire, -10%, Pro)'),
                                Forms\Components\Select::make('stock_status')
                                    ->label('Disponibilité')
                                    ->options([
                                        'En stock' => 'En stock',
                                        'Sur commande' => 'Sur commande',
                                        'Rupture' => 'Rupture temporaire',
                                    ])
                                    ->default('En stock'),
                            ]),
                        Forms\Components\Textarea::make('description')
                            ->label('Description courte')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columnSpan(2),
                Forms\Components\Section::make('Paramètres & Média')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Photo du Produit')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->imagePreviewHeight('120')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(3072),
                        Forms\Components\TextInput::make('order')
                            ->label('Ordre de tri')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Mettre en vedette (Accueil)')
                            ->default(false),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Visible dans la boutique')
                            ->default(true),
                    ])->columnSpan(1),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Photo')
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
                Tables\Columns\TextColumn::make('category')
                    ->label('Catégorie')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'elec' => 'Électricité & Énergie',
                        'electronique' => 'Électronique & IoT',
                        'info' => 'Informatique & Réseaux',
                        'proto' => 'Prototypage',
                        'construction' => 'Construction',
                        'meca' => 'Mécanique',
                        'vitrine' => 'Vitrine & Peinture',
                        default => $state,
                    })
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')->label('Prix')->sortable(),
                Tables\Columns\TextColumn::make('badge')->label('Badge')->badge()->color('warning'),
                Tables\Columns\IconColumn::make('is_active')->label('Visible')->boolean()->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->label('Vedette')->boolean()->sortable(),
            ])
            ->defaultSort('order', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Filtrer par catégorie')
                    ->options([
                        'elec' => 'Électricité & Énergie',
                        'electronique' => 'Électronique & IoT',
                        'info' => 'Informatique & Réseaux',
                        'proto' => 'Prototypage & Impression 3D',
                        'construction' => 'Construction & Bâtiment',
                        'meca' => 'Mécanique & Robotique',
                        'vitrine' => 'Vitrine & Peinture',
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
