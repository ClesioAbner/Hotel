@use('App\Enums\EnquiryReason')
<header class="site-header" data-header>
    <div class="site-header__inner">
        <a class="btn btn--outline-light site-header__book"
            href="{{ EnquiryReason::Room->contactUrl() }}">{{ __('site.actions.book_room') }}</a>
        <x-layout.logo class="site-header__logo" />
        <div class="site-header__actions">
            <x-layout.language-switcher />
            <button class="menu-toggle" type="button" data-menu-toggle aria-controls="site-menu" aria-expanded="false"
                aria-label="{{ __('site.menu.open') }}" data-label-open="{{ __('site.menu.open') }}"
                data-label-close="{{ __('site.menu.close') }}">
                <span></span><span></span>
            </button>
        </div>
    </div>
</header>
