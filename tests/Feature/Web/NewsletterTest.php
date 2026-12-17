<?php

namespace Tests\Feature\Web;

use App\Models\NewsletterSubscriber;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    public function test_subscription_is_unique_per_email(): void
    {
        $this->from('/es')
            ->post('/es/newsletter', ['name' => 'Jane', 'email' => 'Jane@Example.com'])
            ->assertRedirect(url('/es') . '#newsletter');

        $this->from('/en')
            ->post('/en/newsletter', ['name' => 'Jane S.', 'email' => 'jane@example.com'])
            ->assertRedirect(url('/en') . '#newsletter');

        $subscriber = NewsletterSubscriber::sole();
        $this->assertSame('jane@example.com', $subscriber->email);
        $this->assertSame('Jane S.', $subscriber->name);
        $this->assertSame('en', $subscriber->locale);
    }

    public function test_errors_bring_the_visitor_back_to_the_form(): void
    {
        $this->from('/pt/rooms')
            ->post('/pt/newsletter', ['name' => 'Jane', 'email' => 'jane'])
            ->assertRedirect(url('/pt/rooms') . '#newsletter')
            ->assertSessionHasErrorsIn('newsletter', ['email']);

        $this->assertDatabaseEmpty('newsletter_subscribers');
    }

    public function test_honeypot_discards_bots(): void
    {
        $this->post('/pt/newsletter', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'website' => 'http://spam.example',
        ])->assertRedirect();

        $this->assertDatabaseEmpty('newsletter_subscribers');
    }
}
