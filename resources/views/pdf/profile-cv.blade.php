{{-- resources/views/pdf/profile-cv.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $fullName }} — Curriculum Vitae</title>
    <style>
        @page {
            margin: 18mm 16mm;
        }
        body {
            font-family: Georgia, "Times New Roman", serif;
            font-size: 11pt;
            line-height: 1.55;
            color: #1a1a1a;
        }
        .cv-header { text-align: center; margin-bottom: 18pt; }
        .cv-header h1 {
            font-size: 22pt;
            font-weight: 700;
            margin: 0 0 4pt;
            letter-spacing: 0.5pt;
            text-transform: uppercase;
        }
        .cv-titles {
            text-align: center;
            font-size: 11pt;
            margin: 0 0 4pt;
            color: #333;
        }
        .cv-contact {
            text-align: center;
            font-size: 10.5pt;
            margin: 0 0 2pt;
            color: #444;
        }
        .cv-links {
            text-align: center;
            font-size: 10pt;
            margin: 2pt 0 0;
            color: #0a6b52;
        }
        h2 {
            font-size: 13pt;
            font-weight: 700;
            margin: 18pt 0 8pt;
            padding-bottom: 3pt;
            border-bottom: 2pt solid #1a1a1a;
            text-transform: uppercase;
            letter-spacing: 0.5pt;
        }
        h3 {
            font-size: 11pt;
            font-weight: 700;
            margin: 0;
        }
        p {
            margin: 0 0 6pt;
        }
        ul {
            margin: 4pt 0 6pt 18pt;
            padding: 0;
        }
        li {
            margin: 2pt 0;
        }
        .entry {
            margin: 0 0 10pt;
            page-break-inside: avoid;
        }
        .employer {
            margin: 2pt 0 4pt;
            font-style: italic;
            color: #333;
        }
        .dates {
            text-align: right;
            font-size: 10pt;
            color: #555;
        }
        table.entry-line {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin: 6pt 0 2pt;
        }
        table.entry-line td {
            padding: 0;
            vertical-align: baseline;
            border: 0;
        }
        table.entry-line td.dates {
            width: 1%;
            white-space: nowrap;
        }
        .referee {
            margin: 0 0 5pt;
            font-size: 10.5pt;
        }
        .muted {
            color: #777;
            font-size: 10pt;
        }
    </style>
</head>
<body>

    {{-- ══════════════ HEADER ══════════════ --}}
    <div class="cv-header">
        <h1>{{ $fullName }}</h1>
        @if($title)
            <p class="cv-titles">{{ $title }}</p>
        @endif
        @php
            $contactBits = array_filter([
                $location ?: null,
                $phone    ?: null,
                $email    ?: null,
            ]);
        @endphp
        @if($contactBits)
            <p class="cv-contact">{{ implode(' | ', $contactBits) }}</p>
        @endif
        @if(!empty($links))
            <p class="cv-links">
                @foreach($links as $i => $link)
                    {{ $i > 0 ? ' | ' : '' }}{{ $link['label'] }}: {{ $link['url'] }}
                @endforeach
            </p>
        @endif
    </div>

    {{-- ══════════════ PROFESSIONAL SUMMARY ══════════════ --}}
    @if($summary)
        <h2>Professional Summary</h2>
        <p>{{ $summary }}</p>
    @endif

    {{-- ══════════════ CORE SKILLS ══════════════ --}}
    @if(count($skills))
        <h2>Core Skills</h2>
        <p>{{ implode(', ', array_map(fn($s) => is_array($s) ? ($s['name'] ?? '') : $s, $skills)) }}</p>
    @endif

    {{-- ══════════════ PROFESSIONAL EXPERIENCE ══════════════ --}}
    @if(count($experience))
        <h2>Professional Experience</h2>
        @foreach($experience as $job)
            @if(!is_array($job)) @continue @endif
            @php
                $jobTitle = $job['title']       ?? $job['job_title'] ?? '';
                $company  = $job['company']     ?? $job['employer']  ?? '';
                $start    = $job['start_date']  ?? $job['start']     ?? '';
                $end      = $job['end_date']    ?? $job['end']       ?? 'Present';
                $desc     = $job['description'] ?? $job['summary']   ?? '';
                $place    = $job['location']    ?? null;
                $employerLine = implode(', ', array_filter([$company, $place]));
                $dates = trim(implode(' – ', array_filter([$start, $end])) ?: '');
            @endphp
            <div class="entry">
                <table class="entry-line">
                    <tr>
                        <td><h3>{{ $jobTitle }}</h3></td>
                        @if($dates)
                            <td class="dates">{{ $dates }}</td>
                        @endif
                    </tr>
                </table>
                @if($employerLine)
                    <p class="employer">{{ $employerLine }}</p>
                @endif
                @if($desc)
                    <p>{{ $desc }}</p>
                @endif
            </div>
        @endforeach
    @endif

    {{-- ══════════════ EDUCATION ══════════════ --}}
    @if(count($education))
        <h2>Education</h2>
        @foreach($education as $edu)
            @if(!is_array($edu)) @continue @endif
            @php
                $degree      = $edu['degree']      ?? $edu['qualification'] ?? '';
                $institution = $edu['institution'] ?? $edu['school']        ?? '';
                $field       = $edu['field']       ?? null;
                $grade       = $edu['grade']       ?? null;
                $start       = $edu['start_year']  ?? null;
                $end         = $edu['end_year']    ?? ($edu['year'] ?? null);
                $qualLine    = trim(implode(' — ', array_filter([$degree, $field])) . ($grade ? " ({$grade})" : ''));
                $dates       = trim(implode(' – ', array_filter([$start, $end])) ?: '');
            @endphp
            <div class="entry">
                <table class="entry-line">
                    <tr>
                        <td><h3>{{ $qualLine }}</h3></td>
                        @if($dates)
                            <td class="dates">{{ $dates }}</td>
                        @endif
                    </tr>
                </table>
                @if($institution)
                    <p class="employer">{{ $institution }}</p>
                @endif
            </div>
        @endforeach
    @endif

    {{-- ══════════════ CERTIFICATIONS ══════════════ --}}
    @if(count($certifications))
        <h2>Certifications</h2>
        <ul>
            @foreach($certifications as $c)
                @if(is_array($c))
                    <li>
                        {{ $c['name'] ?? '' }}
                        @if(!empty($c['issuer'])) — {{ $c['issuer'] }} @endif
                        @if(!empty($c['year'])) ({{ $c['year'] }}) @endif
                    </li>
                @else
                    <li>{{ $c }}</li>
                @endif
            @endforeach
        </ul>
    @endif

    {{-- ══════════════ PROJECTS ══════════════ --}}
    @if(count($projects))
        <h2>Projects</h2>
        @foreach($projects as $p)
            @if(!is_array($p)) @continue @endif
            <div class="entry">
                <h3>{{ $p['name'] ?? '' }}</h3>
                @if(!empty($p['description']))
                    <p>{{ $p['description'] }}</p>
                @endif
                @if(!empty($p['url']))
                    <p class="muted">{{ $p['url'] }}</p>
                @endif
            </div>
        @endforeach
    @endif

    {{-- ══════════════ LANGUAGES ══════════════ --}}
    @if(count($languages))
        <h2>Languages</h2>
        <p>{{ implode(', ', array_map(fn($l) => is_array($l) ? ($l['name'] ?? '') : $l, $languages)) }}</p>
    @endif

</body>
</html>