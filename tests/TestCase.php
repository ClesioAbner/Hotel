<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    // Cada teste começa com os quartos do hotel na base de dados.
    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        // Os testes não precisam do CSS e do JavaScript compilados.
        $this->withoutVite();
    }

    // Escreve um preço com os espaços especiais do site: "4\u{202F}000\u{00A0}MT".
    protected function price(string $text): string
    {
        return str_replace(' MT', "\u{00A0}MT", preg_replace('/(\d) (\d)/', "\$1\u{202F}\$2", $text));
    }
}
