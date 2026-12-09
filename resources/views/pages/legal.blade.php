{{-- Privacy policy and terms: $page is "privacy" or "terms" (lang/*/legal.php). --}}
@php
    $email = config('hotel.email');
    $mailLink = '<a href="mailto:'.e($email).'">'.e($email).'</a>';
    $title = __("legal.$page.title");
@endphp
<x-layouts.app :title="$title">
    <x-hero image="images/heroes/contact.jpg" :title="$title" />

    <section class="section">
        <div class="container prose">
            @foreach (__("legal.$page.sections") as [$heading, $body])
                <h2>{{ $heading }}</h2>
                <p>{!! str_replace(':email', $mailLink, e($body)) !!}</p>
            @endforeach
        </div>
    </section>
</x-layouts.app>
