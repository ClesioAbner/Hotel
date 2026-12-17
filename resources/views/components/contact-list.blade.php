@props(['email' => config('hotel.email'), 'phone' => config('hotel.phone'), 'city' => null, 'small' => false])
<ul {{ $attributes->class(['contact-list', 'contact-list--sm' => $small]) }}>
    <li><x-icon name="mail" /><x-email-link :email="$email" /></li>
    <li><x-icon name="phone" /><x-phone-link :phone="$phone" /></li>
    @if ($city)
        <li><x-icon name="pin" /><span>{{ $city }}</span></li>
    @endif
</ul>
