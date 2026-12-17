<x-layouts.app :title="__('contact.title')" og-image="images/heroes/contact.jpg">
    <x-hero image="images/heroes/contact.jpg" :title="__('contact.title')" />

    <section class="section">
        <div class="container intro-center">
            <h2 class="title-lg">{{ __('contact.intro_title') }}</h2>
            <p class="lead">{{ __('contact.intro_lead') }}</p>
            <p>{{ __('contact.intro_text') }}</p>
        </div>
    </section>

    <section class="section section--tight-top" id="contactform">
        <div class="container split split--top">
            <div class="stack stack--stretch">
                <h2 class="title-md">{{ __('contact.form_title') }}</h2>

                @if (session('contact_sent'))
                    <p class="notice" role="status">{{ __('contact.sent') }}</p>
                @endif

                <form class="form" method="POST" action="{{ route('contact.store') }}" novalidate>
                    @csrf
                    <div class="form__row">
                        <div class="field @error('first_name') field--error @enderror">
                            <label for="first_name">{{ __('contact.fields.first_name') }}</label>
                            <input class="input" id="first_name" name="first_name" type="text"
                                placeholder="{{ __('contact.placeholders.first_name') }}"
                                value="{{ old('first_name') }}" autocomplete="given-name" required>
                            @error('first_name')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="field @error('last_name') field--error @enderror">
                            <label for="last_name">{{ __('contact.fields.last_name') }}</label>
                            <input class="input" id="last_name" name="last_name" type="text"
                                placeholder="{{ __('contact.placeholders.last_name') }}"
                                value="{{ old('last_name') }}" autocomplete="family-name" required>
                            @error('last_name')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="field @error('email') field--error @enderror">
                        <label for="email">{{ __('contact.fields.email') }}</label>
                        <input class="input" id="email" name="email" type="email"
                            placeholder="{{ __('site.footer.email_placeholder') }}" value="{{ old('email') }}"
                            autocomplete="email" required>
                        @error('email')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="field @error('phone') field--error @enderror">
                        <label for="phone">{{ __('contact.fields.phone') }}</label>
                        <input class="input" id="phone" name="phone" type="tel" placeholder="+258"
                            value="{{ old('phone') }}" autocomplete="tel">
                        @error('phone')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="field @error('reason') field--error @enderror">
                        <label for="reason">{{ __('contact.fields.reason') }}</label>
                        <select class="input" id="reason" name="reason" required>
                            <option value="" disabled @selected(!old('reason', $selectedReason))>
                                {{ __('contact.placeholders.select') }}</option>
                            @foreach ($reasons as $reason)
                                <option value="{{ $reason->value }}" @selected(old('reason', $selectedReason) === $reason->value)>
                                    {{ $reason->label() }}</option>
                            @endforeach
                        </select>
                        @error('reason')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="field @error('message') field--error @enderror">
                        <label for="message">{{ __('contact.fields.message') }}</label>
                        <textarea class="input" id="message" name="message" placeholder="{{ __('contact.placeholders.message') }}" required>{{ old('message') }}</textarea>
                        @error('message')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>
                    <x-honeypot />
                    <button class="btn btn--block" type="submit">{{ __('contact.send') }}</button>
                </form>
            </div>
            <div class="split__media split__media--square">
                <img src="{{ asset('images/contact/concierge.jpg') }}" alt="" loading="lazy">
            </div>
        </div>
    </section>

    <section class="section section--tight-top">
        <div class="container">
            <h2 class="title-md">{{ __('contact.details_title') }}</h2>
            <dl class="kv mt-sm">
                <div class="kv__row">
                    <dt>{{ __('contact.address') }}</dt>
                    <dd><x-address /><br><a href="{{ config('hotel.map_url') }}" target="_blank"
                            rel="noopener">{{ __('site.actions.map') }}</a></dd>
                </div>
                {{-- Texto nosso, em lang/. Só contém um <br>. --}}
                <div class="kv__row">
                    <dt>{{ __('contact.reception') }}</dt>
                    <dd>{!! __('contact.reception_hours') !!}</dd>
                </div>
                <div class="kv__row">
                    <dt>{{ __('contact.phone') }}</dt>
                    <dd><x-phone-link /></dd>
                </div>
                <div class="kv__row">
                    <dt>{{ __('contact.whatsapp') }}</dt>
                    <dd><a href="{{ config('hotel.socials.WhatsApp') }}" target="_blank"
                            rel="noopener">{{ __('site.actions.whatsapp') }}</a></dd>
                </div>
                <div class="kv__row">
                    <dt>{{ __('contact.mail') }}</dt>
                    <dd><x-email-link /></dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="banner banner--plain" aria-hidden="true">
        <img class="banner__image" src="{{ asset('images/about/lobby-staff.jpg') }}" alt="" loading="lazy">
    </section>

    <section class="section">
        <div class="container departments">
            <h2 class="title-md">{{ __('contact.departments_title') }}</h2>
            <dl class="kv mt-sm">
                @foreach (config('hotel.departments') as $department)
                    <div class="kv__row">
                        <dt>{{ __("contact.departments.{$department['key']}") }}</dt>
                        <dd><x-email-link :email="$department['email']" /></dd>
                        <dd><x-phone-link :phone="$department['phone']" /></dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>
</x-layouts.app>
