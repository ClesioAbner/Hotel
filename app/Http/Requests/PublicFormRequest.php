<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Base dos formulários públicos do site (contacto e newsletter).
abstract class PublicFormRequest extends FormRequest
{
    // Zona da página onde está o formulário, para o visitante ver logo os erros.
    protected string $fragment;

    // O campo "website" está escondido: as pessoas não o veem, só os robôs o preenchem.
    public function isSpam(): bool
    {
        return $this->filled('website');
    }

    // Junta o idioma da página, para a equipa responder na língua do visitante.
    /** @return array<string, mixed> */
    public function validatedWithLocale(): array
    {
        return [...$this->validated(), 'locale' => app()->getLocale()];
    }

    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl() . '#' . $this->fragment;
    }
}
