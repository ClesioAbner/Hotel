@props(['images' => [], 'label' => null])
@if (count($images))
    <section {{ $attributes->class(['slideshow']) }} data-slideshow aria-roledescription="carousel"
        aria-label="{{ $label ?? __('site.carousel.gallery') }}">
        @foreach ($images as $i => $image)
            <div class="slideshow__slide {{ $i === 0 ? 'is-active' : '' }}" aria-roledescription="slide"
                aria-label="{{ __('site.carousel.slide', ['n' => $i + 1, 'total' => count($images)]) }}">
                <img src="{{ asset($image) }}" alt="" loading="lazy">
            </div>
        @endforeach
        @if (count($images) > 1)
            <button class="square-btn slideshow__arrow slideshow__arrow--prev" type="button" data-slide-prev
                aria-label="{{ __('site.carousel.previous_image') }}"><x-icon name="chevron-left" /></button>
            <button class="square-btn slideshow__arrow slideshow__arrow--next" type="button" data-slide-next
                aria-label="{{ __('site.carousel.next_image') }}"><x-icon name="chevron-right" /></button>
            <div class="slideshow__dots">
                @foreach ($images as $i => $image)
                    <button class="slideshow__dot {{ $i === 0 ? 'is-active' : '' }}" type="button"
                        aria-label="{{ __('site.carousel.show', ['n' => $i + 1]) }}"
                        aria-current="{{ $i === 0 ? 'true' : 'false' }}"></button>
                @endforeach
            </div>
        @endif
    </section>
@endif
