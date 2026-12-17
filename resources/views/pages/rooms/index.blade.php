<x-layout.app :title="__('rooms.title')" og-image="images/heroes/rooms.jpg">
    <x-hero image="images/heroes/rooms.jpg" :title="__('rooms.title')" />

    <x-intro page="rooms" />

    <section class="section section--tight-top">
        <div class="container" data-tabs>
            @php($groups = $rooms->groupBy('category'))
            <div class="tabs" role="tablist" aria-label="{{ __('rooms.tabs_label') }}">
                @foreach ($groups->keys() as $category)
                    <button type="button" class="tabs__tab" role="tab" id="tab-{{ $category }}"
                        aria-controls="panel-{{ $category }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        @unless ($loop->first) tabindex="-1" @endunless>{{ __("rooms.tabs.$category") }}</button>
                @endforeach
            </div>

            @foreach ($groups as $category => $group)
                <div class="tabs__panel" role="tabpanel" id="panel-{{ $category }}"
                    aria-labelledby="tab-{{ $category }}">
                    <div class="grid grid--2">
                        @foreach ($group as $room)
                            <x-room.card :room="$room" />
                        @endforeach
                    </div>
                </div>
            @endforeach

            <p class="small center-x mt-md price-note">{{ __('site.price.note') }}</p>
        </div>
    </section>
</x-layout.app>
