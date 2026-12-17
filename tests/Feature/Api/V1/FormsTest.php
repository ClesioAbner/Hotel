<?php

namespace Tests\Feature\Api\V1;

use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Tests\TestCase;

class FormsTest extends TestCase
{
    private const array MESSAGE = [
        'first_name' => 'Claire',
        'last_name' => 'Martin',
        'email' => 'claire@example.com',
        'reason' => 'room',
        'message' => 'Deux nuits en mai, s’il vous plaît.',
    ];

    public function test_contact_message_is_stored_with_its_language(): void
    {
        $this->postJson('/api/v1/contact-messages', self::MESSAGE, ['Accept-Language' => 'fr'])
            ->assertCreated()
            ->assertExactJson(['message' => __('contact.sent', locale: 'fr')]);

        $this->assertSame('fr', ContactMessage::sole()->locale);
    }

    public function test_newsletter_subscriber_is_stored(): void
    {
        $this->postJson('/api/v1/newsletter-subscribers', ['name' => 'Jane', 'email' => 'Jane@Example.com'])
            ->assertCreated()
            ->assertJsonStructure(['message']);

        $this->assertSame('jane@example.com', NewsletterSubscriber::sole()->email);
    }

    // post() em vez de postJson(): sem o cabeçalho Accept, a resposta tem de ser JSON na mesma.
    public function test_errors_are_json_in_the_requested_language(): void
    {
        $this->post('/api/v1/contact-messages', [], ['Accept-Language' => 'pt'])
            ->assertUnprocessable()
            ->assertJsonPath('errors.first_name.0', 'O campo nome é obrigatório.');
    }

    public function test_honeypot_discards_bots(): void
    {
        $this->postJson('/api/v1/contact-messages', [
            ...self::MESSAGE,
            'website' => 'http://spam.example',
        ])->assertCreated();

        $this->assertDatabaseEmpty('contact_messages');
    }

    public function test_the_form_limit_is_shared_with_the_site(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post('/pt/contact', self::MESSAGE)->assertRedirect();
        }

        $this->postJson('/api/v1/contact-messages', self::MESSAGE)->assertTooManyRequests();
    }
}
