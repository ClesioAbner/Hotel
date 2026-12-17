<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ContactMessageController extends Controller
{
    public function store(ContactRequest $request): JsonResponse
    {
        $request->saveUnlessSpam(ContactMessage::create(...));

        return response()->json(['message' => __('contact.sent')], Response::HTTP_CREATED);
    }
}
