<footer class="site-footer">
    <div class="container">
        <x-layout.logo class="site-footer__logo" size="lg" />

        <div class="site-footer__cols">
            <nav aria-labelledby="footer-nav">
                <h2 id="footer-nav">{{ __('site.footer.navigation') }}</h2>
                <ul class="site-footer__links">
                    @foreach (config('hotel.navigation') as $route => $key)
                        <li><a href="{{ route($route) }}">{{ __("site.nav.$key") }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div>
                <h2>{{ __('site.footer.socials') }}</h2>
                <ul class="site-footer__links">
                    @foreach (config('hotel.socials') as $label => $url)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div id="newsletter">
                <h2>{{ __('site.footer.newsletter') }}</h2>
                <p>{{ __('site.footer.newsletter_text') }}</p>

                @if (session('newsletter_sent'))
                    <p class="notice" role="status">{{ __('site.footer.newsletter_thanks') }}</p>
                @else
                    <form class="form" method="POST" action="{{ route('newsletter.store') }}">
                        @csrf
                        <x-form.field name="name" id="nl-name" bag="newsletter" :label="__('site.footer.name')" :placeholder="__('site.footer.name_placeholder')"
                            autocomplete="name" required />
                        <x-form.field name="email" id="nl-email" bag="newsletter" :label="__('site.footer.email')" type="email"
                            :placeholder="__('site.footer.email_placeholder')" autocomplete="email" required />
                        <x-form.honeypot id="nl-website" />
                        <button class="btn btn--outline-white btn--block"
                            type="submit">{{ __('site.actions.submit') }}</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="site-footer__bottom">
            <div class="site-footer__legal">
                <a href="{{ route('privacy') }}">{{ __('site.footer.privacy') }}</a>
                <a href="{{ route('terms') }}">{{ __('site.footer.terms') }}</a>
            </div>
            <p>&copy; {{ date('Y') }} {{ config('hotel.short_name') }}</p>
        </div>
    </div>
</footer>
