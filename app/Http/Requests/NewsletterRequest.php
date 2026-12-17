<?php

namespace App\Http\Requests;

class NewsletterRequest extends PublicFormRequest
{
    protected string $fragment = 'newsletter';

    // Separa estes erros dos do formulário de contacto, que pode estar na mesma página.
    protected $errorBag = 'newsletter';

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
        ];
    }
}
