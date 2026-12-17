@props(['code'])
@use('App\Support\Locales')
@php
    // Página simples, sem menu nem rodapé: tem de abrir mesmo quando o resto do site falha.
    Locales::apply(Locales::forErrorPage(request()));
    $title = __("errors.$code.title");
@endphp
<!DOCTYPE html>
<html lang="{{ Locales::current()['hreflang'] }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} | {{ config('hotel.short_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    @fonts
    @vite('resources/css/app.css')
</head>

<body>
    <main>
        <x-hero image="images/heroes/home.jpg" :title="$title" full>
            <p>{{ __("errors.$code.text") }}</p>
            <p><x-contact.phone /></p>
            <a class="btn" href="{{ route('home') }}">{{ __('errors.home') }}</a>
        </x-hero>
    </main>
</body>

</html>
