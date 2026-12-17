<x-layout.app :title="__('contact.title')" og-image="images/heroes/contact.jpg">
    <x-hero image="images/heroes/contact.jpg" :title="__('contact.title')" />

    <x-intro page="contact" />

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
                        <x-form.field name="first_name" :label="__('contact.fields.first_name')" :placeholder="__('contact.placeholders.first_name')" autocomplete="given-name"
                            required />
                        <x-form.field name="last_name" :label="__('contact.fields.last_name')" :placeholder="__('contact.placeholders.last_name')" autocomplete="family-name"
                            required />
                    </div>
                    <x-form.field name="email" :label="__('contact.fields.email')" type="email" :placeholder="__('site.footer.email_placeholder')" autocomplete="email"
                        required />
                    <x-form.field name="phone" :label="__('contact.fields.phone')" type="tel" placeholder="+258"
                        autocomplete="tel" />
                    <x-form.field name="reason" :label="__('contact.fields.reason')">
                        <select class="input" id="reason" name="reason" required>
                            <option value="" disabled @selected(!old('reason', $selectedReason))>
                                {{ __('contact.placeholders.select') }}</option>
                            @foreach ($reasons as $reason)
                                <option value="{{ $reason->value }}" @selected(old('reason', $selectedReason) === $reason->value)>
                                    {{ $reason->label() }}</option>
                            @endforeach
                        </select>
                    </x-form.field>
                    <x-form.field name="message" :label="__('contact.fields.message')">
                        <textarea class="input" id="message" name="message" placeholder="{{ __('contact.placeholders.message') }}" required>{{ old('message') }}</textarea>
                    </x-form.field>
                    <x-form.honeypot />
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
                    <dd><x-contact.address /><br><a href="{{ config('hotel.map_url') }}" target="_blank"
                            rel="noopener">{{ __('site.actions.map') }}</a></dd>
                </div>
                {{-- Texto nosso, em lang/. Só contém um <br>. --}}
                <div class="kv__row">
                    <dt>{{ __('contact.reception') }}</dt>
                    <dd>{!! __('contact.reception_hours') !!}</dd>
                </div>
                <div class="kv__row">
                    <dt>{{ __('contact.phone') }}</dt>
                    <dd><x-contact.phone /></dd>
                </div>
                <div class="kv__row">
                    <dt>{{ __('contact.whatsapp') }}</dt>
                    <dd><a href="{{ config('hotel.socials.WhatsApp') }}" target="_blank"
                            rel="noopener">{{ __('site.actions.whatsapp') }}</a></dd>
                </div>
                <div class="kv__row">
                    <dt>{{ __('contact.mail') }}</dt>
                    <dd><x-contact.email /></dd>
                </div>
            </dl>
        </div>
    </section>

    <x-banner image="images/about/lobby-staff.jpg" />

    <section class="section">
        <div class="container departments">
            <h2 class="title-md">{{ __('contact.departments_title') }}</h2>
            <dl class="kv mt-sm">
                @foreach (config('hotel.departments') as $department)
                    <div class="kv__row">
                        <dt>{{ __("contact.departments.{$department['key']}") }}</dt>
                        <dd><x-contact.email :email="$department['email']" /></dd>
                        <dd><x-contact.phone :phone="$department['phone']" /></dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>
</x-layout.app>
