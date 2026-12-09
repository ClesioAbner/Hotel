@props(['email' => config('hotel.email'), 'phone' => config('hotel.phone'), 'city' => null, 'small' => false])
<ul {{ $attributes->class(['contact-list', 'contact-list--sm' => $small]) }}>
    <li><x-icon name="mail" /><a href="mailto:{{ $email }}">{{ $email }}</a></li>
    <li><x-icon name="phone" /><a href="tel:{{ str_replace(' ', '', $phone) }}">{{ $phone }}</a></li>
    @if ($city)
        <li><x-icon name="pin" /><span>{{ $city }}</span></li>
    @endif
</ul>
