@props(['image', 'title', 'full' => false])
<section {{ $attributes->class(['hero', 'hero--full' => $full]) }}>
    <img class="hero__image" src="{{ asset($image) }}" alt="" fetchpriority="high">
    <div class="hero__content">
        <h1 class="display hero__title" data-split>{{ $title }}</h1>
        {{ $slot }}
    </div>
</section>
