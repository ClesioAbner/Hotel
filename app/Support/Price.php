<?php

namespace App\Support;

// Prices in meticais, written the way each language writes numbers:
// pt "desde 4 000 MT", en "from 4,000 MT", es "desde 4.000 MT", fr "à partir de 4 000 MT".
class Price
{
    private static function format(int $amount): string
    {
        $separator = __('site.price.thousands');
        if ($separator === ' ') {
            // A narrow no-break space keeps "4 000" on one line.
            $separator = "\u{202F}";
        }

        return number_format($amount, 0, '', $separator) . "\u{00A0}" . config('hotel.currency');
    }

    public static function from(?int $amount): string
    {
        return $amount === null
            ? __('site.price.on_request')
            : __('site.price.from', ['price' => self::format($amount)]);
    }
}
