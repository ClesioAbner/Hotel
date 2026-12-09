<?php

namespace App\Models\Concerns;

/**
 * Translatable attributes stored as JSON: {"pt": "…", "en": "…", "es": "…", "fr": "…"}.
 *
 * Reading $model->name returns the value for the current app locale, falling
 * back to config('app.fallback_locale') and then to the first available value.
 * Use translations('name') to get every language.
 *
 * Declare the attributes on the model:  protected array $translatable = ['name', …];
 */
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

    /** @return array<string, mixed> every language of one attribute */
    public function translations(string $key): array
    {
        return (array) parent::getAttribute($key);
    }

    public function translate(string $key, string $locale): mixed
    {
        return $this->pickTranslation($this->translations($key), $locale);
    }

    private function pickTranslation(array $values, ?string $locale = null): mixed
    {
        $locale ??= app()->getLocale();

        return $values[$locale]
            ?? $values[config('app.fallback_locale')]
            ?? (count($values) ? reset($values) : null);
    }
}
