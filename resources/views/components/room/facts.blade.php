@props(['room'])
{{-- Características do quarto. Se o hotel ainda não confirmou nenhuma, não aparece nada. --}}
@if ($room->facts())
    <ul {{ $attributes }}>
        @foreach ($room->facts() as $icon => $value)
            <li><x-icon :name="$icon" /> {{ $value }}</li>
        @endforeach
    </ul>
@endif
