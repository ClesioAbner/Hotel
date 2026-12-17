<x-layouts.app :title="__('spaces.title')" og-image="images/heroes/spaces.jpg">
    <x-hero image="images/heroes/spaces.jpg" :title="__('spaces.title')" />

    <section class="section">
        <div class="container intro-center">
            <h2 class="title-lg">{{ __('spaces.intro_title') }}</h2>
            <p class="lead">{{ __('spaces.intro_lead') }}</p>
            <p>{{ __('spaces.intro_text') }}</p>
        </div>
    </section>

    <section class="section section--tight-top">
        <div class="container">
            @foreach ($spaces as $key => $space)
                <article class="facility" id="{{ $key }}">
                    <div class="facility__text">
                        <h3 class="title-lg">{{ __("spaces.items.$key.title") }}</h3>
                        <p class="lead">{{ __("spaces.items.$key.subtitle") }}</p>
                        <p class="small">{{ __("spaces.items.$key.text") }}</p>
                        <div>
                            <p class="small strong">{{ __('spaces.ideal_for') }}</p>
                            <ul class="includes small">
                                @foreach (__("spaces.items.$key.uses") as $use)
                                    <li>{{ $use }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @if ($space['reason'])
                            <div>
                                <a class="btn"
                                    href="{{ route('contact', ['reason' => $space['reason']]) }}#contactform">{{ __('spaces.enquire') }}</a>
                            </div>
                        @endif
                    </div>
                    <div class="facility__media">
                        <img src="{{ asset($space['image']) }}" alt="" loading="lazy">
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="banner">
        <img class="banner__image" src="{{ asset('images/spaces/lagoon-2.jpg') }}" alt="" loading="lazy">
        <div class="banner__content">
            <h2 class="title-xl">{{ __('spaces.cta_title') }}</h2>
            <p>{{ __('spaces.cta_text') }}</p>
            <a class="btn"
                href="{{ route('contact', ['reason' => 'lagoon']) }}#contactform">{{ __('site.actions.plan_event') }}</a>
        </div>
    </section>
</x-layouts.app>
