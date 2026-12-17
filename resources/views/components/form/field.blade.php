@props(['name', 'label', 'id' => $name, 'bag' => 'default'])
{{-- Campo com etiqueta e mensagem de erro. Por omissão é um <input>; para outro elemento, usa-se o conteúdo. --}}
{{-- bag: conjunto de erros do formulário (ver $errorBag em NewsletterRequest). --}}
<div class="field @error($name, $bag) field--error @enderror">
    <label for="{{ $id }}">{{ $label }}</label>
    @if ($slot->isEmpty())
        <input {{ $attributes->merge(['class' => 'input', 'type' => 'text']) }} id="{{ $id }}"
            name="{{ $name }}" value="{{ old($name) }}">
    @else
        {{ $slot }}
    @endif
    @error($name, $bag)
        <span class="field__error">{{ $message }}</span>
    @enderror
</div>
