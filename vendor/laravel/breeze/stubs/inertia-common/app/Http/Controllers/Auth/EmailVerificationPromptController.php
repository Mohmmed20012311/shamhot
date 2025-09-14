<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|\Illuminate\View\View
    {
        // If user already verified, redirect to intended page or dashboard
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('index', absolute: false));
        }

        // Check if verification link was recently sent to prevent spam
        $lastVerificationSent = $request->session()->get('verification_email_sent_at');
        $canResend = true;

        if ($lastVerificationSent) {
            $lastSentTime = Carbon::parse($lastVerificationSent);
            $canResend = $lastSentTime->diffInMinutes(now()) >= 1; // Allow resend after 1 minute
        }

        // Get the user's email for display (partially masked for privacy)
        $userEmail = $request->user()->email;
        $maskedEmail = $this->maskEmail($userEmail);

        return view('auth.verify-email', [
            'status' => session('status'),
            'email' => $maskedEmail,
            'canResend' => $canResend,
            'lastSent' => $lastVerificationSent ? Carbon::parse($lastVerificationSent)->diffForHumans() : null,
        ]);
    }

    /**
     * Mask email address for privacy protection.
     * Example: example@domain.com → ex***le@domain.com
     */
    protected function maskEmail(string $email): string
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $email;
        }

        list($localPart, $domain) = explode('@', $email);

        // Mask the local part of the email
        if (strlen($localPart) <= 2) {
            $maskedLocalPart = substr($localPart, 0, 1) . '***';
        } else {
            $firstChar = substr($localPart, 0, 1);
            $lastChar = substr($localPart, -1);
            $maskedLocalPart = $firstChar . '***' . $lastChar;
        }

        return $maskedLocalPart . '@' . $domain;
    }

    /**
     * Resend verification email with rate limiting.
     */
    public function resend(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('index', absolute: false));
        }

        // Check if user recently requested a verification email
        $lastVerificationSent = $request->session()->get('verification_email_sent_at');

        if ($lastVerificationSent) {
            $lastSentTime = Carbon::parse($lastVerificationSent);
            if ($lastSentTime->diffInSeconds(now()) < 60) {
                return back()->withErrors([
                    'email' => 'Please wait before requesting another verification email.'
                ]);
            }
        }

        // Send verification notification
        $request->user()->sendEmailVerificationNotification();

        // Store the time when verification email was sent
        $request->session()->put('verification_email_sent_at', now()->toDateTimeString());

        return back()->with('status', 'verification-link-sent');
    }
}