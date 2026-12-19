<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CvProfilePdfController extends Controller
{
    public function download(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $user->load(['seekerProfile']);
        $profile = $user->seekerProfile;

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'No seeker profile found. Please complete Personal Info first.',
            ], 404);
        }

        // Build the view-model from the profile — same data the form shows
        $data = [
            'user'    => $user,
            'profile' => $profile,
            'fullName'       => trim(($profile->first_name ?? $user->first_name ?? '') . ' ' . ($profile->last_name ?? $user->last_name ?? '')) ?: 'Your Name',
            'title'          => $profile->professional_title ?: null,
            'email'          => $profile->email ?: $user->email,
            'phone'          => $profile->phone ?: $user->phone,
            'location'       => $this->formatLocation($profile),
            'summary'        => trim((string) $profile->professional_summary) ?: null,
            'skills'         => $this->asArray($profile->skills),
            'languages'      => $this->asArray($profile->languages),
            'experience'     => $this->asArray($profile->work_experience),
            'education'      => $this->asArray($profile->education),
            'certifications' => $this->asArray($profile->certifications),
            'projects'       => $this->asArray($profile->projects),
            'links'          => array_values(array_filter([
                $profile->linkedin_url  ? ['label' => 'LinkedIn',  'url' => $profile->linkedin_url]  : null,
                $profile->github_url    ? ['label' => 'GitHub',    'url' => $profile->github_url]    : null,
                $profile->portfolio_url ? ['label' => 'Portfolio', 'url' => $profile->portfolio_url] : null,
            ])),
        ];

        $filename = Str::slug($data['fullName'] ?: 'candidate') . '-cv.pdf';

        $pdf = Pdf::loadView('pdf.profile-cv', $data)
            ->setPaper('a4')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true);

        return $pdf->stream($filename);   // stream to browser; no disk write
    }

    /**
     * Convert array/JSON/string storage shapes into a clean PHP array.
     * Skills can be array | comma-string | JSON string. Same for the rest.
     */
    protected function asArray($value): array
    {
        if ($value === null || $value === '') return [];

        if (is_array($value)) return $value;

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) return $decoded;

            return array_values(array_filter(array_map('trim', explode(',', $value))));
        }

        return [];
    }

    protected function formatLocation($profile): ?string
    {
        $parts = array_filter([
            $profile->city ?: null,
            $profile->country ?: null,
        ]);

        return $parts ? implode(', ', $parts) : null;
    }
}