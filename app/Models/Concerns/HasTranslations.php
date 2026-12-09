<?php

namespace App\Models\Concerns;

// Translatable attributes stored as JSON: {"pt": "…", "en": "…", "es": "…", "fr": "…"}.
// Reading $model->name returns the current language, then the fallback language,
// then the first value available. translations('name') returns every language.
// Models list the attributes in: protected array $translatable = ['name', …];
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        $this->mergeCasts(array_fill_keys($this->translatable, 'array'));
    }

    public function getAttribute($key): mixed
    {
        $value = parent::getAttribute($key);

        if (in_array($key, $this->translatable, true) && is_array($value)) {
            return $this->pickTranslation($value);
        }

        return $value;
    }

    /** @return array<string, mixed> */
    public function translations(string $key): array
    {
        return (array) parent::getAttribute($key);
    }

    private function pickTranslation(array $values): mixed
    {
        return $values[app()->getLocale()]
            ?? $values[config('app.fallback_locale')]
            ?? (count($values) ? reset($values) : null);
    }
}
