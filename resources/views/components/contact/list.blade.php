@props(['email' => config('hotel.email'), 'phone' => config('hotel.phone'), 'city' => null, 'small' => false])
<ul {{ $attributes->class(['contact-list', 'contact-list--sm' => $small]) }}>
    <li><x-icon name="mail" /><x-contact.email :email="$email" /></li>
    <li><x-icon name="phone" /><x-contact.phone :phone="$phone" /></li>
    @if ($city)
        <li><x-icon name="pin" /><span>{{ $city }}</span></li>
    @endif
</ul>
