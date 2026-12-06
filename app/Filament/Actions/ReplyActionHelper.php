<?php

namespace App\Filament\Actions;

use App\Mail\AdminReplyMail;
use Filament\Actions\Action as PageAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Actions\Action as TableAction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;

class ReplyActionHelper
{
    /**
     * Build a table row action to reply by email to a visitor submission.
     */
    public static function tableAction(
        string $contextLabel,
        callable $defaultSubject,
        callable $originalBody,
    ): TableAction {
        return self::configure(
            TableAction::make('reply'),
            $contextLabel,
            $defaultSubject,
            $originalBody,
        );
    }

    /**
     * Build a page header action (e.g. Edit/View page) to reply by email.
     */
    public static function headerAction(
        string $contextLabel,
        callable $defaultSubject,
        callable $originalBody,
    ): PageAction {
        return self::configure(
            PageAction::make('reply'),
            $contextLabel,
            $defaultSubject,
            $originalBody,
        );
    }

    /**
     * Shared status badge column for reply tracking.
     */
    public static function statusColumn(): Tables\Columns\TextColumn
    {
        return Tables\Columns\TextColumn::make('replied_at')
            ->label('Statut')
            ->badge()
            ->getStateUsing(fn (Model $record): string => $record->replied_at ? 'Répondu' : 'En attente')
            ->color(fn (string $state): string => $state === 'Répondu' ? 'success' : 'warning')
            ->tooltip(fn (Model $record): ?string => $record->replied_at
                ? 'Répondu le ' . $record->replied_at->format('d/m/Y H:i') . ($record->replied_by ? " par {$record->replied_by}" : '')
                : 'Aucune réponse envoyée')
            ->sortable();
    }

    /**
     * Shared filter for replied / pending records.
     */
    public static function repliedFilter(): Tables\Filters\TernaryFilter
    {
        return Tables\Filters\TernaryFilter::make('replied_at')
            ->label('Statut de réponse')
            ->nullable()
            ->trueLabel('Répondus')
            ->falseLabel('En attente');
    }

    /**
     * Read-only section displaying the last reply sent on the View/Edit form.
     */
    public static function replyHistorySection(): Forms\Components\Section
    {
        return Forms\Components\Section::make('Dernière réponse envoyée')
            ->visible(fn (?Model $record): bool => filled($record?->replied_at))
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('replied_by')
                        ->label('Répondu par')
                        ->disabled(),
                    Forms\Components\DateTimePicker::make('replied_at')
                        ->label('Envoyé le')
                        ->disabled(),
                    Forms\Components\TextInput::make('reply_subject')
                        ->label('Sujet envoyé')
                        ->disabled()
                        ->columnSpanFull(),
                ]),
                Forms\Components\Textarea::make('reply_message')
                    ->label('Message envoyé')
                    ->disabled()
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }

    /**
     * Apply shared modal form and mail-sending logic to either a TableAction or PageAction.
     */
    private static function configure(
        TableAction|PageAction $action,
        string $contextLabel,
        callable $defaultSubject,
        callable $originalBody,
    ): TableAction|PageAction {
        return $action
            ->label(fn (Model $record): string => $record->replied_at ? 'Répondre encore' : 'Répondre')
            ->icon('heroicon-o-paper-airplane')
            ->color(fn (Model $record): string => $record->replied_at ? 'gray' : 'primary')
            ->modalHeading(fn (Model $record): string => "Répondre à {$record->name}")
            ->modalDescription(function (Model $record) use ($defaultSubject): HtmlString {
                $mailto = 'mailto:' . rawurlencode($record->email)
                    . '?subject=' . rawurlencode($defaultSubject($record));

                return new HtmlString(
                    'Destinataire : <strong>' . e($record->email) . '</strong>'
                    . ' &nbsp;•&nbsp; <a href="' . e($mailto) . '" style="color:#800020;text-decoration:underline;">Ouvrir dans votre messagerie</a>'
                );
            })
            ->modalSubmitActionLabel('Envoyer la réponse')
            ->form([
                Forms\Components\Placeholder::make('original_preview')
                    ->label("Rappel ({$contextLabel})")
                    ->content(fn (Model $record): string => $originalBody($record)),
                Forms\Components\TextInput::make('reply_subject')
                    ->label("Sujet de l'email")
                    ->required()
                    ->maxLength(255)
                    ->default(fn (Model $record): string => $record->reply_subject ?: $defaultSubject($record)),
                Forms\Components\Textarea::make('reply_message')
                    ->label('Votre réponse')
                    ->required()
                    ->rows(6)
                    ->placeholder('Rédigez votre réponse ici...')
                    ->default(fn (Model $record): ?string => $record->reply_message),
            ])
            ->action(function (Model $record, array $data) use ($contextLabel, $originalBody): void {
                try {
                    Mail::to($record->email)->send(new AdminReplyMail(
                        recipientName: $record->name,
                        replySubject: $data['reply_subject'],
                        replyMessage: $data['reply_message'],
                        originalContextLabel: $contextLabel,
                        originalMessage: $originalBody($record),
                    ));

                    $record->update([
                        'reply_subject' => $data['reply_subject'],
                        'reply_message' => $data['reply_message'],
                        'replied_at' => now(),
                        'replied_by' => auth()->user()?->name ?? 'Admin',
                    ]);

                    Notification::make()
                        ->title('Réponse envoyée')
                        ->body("Email envoyé avec succès à {$record->email}.")
                        ->success()
                        ->send();
                } catch (\Throwable $e) {
                    report($e);

                    Notification::make()
                        ->title("Échec de l'envoi de l'email")
                        ->body("Impossible d'envoyer à {$record->email} : " . $e->getMessage())
                        ->danger()
                        ->persistent()
                        ->send();
                }
            });
    }
}
