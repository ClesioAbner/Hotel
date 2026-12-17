<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

// Regras comuns a todas as versões da API.
class ApiTest extends TestCase
{
    public function test_language_comes_from_the_header(): void
    {
        $this->getJson('/api/v1/rooms', ['Accept-Language' => 'es-AR,es;q=0.9'])
            ->assertOk()
            ->assertHeader('Content-Language', 'es')
            ->assertHeader('Vary', 'Accept-Language')
            ->assertJsonPath('data.0.name', 'Habitación Superior');

        // O site não existe em alemão: responde em português.
        $this->getJson('/api/v1/rooms', ['Accept-Language' => 'de'])->assertHeader('Content-Language', 'pt');
    }

    public function test_unknown_addresses_are_json_404(): void
    {
        foreach (['/api/v1/rooms/does-not-exist', '/api/v1/nothing', '/api/v2/rooms', '/api/rooms'] as $url) {
            $this->get($url)
                ->assertNotFound()
                ->assertExactJson(['message' => 'Not found.']);
        }
    }

    public function test_requests_are_limited(): void
    {
        $this->getJson('/api/v1/rooms')->assertHeader('X-RateLimit-Limit', 60);
    }
}
