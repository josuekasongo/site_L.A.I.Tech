<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactResource\Pages\EditContact;
use App\Filament\Resources\ContactResource\Pages\ListContacts;
use App\Filament\Resources\IdeaResource\Pages\EditIdea;
use App\Filament\Resources\IdeaResource\Pages\ListIdeas;
use App\Mail\AdminReplyMail;
use App\Models\Contact;
use App\Models\Idea;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class AdminReplyTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_reply_mail_renders_and_sets_reply_to(): void
    {
        Mail::fake();

        $mailable = new AdminReplyMail(
            recipientName: 'Test Visiteur',
            replySubject: 'Re: Maintenance - L.A.I. TECH',
            replyMessage: "Bonjour,\nNous avons bien reçu votre demande.",
            originalContextLabel: 'message de contact',
            originalMessage: 'Bonjour, pouvez-vous intervenir ?',
        );

        $html = $mailable->render();
        $this->assertStringContainsString('Test Visiteur', $html);
        $this->assertStringContainsString('Nous avons bien reçu votre demande.', $html);
        $this->assertStringContainsString('Bonjour, pouvez-vous intervenir ?', $html);

        Mail::to('visitor@example.com')->send($mailable);

        Mail::assertSent(AdminReplyMail::class, function (AdminReplyMail $mail) {
            return $mail->hasTo('visitor@example.com')
                && $mail->hasReplyTo('laitech64@gmail.com');
        });
    }

    public function test_admin_can_reply_to_contact_from_table_and_edit_page(): void
    {
        Mail::fake();

        $admin = User::first() ?? User::factory()->create();
        $contact = Contact::create([
            'name' => 'Jean Test',
            'email' => 'jean.test@example.com',
            'subject' => 'Demande de devis',
            'message' => 'Je souhaite un devis domotique.',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListContacts::class)
            ->assertSuccessful()
            ->callTableAction('reply', $contact, data: [
                'reply_subject' => 'Re: Demande de devis - L.A.I. TECH',
                'reply_message' => 'Voici notre réponse pour votre devis.',
            ])
            ->assertHasNoTableActionErrors();

        $contact->refresh();
        $this->assertNotNull($contact->replied_at);
        $this->assertSame('Re: Demande de devis - L.A.I. TECH', $contact->reply_subject);
        $this->assertSame('Voici notre réponse pour votre devis.', $contact->reply_message);
        $this->assertSame($admin->name, $contact->replied_by);

        Mail::assertSent(AdminReplyMail::class, fn (AdminReplyMail $mail) => $mail->hasTo('jean.test@example.com'));

        Livewire::test(EditContact::class, ['record' => $contact->getRouteKey()])
            ->assertSuccessful()
            ->assertActionExists('reply');
    }

    public function test_admin_can_reply_to_idea_from_table_and_edit_page(): void
    {
        Mail::fake();

        $admin = User::first() ?? User::factory()->create();
        $idea = Idea::create([
            'name' => 'Marie Labo',
            'email' => 'marie.labo@example.com',
            'sector' => 'energie',
            'description' => '<p>Micro-centrale solaire autonome.</p>',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListIdeas::class)
            ->assertSuccessful()
            ->callTableAction('reply', $idea, data: [
                'reply_subject' => 'Re: Votre idée (energie) - L.A.I. TECH',
                'reply_message' => 'Excellente proposition, discutons-en !',
            ])
            ->assertHasNoTableActionErrors();

        $idea->refresh();
        $this->assertNotNull($idea->replied_at);
        $this->assertSame('Excellente proposition, discutons-en !', $idea->reply_message);

        Mail::assertSent(AdminReplyMail::class, fn (AdminReplyMail $mail) => $mail->hasTo('marie.labo@example.com'));

        Livewire::test(EditIdea::class, ['record' => $idea->getRouteKey()])
            ->assertSuccessful()
            ->assertActionExists('reply');
    }
}
