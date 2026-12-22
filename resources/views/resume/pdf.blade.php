<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $portfolio['name'] }} — Curriculum Vitae</title>
    <style>
        @page {
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'DejaVu Sans', sans-serif;
            color: #172018;
            font-size: 9pt;
            line-height: 1.48;
        }

        .page {
            position: relative;
            padding-bottom: 50px;
            background: #ffffff;
        }

        .topbar {
            height: 7px;
            background: #c9f76f;
        }

        .header {
            background: #0f140f;
            color: #f4efe2;
            padding: 28px 38px 24px;
        }

        .head-table {
            width: 100%;
            border-collapse: collapse;
        }

        .head-table td {
            vertical-align: top;
        }

        .head-photo {
            width: 140px;
            padding-right: 12px;
        }

        .head-photo img {
            display: block;
            width: 124px;
            height: auto;
            border: 2px solid #c9f76f;
            background: #ffffff;
        }

        .head-left {
            width: 47%;
        }

        .head-right {
            width: 35%;
            text-align: right;
            padding-top: 4px;
            font-size: 8pt;
            line-height: 1.75;
            color: #d5dccb;
        }

        .eyebrow {
            font-size: 7pt;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #c9f76f;
            margin-bottom: 6px;
        }

        h1 {
            margin: 0;
            font-size: 25pt;
            line-height: 1.05;
            letter-spacing: -0.5px;
            color: #f4efe2;
        }

        .role {
            margin-top: 7px;
            color: #c9f76f;
            font-size: 10pt;
            font-weight: bold;
            letter-spacing: 0.4px;
        }

        .avail {
            display: inline-block;
            margin-top: 7px;
            padding: 3px 8px;
            border: 1px solid #c9f76f;
            border-radius: 10px;
            color: #c9f76f;
            font-size: 7pt;
            font-weight: bold;
            letter-spacing: 0.3px;
        }

        .content {
            padding: 22px 38px 12px;
        }

        .section-title {
            font-size: 7.6pt;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #51633f;
            border-bottom: 1px solid #d9e2cf;
            padding-bottom: 4px;
            margin: 0 0 8px;
        }

        .profile {
            margin-bottom: 17px;
        }

        p {
            margin: 0 0 5px;
        }

        .cols {
            width: 100%;
            border-collapse: collapse;
        }

        .cols td {
            vertical-align: top;
        }

        .main-col {
            width: 64%;
            padding-right: 6px;
        }

        .spacer {
            width: 3%;
        }

        .side-col {
            width: 33%;
            background: #f4f7ee;
            padding: 13px 12px 6px;
            border-top: 3px solid #c9f76f;
        }

        .project {
            margin-bottom: 11px;
            page-break-inside: avoid;
        }

        .project-head {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1px;
        }

        .project-head td {
            vertical-align: baseline;
        }

        .project-title {
            font-size: 9.6pt;
            font-weight: bold;
            color: #10150f;
        }

        .project-meta {
            text-align: right;
            font-size: 7.4pt;
            color: #66735d;
            white-space: nowrap;
        }

        .project-desc {
            font-size: 8.6pt;
            color: #34402f;
            margin-bottom: 2px;
        }

        .project-tech {
            font-size: 7.6pt;
            color: #5d6b55;
            margin: 0;
        }

        .small {
            font-size: 8pt;
            color: #4c5945;
        }

        .edu {
            margin-bottom: 4px;
            page-break-inside: avoid;
        }

        .edu-school {
            font-size: 8.8pt;
            color: #34402f;
            margin-bottom: 3px;
        }

        .side-block {
            margin-bottom: 13px;
        }

        .side-col .section-title {
            font-size: 7.2pt;
            margin-bottom: 7px;
            border-bottom-color: #cfdbc2;
        }

        .skill-group {
            margin-bottom: 7px;
        }

        .skill-title {
            font-size: 7.8pt;
            font-weight: bold;
            color: #1b2418;
            margin-bottom: 1px;
        }

        .skill-list {
            font-size: 7.8pt;
            color: #43503c;
            line-height: 1.45;
        }

        ul {
            margin: 0;
            padding-left: 13px;
        }

        li {
            font-size: 7.9pt;
            color: #394534;
            margin-bottom: 2px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #0f140f;
            color: #f4efe2;
            padding: 9px 38px;
            font-size: 7.4pt;
        }

        .footer table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer td {
            vertical-align: middle;
        }

        .footer .right {
            text-align: right;
            color: #b8c2ad;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="topbar"></div>

        <header class="header">
            <table class="head-table">
                <tr>
                    @if (! empty($photoData))
                        <td class="head-photo">
                            <img src="{{ $photoData }}" alt="">
                        </td>
                    @endif
                    <td class="head-left">
                        <div class="eyebrow">Curriculum Vitae</div>
                        <h1>{{ $portfolio['name'] }}</h1>
                        <div class="role">{{ $portfolio['role'] }}</div>
                    </td>
                    <td class="head-right">
                        <div>{{ $portfolio['email'] }}</div>
                        <div>{{ $portfolio['phone'] }} · {{ $portfolio['location'] }}</div>
                        <div>{{ $portfolio['education']['school_short'] }} · {{ $portfolio['education']['status'] }}</div>
                        <div class="avail">Open to internship opportunities</div>
                    </td>
                </tr>
            </table>
        </header>

        <div class="content">
            <div class="profile">
                <div class="section-title">Profile</div>
                <p>{{ $portfolio['resume']['summary'] }}</p>
            </div>

            <table class="cols">
                <tr>
                    <td class="main-col">
                        <div class="section-title">Selected projects</div>

                        @foreach ($resumeProjects as $project)
                            <div class="project">
                                <table class="project-head">
                                    <tr>
                                        <td class="project-title">{{ $project['title'] }}</td>
                                        <td class="project-meta">{{ $project['type'] }}@if (! empty($project['year'])) · {{ $project['year'] }}@endif</td>
                                    </tr>
                                </table>
                                <p class="project-desc">{{ $project['summary'] }}</p>
                                <p class="project-tech"><strong>Tech:</strong> {{ implode(' · ', $project['tech']) }}</p>
                            </div>
                        @endforeach

                        <div class="section-title" style="margin-top: 15px;">Education</div>
                        <div class="edu">
                            <table class="project-head">
                                <tr>
                                    <td class="project-title">{{ $portfolio['education']['degree'] }}</td>
                                    <td class="project-meta">{{ $portfolio['education']['status'] }}</td>
                                </tr>
                            </table>
                            <p class="edu-school">{{ $portfolio['education']['school'] }}</p>
                            <p class="small"><strong>Relevant coursework:</strong> {{ implode(', ', $portfolio['resume']['coursework']) }}</p>
                        </div>
                    </td>

                    <td class="spacer"></td>

                    <td class="side-col">
                        <div class="side-block">
                            <div class="section-title">Technical skills</div>
                            @foreach ($portfolio['skill_groups'] as $group)
                                <div class="skill-group">
                                    <div class="skill-title">{{ $group['title'] }}</div>
                                    <div class="skill-list">{{ implode(', ', $group['skills']) }}</div>
                                </div>
                            @endforeach
                        </div>

                        <div class="side-block">
                            <div class="section-title">Strengths</div>
                            <ul>
                                @foreach ($portfolio['resume']['strengths'] as $strength)
                                    <li>{{ $strength }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="side-block">
                            <div class="section-title">Languages</div>
                            <ul>
                                @foreach ($portfolio['resume']['languages'] as $language)
                                    <li><strong>{{ $language['name'] }}</strong> — {{ $language['level'] }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="side-block">
                            <div class="section-title">Availability</div>
                            <p class="skill-list">{{ $portfolio['resume']['availability'] }}</p>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <footer class="footer">
            <table>
                <tr>
                    <td>{{ $portfolio['name'] }} · {{ $portfolio['role'] }}</td>
                    <td class="right">{{ $portfolio['email'] }} · {{ $portfolio['location_short'] }}</td>
                </tr>
            </table>
        </footer>
    </div>
</body>
</html>
