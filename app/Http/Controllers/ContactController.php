<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class ContactController extends Controller
{
    public function send(Request $request): RedirectResponse
    {
        // Spam honeypot
        if ($request->filled('website')) {
            return back()->with('success', 'Thank you for your message.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $key = 'contact:' . Str::lower($request->ip());

        if (RateLimiter::tooManyAttempts($key, 3)) {
            throw ValidationException::withMessages([
                'message' => 'Too many messages. Please try again later.',
            ]);
        }

        RateLimiter::hit($key, 60);

        $recipient = config('services.contact.recipient');

        if (!$recipient || !config('mail.from.address')) {
            return back()
                ->withInput()
                ->with('error', 'Contact service is not configured yet. Please try again later.');
        }

        try {
            Mail::raw(
                "New portfolio contact message\n\n"
                    . "Name: {$validated['name']}\n"
                    . "Email: {$validated['email']}\n"
                    . "Subject: {$validated['subject']}\n\n"
                    . "Message:\n{$validated['message']}",
                function ($mail) use ($validated, $recipient) {
                    $mail->to($recipient)
                        ->replyTo($validated['email'], $validated['name'])
                        ->subject('Portfolio Contact: ' . $validated['subject']);
                }
            );

            return back()->with(
                'success',
                'Your message has been sent successfully. Thank you for reaching out!'
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to send your message right now. Please try again later.');
        }
    }
}
