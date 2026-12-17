{{-- --i é a posição do link. O CSS usa-a para os mostrar um a um quando o menu abre. --}}
<div class="site-menu" id="site-menu">
    <div class="site-menu__inner">
        <nav class="site-menu__nav" aria-label="{{ __('site.menu.label') }}">
            <ul>
                @foreach (config('hotel.navigation') as $route => $key)
                    <li style="--i: {{ $loop->index }}">
                        <a href="{{ route($route) }}"
                            @if (request()->routeIs($route, str_replace('.index', '.*', $route))) aria-current="page" @endif>{{ __("site.nav.$key") }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="site-menu__info">
            <div>
                <h2 class="site-menu__label">{{ __('contact.address') }}</h2>
                <p>{{ config('hotel.short_name') }}<br><x-contact.address /></p>
            </div>
            <div>
                <h2 class="site-menu__label">{{ __('contact.details_title') }}</h2>
                <p>
                    <x-contact.phone /><br>
                    <x-contact.email />
                </p>
            </div>
            <div>
                <h2 class="site-menu__label">{{ __('contact.reception') }}</h2>
                <p>{!! __('contact.reception_hours') !!}</p>
            </div>
        </div>

        <a class="btn btn--outline-dark site-menu__cta"
            href="{{ route('spaces') }}">{{ __('site.actions.see_spaces') }}</a>

        <ul class="site-menu__legal">
            <li><a href="{{ route('privacy') }}">{{ __('site.footer.privacy') }}</a></li>
            <li><a href="{{ route('terms') }}">{{ __('site.footer.terms') }}</a></li>
        </ul>

        <x-layout.language-switcher variant="inline" class="site-menu__lang" />
    </div>
</div>
