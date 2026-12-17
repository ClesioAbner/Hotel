<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function store(NewsletterRequest $request): RedirectResponse
    {
        $request->saveUnlessSpam(NewsletterSubscriber::subscribe(...));

        return back()->withFragment('newsletter')->with('newsletter_sent', true);
    }
}
