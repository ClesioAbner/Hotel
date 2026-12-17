@props(['image'])
{{-- Fotografia a toda a largura, com ou sem texto por cima. --}}
@if ($slot->isEmpty())
    <section class="banner banner--plain" aria-hidden="true">
        <img class="banner__image" src="{{ asset($image) }}" alt="" loading="lazy">
    </section>
@else
    <section class="banner">
        <img class="banner__image" src="{{ asset($image) }}" alt="" loading="lazy">
        <div class="banner__content">{{ $slot }}</div>
    </section>
@endif
