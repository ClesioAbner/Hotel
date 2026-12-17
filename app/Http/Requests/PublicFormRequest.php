<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

// Base dos formulários públicos do site (contacto e newsletter), usada pelo site e pela API.
abstract class PublicFormRequest extends FormRequest
{
    // Zona da página onde está o formulário, para o visitante ver logo os erros.
    protected string $fragment;

    // Guarda os dados validados com a função recebida, mas ignora em silêncio os robôs.
    // Junta o idioma do visitante, para a equipa responder na mesma língua.
    public function saveUnlessSpam(Closure $save): void
    {
        if (!$this->isSpam()) {
            $save([...$this->validated(), 'locale' => app()->getLocale()]);
        }
    }

    // O campo "website" está escondido: as pessoas não o veem, só os robôs o preenchem.
    private function isSpam(): bool
    {
        return $this->filled('website');
    }

    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl() . '#' . $this->fragment;
    }
}
