<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'reason' => ['required', Rule::in(config('hotel.enquiry_reasons'))],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['nullable', 'string'], // honeypot, checked in the controller
        ];
    }

    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl() . '#contactform';
    }
}
