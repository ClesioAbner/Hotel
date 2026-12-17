<?php

namespace Tests\Feature\Api\V1;

use Tests\TestCase;

class SpacesTest extends TestCase
{
    public function test_lists_the_spaces_in_order(): void
    {
        $this->getJson('/api/v1/spaces', ['Accept-Language' => 'pt'])
            ->assertOk()
            ->assertJsonPath('data.*.key', ['lagoon', 'garden', 'halls', 'pool'])
            ->assertJsonPath('data.0.title', 'Momentos Únicos na Lagoa')
            ->assertJsonPath('data.0.links.page', url('/pt/spaces-events') . '#lagoon')
            ->assertJsonStructure([
                'data' => ['*' => ['key', 'title', 'subtitle', 'text', 'uses', 'image', 'links' => ['page']]],
            ]);
    }
}
