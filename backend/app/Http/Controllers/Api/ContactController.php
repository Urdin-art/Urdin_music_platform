<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ContactMail;
use App\Services\ConfigurationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    protected $configurationService;

    public function __construct(ConfigurationService $configurationService)
    {
        $this->configurationService = $configurationService;
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'message' => 'required',
        ]);

        $recipient = $this->configurationService->getByName('contact_email');

        if ($recipient) {
            Mail::to($recipient->value)->send(new ContactMail($validatedData));
            return response()->json(['message' => 'Email sent successfully']);
        }

        return response()->json(['message' => 'Contact email not configured'], 500);
    }
}
