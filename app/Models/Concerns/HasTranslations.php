<?php

namespace App\Models\Concerns;

use Illuminate\Support\Arr;

// Campos traduzidos, guardados em JSON: {"pt": "…", "en": "…", "es": "…", "fr": "…"}.
// $room->name devolve o texto no idioma da página.
// O modelo indica quais são em: protected array $translatable = ['name', …];
trait HasTranslations
{
    // O Laravel chama este método sozinho ao criar o modelo.
    public function initializeHasTranslations(): void
    {
        $this->mergeCasts(array_fill_keys($this->translatable, 'array'));
    }

    public function getAttribute($key): mixed
    {
        $value = parent::getAttribute($key);

        return is_array($value) && in_array($key, $this->translatable, true) ? $this->pickTranslation($value) : $value;
    }

    // O campo em todos os idiomas.
    /** @return array<string, string> */
    public function translations(string $key): array
    {
        return (array) parent::getAttribute($key);
    }

    // Idioma da página, depois o de reserva e, por fim, o primeiro que existir.
    /** @param array<string, string> $values */
    private function pickTranslation(array $values): ?string
    {
        return $values[app()->getLocale()] ?? ($values[config('app.fallback_locale')] ?? Arr::first($values));
    }
}
