<?php

namespace App\Http\Requests;

use App\Enums\EnquiryReason;
use Illuminate\Validation\Rule;

class ContactRequest extends PublicFormRequest
{
    protected string $fragment = 'contactform';

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'reason' => ['required', Rule::enum(EnquiryReason::class)],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }
}
