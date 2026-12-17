@props(['phone' => config('hotel.phone')])
<a href="tel:{{ str_replace(' ', '', $phone) }}">{{ $phone }}</a>
