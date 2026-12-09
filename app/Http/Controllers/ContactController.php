<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(Request $request): View
    {
        $reasons = config('hotel.enquiry_reasons');

        return view('pages.contact', [
            'reasons' => $reasons,
            // ?reason=room preselects the dropdown (used by "Book a room", "Book a table", …)
            'selectedReason' => in_array($request->query('reason'), $reasons, true) ? $request->query('reason') : null,
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        // Honeypot: real visitors never fill the hidden "website" field.
        if ($request->filled('website')) {
            return to_route('contact')->with('contact_sent', true);
        }

        ContactMessage::create([
            ...$request->safe()->except('website'),
            'locale' => app()->getLocale(), // so the team can reply in the guest's language
        ]);

        return to_route('contact')->withFragment('contactform')->with('contact_sent', true);
    }
}
