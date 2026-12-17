<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function store(NewsletterRequest $request): RedirectResponse
    {
        if (!$request->isSpam()) {
            NewsletterSubscriber::subscribe($request->validatedWithLocale());
        }

        return back()->withFragment('newsletter')->with('newsletter_sent', true);
    }
}
