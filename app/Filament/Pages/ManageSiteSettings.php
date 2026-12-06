<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'L.A.I TECH';

    protected static ?string $navigationLabel = 'Informations & Accueil';

    protected static ?string $title = "Informations du Site & Page d'Accueil";

    protected static ?int $navigationSort = 99;

    protected static string $view = 'filament.pages.manage-site-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::current();

        $this->form->fill($settings->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Paramètres du site')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make("Page d'Accueil & Diaporama")
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Forms\Components\FileUpload::make('hero_slides')
                                    ->label("Images du diaporama automatique (Page d'accueil)")
                                    ->multiple()
                                    ->reorderable()
                                    ->appendFiles()
                                    ->image()
                                    ->disk('public')
                                    ->directory('hero')
                                    ->imagePreviewHeight('150')
                                    ->panelLayout('grid')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(4096)
                                    ->helperText("Ces images défilent automatiquement en arrière-plan de la page d'accueil. Vous pouvez en ajouter, en supprimer ou les glisser pour changer l'ordre.")
                                    ->columnSpanFull(),
                                Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('hero_badge')
                                        ->label('Badge en haut du titre')
                                        ->required()
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('hero_subtitle')
                                        ->label('Sous-titre / Devise')
                                        ->required()
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('hero_title_line1')
                                        ->label('Titre principal (Ligne 1)')
                                        ->required()
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('hero_title_line2')
                                        ->label('Titre principal (Ligne 2 en couleur)')
                                        ->required()
                                        ->maxLength(255),
                                ]),
                                Forms\Components\Textarea::make('hero_description')
                                    ->label("Description d'introduction")
                                    ->rows(3)
                                    ->required()
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make('Coordonnées & Horaires')
                            ->icon('heroicon-o-phone')
                            ->schema([
                                Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('site_name')
                                        ->label("Nom de l'entreprise")
                                        ->required()
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('email')
                                        ->label('Email de contact')
                                        ->email()
                                        ->required()
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('phone')
                                        ->label('Téléphone affiché (ex: +243 993676906)')
                                        ->required()
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('whatsapp_number')
                                        ->label('Numéro WhatsApp sans + (ex: 243993676906)')
                                        ->helperText('Utilisé pour le bouton WhatsApp et les commandes en boutique.')
                                        ->required()
                                        ->maxLength(50),
                                    Forms\Components\TextInput::make('address')
                                        ->label('Adresse courte (Pied de page)')
                                        ->required()
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('full_address')
                                        ->label('Adresse complète (Page Contact)')
                                        ->required()
                                        ->maxLength(255),
                                ]),
                                Forms\Components\Section::make("Heures d'ouverture & Pied de page")
                                    ->schema([
                                        Forms\Components\Grid::make(3)->schema([
                                            Forms\Components\TextInput::make('opening_hours_weekdays')
                                                ->label('Semaine')
                                                ->required()
                                                ->maxLength(255),
                                            Forms\Components\TextInput::make('opening_hours_saturday')
                                                ->label('Samedi')
                                                ->required()
                                                ->maxLength(255),
                                            Forms\Components\TextInput::make('opening_status')
                                                ->label('Statut')
                                                ->required()
                                                ->maxLength(255),
                                        ]),
                                        Forms\Components\Textarea::make('footer_description')
                                            ->label('Texte de présentation (Pied de page)')
                                            ->rows(2)
                                            ->required()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Réseaux Sociaux')
                            ->icon('heroicon-o-share')
                            ->schema([
                                Forms\Components\Placeholder::make('whatsapp_note')
                                    ->label('WhatsApp')
                                    ->content(fn (): string => 'Le bouton WhatsApp utilise automatiquement le numéro configuré dans l’onglet « Coordonnées & Horaires ».'),
                                Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('facebook_url')
                                        ->label('Lien Facebook')
                                        ->placeholder('https://facebook.com/votre-page')
                                        ->url()
                                        ->maxLength(500),
                                    Forms\Components\TextInput::make('instagram_url')
                                        ->label('Lien Instagram')
                                        ->placeholder('https://instagram.com/votre-compte')
                                        ->url()
                                        ->maxLength(500),
                                    Forms\Components\TextInput::make('linkedin_url')
                                        ->label('Lien LinkedIn')
                                        ->placeholder('https://linkedin.com/company/votre-page')
                                        ->url()
                                        ->maxLength(500),
                                    Forms\Components\TextInput::make('tiktok_url')
                                        ->label('Lien TikTok')
                                        ->placeholder('https://tiktok.com/@votre-compte')
                                        ->url()
                                        ->maxLength(500),
                                ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    /**
     * @return array<int, Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Enregistrer les modifications')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $settings = SiteSetting::current();
        $settings->fill($state);
        $settings->save();

        Notification::make()
            ->title('Informations mises à jour')
            ->body("Les informations du site et les images de l'accueil ont été enregistrées.")
            ->success()
            ->send();
    }
}
