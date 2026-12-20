<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $contactId = DB::table('contacts')->insertGetId([
            'first_name' => $validated['name'],
            'last_name' => null,
            'email' => null,
            'phone' => $validated['phone'],
            'subject' => null,
            'message'    => $validated['message'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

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
            Log::warning('Contact message was saved, but its email notification could not be sent.', [
                'contact_id' => $contactId,
                'exception' => $exception,
            ]);

            return redirect('/#contact')->with(
                'warning',
                'Your message was saved, but the email notification could not be sent right now. Please contact me by phone if it is urgent.'
            );
        }

        return redirect('/#contact')->with('success', 'Message sent!');
    }
}
