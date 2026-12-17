<footer class="site-footer">
    <div class="container">
        <x-logo class="site-footer__logo" size="lg" />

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
                        <div class="field @error('name', 'newsletter') field--error @enderror">
                            <label for="nl-name">{{ __('site.footer.name') }}</label>
                            <input class="input" id="nl-name" name="name" type="text"
                                placeholder="{{ __('site.footer.name_placeholder') }}" value="{{ old('name') }}"
                                autocomplete="name" required>
                            @error('name', 'newsletter')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="field @error('email', 'newsletter') field--error @enderror">
                            <label for="nl-email">{{ __('site.footer.email') }}</label>
                            <input class="input" id="nl-email" name="email" type="email"
                                placeholder="{{ __('site.footer.email_placeholder') }}" value="{{ old('email') }}"
                                autocomplete="email" required>
                            @error('email', 'newsletter')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="hp" aria-hidden="true">
                            <label for="nl-website">Website</label>
                            <input id="nl-website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>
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
