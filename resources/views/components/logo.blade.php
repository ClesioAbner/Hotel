@props(['slogan' => true, 'size' => null])
<a href="{{ route('home') }}" {{ $attributes->class(['logo', 'logo--lg' => $size === 'lg']) }}
    aria-label="{{ config('hotel.name') }} — {{ __('site.nav.home') }}">
    <span class="logo__name">{{ config('hotel.name') }}</span>
    @if ($slogan)
        <span class="logo__slogan">{{ __('site.slogan') }}</span>
    @endif
</a>
