{{--
    Language switcher with flags (config/localization.php).
    variant="dropdown" — compact flag + code that opens a list (header).
    variant="inline"   — every language side by side (mobile menu).
    Each link opens the same page in the other language.
--}}
@props(['variant' => 'dropdown'])
@php
    $locales = \App\Support\Locales::all();
    $current = app()->getLocale();
    $flag = fn (array $locale) => asset('images/flags/'.$locale['flag'].'.svg');
@endphp

@if ($variant === 'inline')
    <nav {{ $attributes->class('lang-inline') }} aria-label="{{ __('site.language.choose') }}">
        <ul>
            @foreach ($locales as $code => $locale)
                <li>
                    <a href="{{ \App\Support\Locales::switchUrl($code) }}" hreflang="{{ $locale['hreflang'] }}" lang="{{ $code }}" @if ($code === $current) aria-current="true" @endif>
                        <img src="{{ $flag($locale) }}" alt="" width="22" height="16">
                        <span>{{ strtoupper($code) }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
@else
    <details {{ $attributes->class('lang') }} data-lang>
        <summary class="lang__toggle" aria-label="{{ __('site.language.choose') }} — {{ $locales[$current]['name'] }}">
            <img class="lang__flag" src="{{ $flag($locales[$current]) }}" alt="" width="22" height="16">
            <span class="lang__code" aria-hidden="true">{{ strtoupper($current) }}</span>
            <span class="lang__chevron" aria-hidden="true"></span>
        </summary>
        <ul class="lang__list">
            @foreach ($locales as $code => $locale)
                <li>
                    <a class="lang__option" href="{{ \App\Support\Locales::switchUrl($code) }}" hreflang="{{ $locale['hreflang'] }}" lang="{{ $code }}" @if ($code === $current) aria-current="true" @endif>
                        <img class="lang__flag" src="{{ $flag($locale) }}" alt="" width="22" height="16">
                        <span class="lang__name">{{ $locale['name'] }}</span>
                        <span class="lang__short" aria-hidden="true">{{ strtoupper($code) }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </details>
@endif
