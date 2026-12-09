<x-layouts.app :title="__('home.title')">
    <x-hero image="images/heroes/home.jpg" :title="__('home.hero')" full />

    {{-- Welcome: about Hotel Reina | contacts + logo (template layout) --}}
    <section class="section">
        <div class="container welcome">
            <div class="welcome__text">
                <h2 class="title-lg">{{ __('home.intro_title') }}</h2>
                <div>
                    <p>{{ __('home.intro_1') }}</p>
                    <p>{{ __('home.intro_2') }}</p>
                </div>
            </div>
            <div class="welcome__side">
                <x-logo class="welcome__logo" size="lg" />
                <x-contact-list class="welcome__contacts" :city="config('hotel.city')" />
            </div>
        </div>
    </section>

    {{-- Rooms banner --}}
    <section class="banner">
        <img class="banner__image" src="{{ asset('images/heroes/rooms.jpg') }}" alt="" loading="lazy">
        <div class="banner__content">
            <h2 class="title-xl">{{ __('home.rooms_title') }}</h2>
            <p>{{ __('home.rooms_text') }}</p>
            <a class="btn" href="{{ route('rooms.index') }}">{{ __('site.actions.see_all_rooms') }}</a>
        </div>
    </section>

    {{-- Carousel: the hotel's spaces --}}
    <section class="section">
        <div class="container">
            <h2 class="title-xl section-head">{{ __('home.spaces_heading') }}</h2>

            <div class="carousel" data-carousel>
                <div class="carousel__track" data-carousel-track>
                    @foreach ($spaces as $key => $space)
                        <div class="carousel__slide">
                            <a class="venue-tile" href="{{ route('spaces') }}#{{ $key }}">
                                <img src="{{ asset($space['image']) }}" alt="" loading="lazy">
                                <div class="venue-tile__body">
                                    <h3 class="venue-tile__name">{{ __("spaces.items.$key.title") }}</h3>
                                    <p class="venue-tile__text">{{ __("spaces.items.$key.text") }}</p>
                                    <span class="btn btn--outline-light">{{ __('site.actions.discover') }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="carousel__controls">
                    <button class="square-btn" type="button" data-carousel-prev aria-label="{{ __('site.carousel.previous') }}"><x-icon name="chevron-left" /></button>
                    <button class="square-btn" type="button" data-carousel-next aria-label="{{ __('site.carousel.next') }}"><x-icon name="chevron-right" /></button>
                </div>
            </div>
        </div>
    </section>

    {{-- Three centred cards with price (template layout): the hotel's rooms --}}
    <section class="section section--tight-top">
        <div class="container">
            <h2 class="title-xl section-head">{{ __('home.rooms_heading') }}</h2>
            <div class="grid grid--3">
                @foreach ($rooms as $room)
                    <article class="card offer-card">
                        <a class="card__media" href="{{ route('rooms.show', $room) }}" tabindex="-1" aria-hidden="true">
                            <img src="{{ asset($room->image) }}" alt="" loading="lazy">
                        </a>
                        <div class="card__body">
                            <h3 class="offer-card__title">{{ $room->name }}</h3>
                            <p class="offer-card__subtitle">{{ $room->tagline }}</p>
                            <p class="offer-card__price">{{ \App\Support\Price::from($room->price_from) }}</p>
                            <div class="card__actions">
                                <a class="btn" href="{{ route('rooms.show', $room) }}">{{ __('site.actions.view_details') }}<span class="visually-hidden">: {{ $room->name }}</span></a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
