@use('App\Support\Price')
@php
    // Facts and amenities appear only once the hotel has confirmed them (database/data/rooms.php).
    $facts = array_filter([
        'user' => $room->guests,
        'area' => $room->size,
        'view' => $room->view,
        'bed' => $room->bed,
    ]);
    $amenityIcons = [
        'air_conditioning' => 'wind',
        'tv' => 'sparkle',
        'wifi' => 'wifi',
        'kettle' => 'coffee',
        'minibar' => 'bottle',
        'safe' => 'shield',
        'private_bathroom' => 'bath',
    ];
@endphp
<x-layouts.app :title="$room->name" :description="$room->tagline" :og-image="$room->image">
    <x-hero :image="$room->image" :title="$room->name">
        <a class="btn"
            href="{{ route('contact', ['reason' => 'room']) }}#contactform">{{ __('site.actions.book_now') }}</a>
        <p class="hero__price">{{ Price::from($room->price_from) }}</p>
    </x-hero>

    <section class="section">
        <div class="container intro-split">
            <h2 class="title-lg">{{ $room->tagline }}</h2>
            <div>
                <p>{{ $room->description }}</p>
                <p class="small price-note">{{ __('site.price.note') }}</p>
            </div>
        </div>
    </section>

    @if ($facts)
        <section class="facts-band" aria-label="{{ __('rooms.facts') }}">
            <ul class="container facts-band__list">
                @foreach ($facts as $icon => $value)
                    <li><x-icon :name="$icon" /> {{ $value }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($room->amenities)
        <section class="section">
            <div class="container">
                <h2 class="title-xl">{{ __('site.amenities.title') }}</h2>
                <p class="small mt-sm">{{ __('site.amenities.intro', ['room' => $room->name]) }}</p>
                <ul class="list-rows mt-md">
                    @foreach ($room->amenities as $amenity)
                        <li><x-icon :name="$amenityIcons[$amenity] ?? 'sparkle'" /> {{ __("site.amenities.items.$amenity") }}</li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <div class="container">
        <x-slideshow :images="$room->gallery ?? []" :label="__('site.carousel.gallery_of', ['name' => $room->name])" />
    </div>

    @if ($others->isNotEmpty())
        <section class="section">
            <div class="container">
                <h2 class="title-xl section-head">{{ __('rooms.others') }}</h2>
                <div class="grid grid--2">
                    @foreach ($others as $other)
                        <x-room-card :room="$other" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-back-link :href="route('rooms.index')" :label="__('rooms.title')" />
</x-layouts.app>
