@props(['page'])
{{-- Apresentação centrada no topo da página. Os textos são as chaves intro_* de lang/*/<page>.php. --}}
<section class="section">
    <div class="container intro-center">
        <h2 class="title-lg">{{ __("$page.intro_title") }}</h2>
        <p class="lead">{{ __("$page.intro_lead") }}</p>
        <p>{{ __("$page.intro_text") }}</p>
    </div>
</section>
