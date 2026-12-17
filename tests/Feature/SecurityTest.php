<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

// Proteções comuns ao site e à API.
class SecurityTest extends TestCase
{
    /** @return array<string, array{string}> */
    public static function addresses(): array
    {
        return [
            'site' => ['/pt'],
            'api' => ['/api/v1/rooms'],
            'error page' => ['/pt/does-not-exist'],
        ];
    }

    #[DataProvider('addresses')]
    public function test_every_response_has_the_security_headers(string $url): void
    {
        $this->get($url)
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy')
            ->assertHeader('Permissions-Policy')
            ->assertHeader('Content-Security-Policy');
    }

    // Um script injetado só correria se a política aceitasse código escrito na própria página.
    public function test_policy_only_runs_our_own_scripts(): void
    {
        $policy = $this->get('/pt')->headers->get('Content-Security-Policy');

        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-\w{40}';/", $policy);
        $this->assertStringNotContainsString('unsafe', $policy);
        $this->assertStringNotContainsString('*', $policy);
    }

    public function test_the_script_code_changes_on_every_request(): void
    {
        $this->assertNotSame(
            $this->get('/pt')->headers->get('Content-Security-Policy'),
            $this->get('/pt')->headers->get('Content-Security-Policy'),
        );
    }

    // XSS: o texto do visitante volta a aparecer no formulário, mas nunca como código.
    public function test_visitor_text_is_never_printed_as_html(): void
    {
        $this->from('/pt/contact')
            ->followingRedirects()
            ->post('/pt/contact', ['first_name' => '"><script>alert(1)</script>', 'message' => '</textarea><script>'])
            ->assertOk()
            ->assertSee('&quot;&gt;&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)', false)
            ->assertDontSee('</textarea><script>', false);
    }

    public function test_address_text_is_never_printed_as_html(): void
    {
        $this->get('/pt/rooms?x="><script>alert(1)</script>')->assertOk()->assertDontSee('<script>alert(1)', false);
    }

    // Uma mensagem só aceita os campos do formulário.
    public function test_extra_fields_are_ignored(): void
    {
        $this->post('/pt/contact', [
            'first_name' => 'Ana',
            'last_name' => 'Machava',
            'email' => 'ana@example.com',
            'reason' => 'general',
            'message' => 'Olá',
            'id' => 999,
            'read_at' => '2020-01-01',
        ])->assertRedirect();

        $message = ContactMessage::sole();
        $this->assertNotSame(999, $message->id);
        $this->assertNull($message->read_at);
    }

    // CSRF: o Laravel só desliga esta verificação nos testes, por isso confirma-se que está nas rotas.
    public function test_site_forms_are_protected_against_csrf(): void
    {
        foreach (['contact.store', 'newsletter.store'] as $route) {
            $this->assertContains('web', Route::getRoutes()->getByName($route)->gatherMiddleware());
        }

        // Os dois formulários da página levam o código secreto.
        $this->assertSame(2, substr_count($this->get('/pt/contact')->getContent(), 'name="_token"'));
    }

    public function test_pages_are_limited_per_visitor(): void
    {
        $this->get('/pt')->assertHeader('X-RateLimit-Limit', 120);

        foreach (range(2, 120) as $attempt) {
            $this->get('/pt/about-us');
        }

        $this->get('/pt')->assertTooManyRequests()->assertSee('Demasiados pedidos');

        // Outro visitante não é afetado.
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.2'])
            ->get('/pt')
            ->assertOk();
    }

    public function test_forms_are_also_limited_per_hour(): void
    {
        foreach (range(1, 30) as $attempt) {
            $this->post('/pt/contact')->assertRedirect();
            $this->travel(1)->minutes();
        }

        $this->post('/pt/contact')->assertTooManyRequests();
    }

    public function test_error_pages_use_the_language_of_the_address(): void
    {
        $this->get('/pt/rooms/nada')->assertNotFound()->assertSee('Página não encontrada');
        $this->get('/fr/rooms/rien')->assertNotFound()->assertSee('Page introuvable');
        $this->get('/nothing', ['Accept-Language' => 'en'])
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('href="' . url('/en') . '"', false);
    }

    public function test_session_cookie_is_protected(): void
    {
        $cookie = $this->get('/pt')->getCookie(config('session.cookie'), false);

        $this->assertTrue($cookie->isHttpOnly());
        $this->assertSame('lax', $cookie->getSameSite());
        $this->assertTrue(config('session.encrypt'));
    }
}
