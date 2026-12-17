@props(['title' => null, 'description' => null, 'ogImage' => null])
@use('App\Support\Locales')
@php
    $pageTitle = ($title ? $title . ' | ' : '') . config('hotel.short_name');
    $locale = Locales::current();
    // x-default: the same page without a language prefix; it redirects to the visitor's language.
    $unprefixed = preg_replace('#^' . preg_quote(app()->getLocale(), '#') . '(/|$)#', '', request()->path());
@endphp
<!DOCTYPE html>
<html lang="{{ $locale['hreflang'] }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description ?? __('site.description') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @foreach (Locales::all() as $code => $alt)
        <link rel="alternate" hreflang="{{ $alt['hreflang'] }}" href="{{ Locales::switchUrl($code, withQuery: false) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ url($unprefixed) }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:site_name" content="{{ config('hotel.short_name') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($ogImage ?? 'images/heroes/home.jpg') }}">
    <meta property="og:locale" content="{{ $locale['og'] }}">
    @foreach (Locales::all() as $code => $alt)
        @continue($code === app()->getLocale())
        <meta property="og:locale:alternate" content="{{ $alt['og'] }}">
    @endforeach
    <meta name="theme-color" content="#8a7055">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <a class="visually-hidden" href="#main">{{ __('site.skip') }}</a>

    @include('partials.header')
    @include('partials.menu')

    <main id="main">
        {{ $slot }}
    </main>

    @include('partials.footer')
</body>

</html>
