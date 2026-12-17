<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ApplicationEmail;
use App\Models\Job\Country;
use App\Services\Mail\CountryMailer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplicationSendController extends Controller
{
    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'to'                        => 'required|string',
            'cc'                        => 'nullable|string',
            'bcc'                       => 'nullable|string',
            'subject'                   => 'required|string|max:255',
            'body'                      => 'required|string',
            'job_title'                 => 'nullable|string|max:255',
            'company_name'              => 'nullable|string|max:255',
            'employer_name'             => 'nullable|string|max:255',
            'country_code'              => 'nullable|string|size:2',
            'files'                     => 'required|array|min:1|max:10',
            'files.*'                   => 'file|max:10240', // 10 MB each
        ]);

        // Parse address lists
        $to  = $this->parseEmails($validated['to'],  $badTo);
        $cc  = $this->parseEmails($validated['cc']  ?? '', $badCc);
        $bcc = $this->parseEmails($validated['bcc'] ?? '', $badBcc);

        $bad = array_merge($badTo, $badCc, $badBcc);
        if ($bad) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email address: ' . implode(', ', $bad),
            ], 422);
        }
        if (!$to) {
            return response()->json([
                'success' => false,
                'message' => 'Add at least one employer email in "To".',
            ], 422);
        }

        // Seeker identity comes from the authenticated user — not from client input
        $user        = $request->user();
        $seekerName  = $user->full_name;
        $seekerEmail = $user->email;

        // Applicant is always copied, never duplicated
        if ($seekerEmail) {
            $cc[] = strtolower($seekerEmail);
        }
        $cc  = array_values(array_diff(array_unique($cc), $to));
        $bcc = array_values(array_diff(array_unique($bcc), $to, $cc));

        // Country
        $countryCode = strtoupper($validated['country_code'] ?? $user->country_code ?? 'UG');
        $countryName = Country::where('code', $countryCode)->value('name') ?? '';

        // Total size guard (20 MB)
        $files = [];
        $total = 0;
        foreach ($request->file('files', []) as $file) {
            $total += $file->getSize();
            if ($total > 20 * 1024 * 1024) {
                return response()->json([
                    'success' => false,
                    'message' => 'Attachments exceed 20 MB in total. Remove or compress some files.',
                ], 422);
            }
            $files[] = $file;
        }

        // Persist to a temp path (deleted in finally below)
        $tempPaths = [];
        $storedFiles = [];
        try {
            foreach ($files as $i => $file) {
                $path = $file->store('application-tmp/' . date('Y/m'), 'public');
                $tempPaths[] = $path;
                $storedFiles[] = [
                    'path'          => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'size'          => $file->getSize(),
                ];
            }

            $bodyHtml = $this->cleanHtml($validated['body']);

            app(CountryMailer::class)
                ->country($countryCode)
                ->to($to)
                ->cc($cc)
                ->bcc($bcc)
                ->replyTo($seekerEmail)
                ->send(new ApplicationEmail(
                    emailSubject: $validated['subject'],
                    bodyHtml:     $bodyHtml,
                    files:        $storedFiles,
                    seekerName:   $seekerName,
                    seekerEmail:  $seekerEmail,
                    jobTitle:     $validated['job_title'] ?? null,
                    companyName:  $validated['company_name'] ?? null,
                    countryName:  $countryName,
                ));

            Log::info('[application-send] sent', [
                'user_id' => $user->id,
                'to'      => $to,
                'country' => $countryCode,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Application sent to ' . implode(', ', $to) . '.',
            ]);
        } catch (\Throwable $e) {
            Log::error('[application-send] failed', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Send failed: ' . $e->getMessage(),
            ], 500);
        } finally {
            // Clean up temp files — never leave them on the server
            foreach ($tempPaths as $path) {
                try {
                    Storage::disk('public')->delete($path);
                } catch (\Throwable $e) {
                    Log::warning('[application-send] temp cleanup failed', ['path' => $path, 'error' => $e->getMessage()]);
                }
            }
        }
    }

    private function parseEmails(string $raw, &$invalid = []): array
    {
        $invalid = [];
        $out = [];
        foreach (preg_split('/[\s,;]+/', $raw, -1, PREG_SPLIT_NO_EMPTY) as $e) {
            $e = strtolower(trim($e, "<>\"'"));
            if (filter_var($e, FILTER_VALIDATE_EMAIL)) $out[] = $e; else $invalid[] = $e;
        }
        return array_values(array_unique($out));
    }

    private function cleanHtml(string $html): string
    {
        $html = strip_tags($html, '<p><br><strong><b><em><i><u><ul><ol><li><a><h3><h4><blockquote><span>');
        $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/href\s*=\s*(["\'])\s*javascript:[^"\']*\1/i', 'href="#"', $html);
        $html = preg_replace('/<p(\s[^>]*)?>/i', '<p style="margin:0 0 14px;">', $html);
        return trim($html);
    }
}