<x-layouts.app :title="__('rooms.title')" og-image="images/heroes/rooms.jpg">
    <x-hero image="images/heroes/rooms.jpg" :title="__('rooms.title')" />

    <section class="section">
        <div class="container intro-center">
            <h2 class="title-lg">{{ __('rooms.intro_title') }}</h2>
            <p class="lead">{{ __('rooms.intro_lead') }}</p>
            <p>{{ __('rooms.intro_text') }}</p>
        </div>
    </section>

    {{-- Tabs as in the template (Rooms | Suites). Without JS every panel stays visible. --}}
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
                <div class="tabs__panel" role="tabpanel" id="panel-{{ $category }}" aria-labelledby="tab-{{ $category }}">
                    <div class="grid grid--2">
                        @foreach ($group as $room)
                            <x-room-card :room="$room" />
                        @endforeach
                    </div>
                </div>
            @endforeach

            <p class="small center-x mt-md price-note">{{ __('site.price.note') }}</p>
        </div>
    </section>
</x-layouts.app>
