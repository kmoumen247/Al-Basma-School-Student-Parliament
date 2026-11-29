<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EmailVerificationCheckController extends Controller
{
    public function google(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc'],
        ]);

        $email = strtolower(trim($validated['email']));
        $domainPart = strrchr($email, '@');
        if ($domainPart === false) {
            throw ValidationException::withMessages(['email' => 'يرجى إدخال بريد إلكتروني صحيح.']);
        }
        $domain = substr($domainPart, 1);

        $mxRecords = [];
        $hasMx = false;

        if ($domain !== '' && function_exists('getmxrr')) {
            $hasMx = getmxrr($domain, $mxRecords);
        }

        $googleDomains = ['gmail.com', 'googlemail.com'];
        $googleMx = collect($mxRecords)->contains(function ($host) {
            $host = strtolower((string) $host);

            return str_contains($host, 'google.com')
                || str_contains($host, 'googlemail.com')
                || str_contains($host, 'googlemailusercontent.com');
        });

        $gmailDomain = in_array($domain, $googleDomains, true);

        return response()->json([
            'email' => $email,
            'syntax_valid' => true,
            'domain' => $domain,
            'google_managed_domain' => $gmailDomain || $googleMx,
            'mx_records_found' => $hasMx,
            'gmail_or_googlemail_address' => $gmailDomain,
            'mailbox_existence_verified' => false,
            'status' => $gmailDomain
                ? 'gmail_address_confirmed_format_but_mailbox_existence_unverifiable'
                : ($googleMx
                    ? 'google_workspace_domain_confirmed_but_mailbox_existence_unverifiable'
                    : ($hasMx ? 'domain_has_mx_but_not_confirmed_as_google' : 'domain_or_mx_records_not_found')),
            'message' => 'لا يمكن التحقق علناً من وجود صندوق بريد Gmail فردي. تم التحقق من صحة الصيغة والنطاق، وليس ملكية الحساب أو وجود الصندوق.',
        ]);
    }
}
