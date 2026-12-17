<?php

namespace Tests\Feature\Web;

use App\Enums\EnquiryReason;
use App\Models\ContactMessage;
use Tests\TestCase;

class ContactTest extends TestCase
{
    private const array MESSAGE = [
        'first_name' => 'Claire',
        'last_name' => 'Martin',
        'email' => 'claire@example.com',
        'reason' => 'room',
        'message' => 'Deux nuits en mai, s’il vous plaît.',
    ];

    public function test_reason_can_be_preselected(): void
    {
        $this->get('/pt/contact?reason=lagoon')->assertOk()->assertSee('<option value="lagoon" selected>', false);
    }

    public function test_unknown_reason_in_the_url_is_ignored(): void
    {
        foreach (['?reason=spa', '?reason[]=room'] as $query) {
            $this->get("/pt/contact{$query}")
                ->assertOk()
                ->assertSee('<option value="" disabled selected>', false);
        }
    }

    public function test_form_validates_in_the_page_language(): void
    {
        $this->post('/pt/contact', [])->assertSessionHasErrors([
            'first_name' => 'O campo nome é obrigatório.',
            'reason' => 'O campo motivo do contacto é obrigatório.',
        ]);

        $this->post('/en/contact', [])->assertSessionHasErrors([
            'reason' => 'The reason for enquiry field is required.',
        ]);

        $this->post('/pt/contact', ['reason' => 'spa'])->assertSessionHasErrors([
            'reason' => 'O valor selecionado para motivo do contacto não é válido.',
        ]);

        $this->assertDatabaseEmpty('contact_messages');
    }

    public function test_errors_bring_the_visitor_back_to_the_form(): void
    {
        $this->from('/pt/contact')
            ->post('/pt/contact', [])
            ->assertRedirect(url('/pt/contact') . '#contactform');
    }

    public function test_form_stores_the_message_with_its_language(): void
    {
        $this->post('/fr/contact', self::MESSAGE)
            ->assertRedirect(url('/fr/contact') . '#contactform')
            ->assertSessionHas('contact_sent');

        $message = ContactMessage::sole();
        $this->assertSame('claire@example.com', $message->email);
        $this->assertSame(EnquiryReason::Room, $message->reason);
        $this->assertSame('fr', $message->locale);
    }

    public function test_honeypot_discards_bots(): void
    {
        $this->post('/en/contact', [...self::MESSAGE, 'website' => 'http://spam.example'])->assertRedirect();

        $this->assertDatabaseEmpty('contact_messages');
    }

    public function test_each_visitor_can_send_five_forms_per_minute(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post('/pt/contact', self::MESSAGE)->assertRedirect();
        }

        // O limite é partilhado pelos dois formulários.
        $this->post('/pt/contact', self::MESSAGE)->assertTooManyRequests();
        $this->post('/pt/newsletter', ['name' => 'Claire', 'email' => 'claire@example.com'])->assertTooManyRequests();
    }
}
