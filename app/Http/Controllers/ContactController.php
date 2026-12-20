<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'message' => 'required|string|max:3000',
        ]);

        if ($validator->fails()) {
            return redirect('/#contact')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        $recipient = config('mail.contact_notification_email');

        if (!is_string($recipient) || filter_var($recipient, FILTER_VALIDATE_EMAIL) === false) {
            abort(503, 'Contact notifications are not configured.');
        }

        try {
            Mail::to($recipient)->send(new ContactMessageReceived([
                'first_name' => $validated['name'],
                'last_name' => null,
                'email' => null,
                'phone' => $validated['phone'],
                'subject' => null,
                'message' => $validated['message'],
            ]));
        } catch (TransportExceptionInterface $exception) {
            Log::warning('Contact message email could not be sent.', [
                'exception' => $exception,
            ]);

            return redirect('/#contact')->with(
                'warning',
                'Your message could not be sent and was not stored.'
            );
        }

        return redirect('/#contact')->with('success', 'Message sent!');
    }
}
