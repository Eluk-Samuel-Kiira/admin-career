<?php

namespace App\Http\Controllers\Api\Contact;

use App\Http\Controllers\Controller;
use App\Mail\ManualEmail;
use App\Models\Job\Country;
use App\Services\Mail\CountryMailer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomPlanController extends Controller
{
    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:120',
            'email'        => 'required|email|max:255',
            'phone'        => 'nullable|string|max:30',
            'company'      => 'nullable|string|max:200',
            'message'      => 'required|string|min:10|max:3000',
            'country_code' => 'nullable|string|size:2',
            'source'       => 'nullable|string|max:60',   // e.g. 'pricing_custom_plan', 'pricing_whatsapp'
        ]);

        $countryCode = strtoupper($validated['country_code'] ?? $request->header('X-Country-Code') ?? 'UG');
        $countryName = Country::where('code', $countryCode)->value('name') ?? $countryCode;

        // Recipient = the support/admin email from config
        $recipient = config('app.country_support_email')
            ?? config('mail.from.address')
            ?? 'admin@stardenacareersug.com';

        $source     = $validated['source'] ?? 'pricing_custom_plan';
        $sourceLbl  = match ($source) {
            'pricing_whatsapp'    => 'WhatsApp Support (pricing page)',
            'pricing_custom_plan' => 'Custom Plan request (pricing page)',
            default               => 'Website contact form',
        };

        // ── Compose the plain-text body that lands in the admin inbox ──
        $body = $this->buildAdminEmailBody($validated, $sourceLbl, $countryName);

        try {
            $mailer = app(CountryMailer::class)
                ->country($countryCode)
                ->to($recipient)
                ->replyTo($validated['email']);   // admin hits Reply → goes straight to the visitor

            $mailer->send(new ManualEmail(
                emailSubject:      "[{$sourceLbl}] {$validated['name']} — {$countryName}",
                emailBody:         $body,
                attachmentPaths:   [],
                ccList:            null,
                bccList:           null,
                recipientName:     'Support Team',
                template:          'default',
                applicationContext: [],
            ));

            Log::info('[contact/custom-plan] sent', [
                'from'    => $validated['email'],
                'to'      => $recipient,
                'country' => $countryCode,
                'source'  => $source,
            ]);

            return response()->json([
                'success' => true,
                'message' => "Thanks — we've received your message and will reply shortly.",
            ]);
        } catch (\Throwable $e) {
            Log::error('[contact/custom-plan] failed', [
                'from'  => $validated['email'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'We could not send your message right now. Please try again in a few minutes, or email us directly.',
            ], 500);
        }
    }

    protected function buildAdminEmailBody(array $v, string $sourceLabel, string $country): string
    {
        $lines = [];
        $lines[] = "You received a new message from the pricing page.";
        $lines[] = '';
        $lines[] = "Source: {$sourceLabel}";
        $lines[] = '';
        $lines[] = "Name: {$v['name']}";
        $lines[] = "Email: {$v['email']}";
        if (!empty($v['phone']))   $lines[] = "Phone: {$v['phone']}";
        if (!empty($v['company'])) $lines[] = "Company: {$v['company']}";
        $lines[] = "Country: {$country}";
        $lines[] = '';
        $lines[] = '── Message ──';
        $lines[] = trim($v['message']);
        $lines[] = '';
        $lines[] = '── End ──';
        $lines[] = '';
        $lines[] = 'Reply directly to this email to answer ' . $v['name'] . '.';

        return implode("\n", $lines);
    }
}