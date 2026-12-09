<x-layouts.app :title="__('about.title')" og-image="images/heroes/about.jpg">
    <x-hero image="images/heroes/about.jpg" :title="config('hotel.short_name')" />

    <section class="section">
        <div class="container split split--top">
            <div class="stack">
                <h2 class="title-lg">{{ __('about.intro_title') }}</h2>
                <div class="small">
                    <p>{{ __('about.intro_1') }}</p>
                    <p>{{ __('about.intro_2') }}</p>
                    <p>{{ __('about.intro_3') }}</p>
                </div>
            </div>
            <figure class="portrait">
                <img src="{{ asset('images/about/lobby-staff.jpg') }}" alt="" loading="lazy">
                <figcaption>
                    <b>{{ str_repeat('★', config('hotel.stars')) }} {{ config('hotel.short_name') }}</b>
                    {{ config('hotel.stars') }} {{ __('about.stats.stars') }} · {{ config('hotel.experience_years') }} {{ __('about.stats.years') }}
                </figcaption>
            </figure>
        </div>
    </section>

    <section class="banner banner--plain" aria-hidden="true">
        <img class="banner__image" src="{{ asset('images/heroes/contact.jpg') }}" alt="" loading="lazy">
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head section-head--center">
                <h2 class="title-xl">{{ __('about.values_title') }}</h2>
                <p class="lead">{{ __('site.slogan') }}</p>
            </div>

            <ol class="timeline" data-timeline>
                @foreach (['location', 'atmosphere', 'care', 'service'] as $i => $value)
                    <li class="timeline__item">
                        <span class="timeline__dot" aria-hidden="true"></span>
                        <div class="timeline__card">
                            <span class="timeline__year">{{ sprintf('%02d', $i + 1) }}</span>
                            <h3 class="title-md">{{ __("about.values.$value.title") }}</h3>
                            <p class="small">{{ __("about.values.$value.text") }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <div class="container" style="padding-bottom: var(--section)">
        <x-slideshow :images="['images/about/lobby-staff.jpg', 'images/contact/concierge.jpg', 'images/spaces/halls.jpg']" :label="__('about.gallery')" />
    </div>
</x-layouts.app>
