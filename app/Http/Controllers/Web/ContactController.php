<?php

namespace App\Http\Controllers\Web;

use App\Enums\EnquiryReason;
use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(Request $request): View
    {
        $reasons = collect(EnquiryReason::cases());

        return view('pages.contact', [
            'reasons' => $reasons,
            // Um link como /contact?reason=room abre o formulário com esse motivo escolhido.
            'selectedReason' => $reasons->firstWhere('value', $request->query('reason'))?->value,
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $request->saveUnlessSpam(ContactMessage::create(...));

        return to_route('contact')->withFragment('contactform')->with('contact_sent', true);
    }
}
