{{-- Full-screen menu, as in the template: links on the left (blur-in one by one),
     hotel details on the right (wide screens only), legal links at the bottom. --}}
<div class="site-menu" id="site-menu">
    <div class="site-menu__inner">
        <nav class="site-menu__nav" aria-label="{{ __('site.menu.label') }}">
            <ul>
                @foreach (config('hotel.navigation') as $route => $key)
                    <li style="--i: {{ $loop->index }}">
                        <a href="{{ route($route) }}" @if (request()->routeIs($route, str_replace('.index', '.*', $route))) aria-current="page" @endif>{{ __("site.nav.$key") }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="site-menu__info">
            <div>
                <h2 class="site-menu__label">{{ __('contact.address') }}</h2>
                <p>{{ config('hotel.short_name') }}<br>{!! implode('<br>', array_map('e', config('hotel.address'))) !!}</p>
            </div>
            <div>
                <h2 class="site-menu__label">{{ __('contact.details_title') }}</h2>
                <p>
                    <a href="tel:{{ str_replace(' ', '', config('hotel.phone')) }}">{{ config('hotel.phone') }}</a><br>
                    <a href="mailto:{{ config('hotel.email') }}">{{ config('hotel.email') }}</a>
                </p>
            </div>
            <div>
                <h2 class="site-menu__label">{{ __('contact.reception') }}</h2>
                <p>{!! __('contact.reception_hours') !!}</p>
            </div>
        </div>

        <a class="btn btn--outline-dark site-menu__cta" href="{{ route('spaces') }}">{{ __('site.actions.see_spaces') }}</a>

        <ul class="site-menu__legal">
            <li><a href="{{ route('privacy') }}">{{ __('site.footer.privacy') }}</a></li>
            <li><a href="{{ route('terms') }}">{{ __('site.footer.terms') }}</a></li>
        </ul>

        <x-language-switcher variant="inline" class="site-menu__lang" />
    </div>
</div>
