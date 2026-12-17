<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class NewsletterSubscriberController extends Controller
{
    public function store(NewsletterRequest $request): JsonResponse
    {
        $request->saveUnlessSpam(NewsletterSubscriber::subscribe(...));

        return response()->json(['message' => __('site.footer.newsletter_thanks')], Response::HTTP_CREATED);
    }
}
