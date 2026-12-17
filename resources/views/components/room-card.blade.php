@props(['room'])
<article {{ $attributes->class('card') }}>
    <a class="card__media" href="{{ route('rooms.show', $room) }}" tabindex="-1" aria-hidden="true">
        <img src="{{ asset($room->image) }}" alt="" loading="lazy">
    </a>
    <div class="card__body">
        <h3 class="room-card__title"><a href="{{ route('rooms.show', $room) }}">{{ $room->name }}</a></h3>
        <p class="room-card__price">{{ $room->priceLabel() }}</p>
        <p>{{ $room->tagline }}</p>
        @if ($room->facts())
            <ul class="facts">
                @foreach ($room->facts() as $icon => $value)
                    <li><x-icon :name="$icon" /> {{ $value }}</li>
                @endforeach
            </ul>
        @endif
        <div class="card__actions">
            <a class="btn" href="{{ route('rooms.show', $room) }}">{{ __('site.actions.view_details') }}<span
                    class="visually-hidden">: {{ $room->name }}</span></a>
        </div>
    </div>
</article>
