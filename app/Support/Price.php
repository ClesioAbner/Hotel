<?php

namespace App\Support;

// Preços em meticais, escritos à maneira de cada idioma:
// pt "desde 4 000 MT", en "from 4,000 MT", es "desde 4.000 MT", fr "à partir de 4 000 MT".
class Price
{
    // Espaços que não deixam o preço partir-se em duas linhas.
    private const string NARROW_SPACE = "\u{202F}";
    private const string SPACE = "\u{00A0}";

    public static function from(?int $amount): string
    {
        return $amount === null
            ? __('site.price.on_request')
            : __('site.price.from', ['price' => self::format($amount)]);
    }

    private static function format(int $amount): string
    {
        $separator = str_replace(' ', self::NARROW_SPACE, __('site.price.thousands'));

        return number_format($amount, 0, '', $separator) . self::SPACE . config('hotel.currency');
    }
}
