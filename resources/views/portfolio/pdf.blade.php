<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile['name'] }} — Portfolio Slides (16:9)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page {
            size: 338.67mm 190.5mm;
            margin: 0;
        }

        :root {
            --bg: #ffffff;
            --surface: #f8fafc;
            --border: #cbd5e1;
            --border-teal: rgba(13, 148, 136, 0.35);
            --text: #0f172a;
            --text-soft: #334155;
            --text-muted: #475569;
            --accent: #0f766e;
            --accent-light: #f0fdfa;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 10pt;
            line-height: 1.45;
        }

        .mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Consolas, monospace;
        }

        a {
            color: var(--accent);
            text-decoration: none;
        }

        /* 16:9 Slide Container */
        .slide {
            width: 338.67mm;
            height: 190.5mm;
            padding: 11mm 14mm 9mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: linear-gradient(155deg, #ffffff 0%, #f8fafc 70%, #f0fdfa 100%);
            position: relative;
            overflow: hidden;
            page-break-after: always;
            break-after: page;
        }

        .slide:last-child {
            page-break-after: auto;
            break-after: auto;
        }

        .slide-top-accent {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0f766e, #0284c7);
        }

        .slide-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1.5px solid var(--border);
            padding-bottom: 6px;
            margin-bottom: 10px;
            flex-shrink: 0;
        }

        .slide-kicker {
            font-size: 8.5pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--accent);
        }

        .slide-title {
            margin: 2px 0 0;
            font-size: 17pt;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text);
        }

        .slide-header-right {
            font-size: 8.5pt;
            font-weight: 600;
            color: var(--text-muted);
            text-align: right;
        }

        .slide-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 0;
        }

        .slide-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid var(--border);
            padding-top: 6px;
            margin-top: 10px;
            font-size: 8pt;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .slide-footer a {
            font-weight: 700;
        }

        /* Slide 1: Cover Hero */
        .cover-grid {
            display: grid;
            grid-template-columns: 1.35fr 0.85fr;
            gap: 20px;
            align-items: center;
        }

        .pill-badge {
            display: inline-block;
            font-size: 8.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--accent);
            background: #ccfbf1;
            padding: 4px 11px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .cover-name {
            margin: 0 0 6px;
            font-size: 30pt;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.08;
        }

        .cover-role {
            margin: 0 0 14px;
            font-size: 14pt;
            font-weight: 700;
            color: var(--accent);
        }

        .cover-summary {
            margin: 0 0 16px;
            font-size: 10.2pt;
            line-height: 1.58;
            color: var(--text-soft);
        }

        .cover-url-box {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            background: #ffffff;
            border: 1.5px solid var(--border-teal);
            font-size: 9.5pt;
        }

        .cover-url-box strong {
            color: var(--text);
        }

        .cover-right-card {
            background: #ffffff;
            border: 1.5px solid var(--border-teal);
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 12px 30px -15px rgba(15, 23, 42, 0.14);
        }

        .cover-portrait-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .portrait-box {
            width: 86px;
            height: 86px;
            border-radius: 16px;
            border: 2px solid var(--accent);
            overflow: hidden;
            background: #e2e8f0;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 20pt;
            color: var(--accent);
        }

        .portrait-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
        }

        .highlights-2x2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .highlight-tile {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 12px;
        }

        .highlight-val {
            display: block;
            font-size: 13pt;
            font-weight: 800;
            color: var(--text);
        }

        .highlight-lbl {
            display: block;
            font-size: 8pt;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Common Slide Grids & Cards */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            align-items: stretch;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            align-items: stretch;
        }

        .stack {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 13px 15px;
        }

        .card-title {
            margin: 0 0 7px;
            font-size: 10.8pt;
            font-weight: 800;
            color: var(--text);
        }

        .card p {
            margin: 0 0 6px;
            font-size: 9.2pt;
            color: var(--text-soft);
            line-height: 1.5;
        }

        .card p:last-child {
            margin-bottom: 0;
        }

        .clean-list {
            margin: 5px 0 0;
            padding-left: 16px;
            font-size: 8.8pt;
            color: var(--text-muted);
        }

        .clean-list li + li {
            margin-top: 4px;
        }

        .interest-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            height: 100%;
        }

        .interest-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-top: 3px solid var(--accent);
            border-radius: 11px;
            padding: 12px 13px;
        }

        .interest-card h4 {
            margin: 0 0 5px;
            font-size: 10pt;
            font-weight: 800;
        }

        .interest-card p {
            margin: 0;
            font-size: 8.6pt;
            color: var(--text-muted);
            line-height: 1.45;
        }

        /* Slide 3: Experience & Skills */
        .exp-list {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .exp-row {
            background: #ffffff;
            border: 1px solid var(--border);
            border-left: 3.5px solid var(--accent);
            border-radius: 9px;
            padding: 7px 11px;
        }

        .exp-top {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 8px;
        }

        .exp-role {
            font-size: 9.2pt;
            font-weight: 800;
        }

        .exp-period {
            font-size: 7.6pt;
            font-weight: 700;
            color: var(--accent);
            white-space: nowrap;
        }

        .exp-company {
            font-size: 8.2pt;
            color: var(--text-muted);
            margin-top: 1px;
        }

        .skills-2x2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .pill-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .pill {
            display: inline-block;
            font-size: 8pt;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 6px;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text-soft);
        }

        .pill-teal {
            background: var(--accent-light);
            border-color: var(--border-teal);
            color: var(--accent);
        }

        /* Project Slide Cards */
        .project-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 13px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .project-shot {
            aspect-ratio: 16 / 9;
            background: #eef2f6;
            border-bottom: 1px solid var(--border);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .project-shot img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .project-shot-mobile img {
            width: auto;
            height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        .shot-placeholder {
            text-align: center;
            padding: 16px;
            color: var(--text-muted);
            font-size: 8.4pt;
        }

        .shot-placeholder strong {
            display: block;
            color: var(--accent);
            font-size: 9pt;
            margin-bottom: 3px;
        }

        .project-body {
            padding: 11px 13px 12px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex: 1;
        }

        .project-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
        }

        .project-tag {
            font-size: 7.4pt;
            font-weight: 700;
            color: var(--accent);
            background: var(--accent-light);
            border: 1px solid var(--border-teal);
            padding: 2px 8px;
            border-radius: 999px;
        }

        .project-cat {
            font-size: 7.8pt;
            font-weight: 700;
            color: var(--text-muted);
        }

        .project-name {
            margin: 2px 0 0;
            font-size: 10.4pt;
            font-weight: 800;
            line-height: 1.25;
        }

        .project-company {
            font-size: 8pt;
            font-weight: 600;
            color: var(--text-muted);
        }

        .project-desc {
            margin: 2px 0 6px;
            font-size: 8.4pt;
            color: var(--text-soft);
            line-height: 1.45;
        }

        /* Contact Card on Final Project Slide */
        .contact-slide-card {
            background: linear-gradient(155deg, #f0fdfa 0%, #ffffff 70%);
            border: 1.5px solid var(--border-teal);
            border-radius: 13px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .contact-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin: 10px 0;
        }

        .contact-entry {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 7px 10px;
            font-size: 8.5pt;
        }

        .contact-entry span {
            display: block;
            font-size: 7pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
        }

        .contact-entry a {
            font-weight: 700;
            color: var(--accent);
            white-space: nowrap;
        }

        .contact-social-links {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 10px;
            margin-top: 2px;
        }
    </style>
</head>
<body>
    @php
        $projectChunks = array_chunk($projects, 3);
        $totalSlides = 3 + count($projectChunks);
    @endphp

    <!-- SLIDE 1: Cover / Hero -->
    <section class="slide">
        <div class="slide-top-accent"></div>

        <header class="slide-header">
            <div>
                <span class="slide-kicker">Portfolio Presentation</span>
            </div>
            <div class="slide-header-right mono">
                <a href="{{ $profile['live_url'] }}">{{ $profile['live_url'] }}</a>
            </div>
        </header>

        <div class="slide-body">
            <div class="cover-grid">
                <div>
                    <span class="pill-badge">{{ $profile['location'] }} &bull; Portfolio</span>
                    <h1 class="cover-name">{{ $profile['name'] }}</h1>
                    <p class="cover-role">{{ $profile['role_line'] }}</p>
                    <p class="cover-summary">{{ $profile['summary'] }}</p>

                    <div class="cover-url-box">
                        <strong>Online Portfolio:</strong>
                        <a href="{{ $profile['live_url'] }}" class="mono">{{ $profile['live_url'] }}</a>
                    </div>
                </div>

                <div class="cover-right-card">
                    <div class="cover-portrait-row">
                        <div class="portrait-box">
                            @if(!empty($profile['has_photo']))
                                <img src="{{ $profile['photo_url'] }}" alt="{{ $profile['name'] }}">
                            @else
                                FG
                            @endif
                        </div>
                        <div>
                            <div style="font-size: 11.5pt; font-weight: 800;">{{ $profile['cv_role_title'] }}</div>
                            <div style="font-size: 9pt; color: var(--accent); font-weight: 700;">{{ $profile['company'] }}</div>
                            <div style="font-size: 8.3pt; color: var(--text-muted); margin-top: 2px;">Full-Stack Web &bull; Android &bull; Industry 4.0</div>
                        </div>
                    </div>

                    <div class="highlights-2x2">
                        @foreach($highlights as $item)
                            <div class="highlight-tile">
                                <span class="highlight-val">{{ $item['value'] }}</span>
                                <span class="highlight-lbl">{{ $item['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <footer class="slide-footer">
            <span>{{ $profile['name'] }} &bull; {{ $profile['email'] }}</span>
            <span class="mono">Slide 01 / 0{{ $totalSlides }}</span>
        </footer>
    </section>

    <!-- SLIDE 2: Profile, Education & Career Interests -->
    <section class="slide">
        <div class="slide-top-accent"></div>

        <header class="slide-header">
            <div>
                <span class="slide-kicker">About Me</span>
                <h2 class="slide-title">Profile, Education &amp; Career Interests</h2>
            </div>
            <div class="slide-header-right">Background &amp; Focus Areas</div>
        </header>

        <div class="slide-body">
            <div class="grid-2">
                <div class="stack">
                    <div class="card">
                        <h3 class="card-title">Brief Profile</h3>
                        <p>{{ $profile['about_intro'] }}</p>
                        <p>{{ $profile['about_secondary'] }}</p>
                    </div>

                    <div class="card">
                        <h3 class="card-title">Education &amp; Leadership</h3>
                        @foreach($education as $edu)
                            <p style="font-weight: 700; color: var(--text);">{{ $edu['institution'] }} — {{ $edu['location'] }}</p>
                            <p style="font-weight: 700; color: var(--accent);">{{ $edu['degree'] }} &bull; GPA: {{ $edu['gpa'] }} ({{ $edu['period'] }})</p>
                            <ul class="clean-list">
                                @foreach($edu['highlights'] as $highlight)
                                    <li>{{ $highlight }}</li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>
                </div>

                <div class="interest-grid">
                    @foreach($careerInterests as $interest)
                        <div class="interest-card">
                            <h4>{{ $interest['title'] }}</h4>
                            <p>{{ $interest['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <footer class="slide-footer">
            <span>Interactive Portfolio: <a href="{{ $profile['live_url'] }}">{{ $profile['live_url'] }}</a></span>
            <span class="mono">Slide 02 / 0{{ $totalSlides }}</span>
        </footer>
    </section>

    <!-- SLIDE 3: Work Experience & Technical Skills -->
    <section class="slide">
        <div class="slide-top-accent"></div>

        <header class="slide-header">
            <div>
                <span class="slide-kicker">Experience &amp; Capabilities</span>
                <h2 class="slide-title">Work Experience &amp; Technical Skills</h2>
            </div>
            <div class="slide-header-right">2+ Years &bull; 7 Roles</div>
        </header>

        <div class="slide-body">
            <div class="grid-2">
                <div class="exp-list">
                    @foreach($experiences as $exp)
                        <div class="exp-row">
                            <div class="exp-top">
                                <span class="exp-role">{{ $exp['role'] }}</span>
                                <span class="exp-period mono">{{ $exp['period'] }}</span>
                            </div>
                            <div class="exp-company">{{ $exp['company'] }} &bull; {{ $exp['location'] }} ({{ $exp['type'] }})</div>
                        </div>
                    @endforeach
                </div>

                <div class="stack">
                    <div class="skills-2x2">
                        @foreach($skills['categories'] as $category)
                            <div class="card">
                                <h3 class="card-title" style="font-size: 9.6pt;">{{ $category['name'] }}</h3>
                                <div class="pill-wrap">
                                    @foreach($category['items'] as $skillItem)
                                        <span class="pill pill-teal">{{ $skillItem }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="card">
                        <h3 class="card-title" style="font-size: 9.6pt;">Soft Skills &amp; Key Achievements</h3>
                        <div class="pill-wrap" style="margin-bottom: 6px;">
                            @foreach($skills['soft_skills'] as $soft)
                                <span class="pill">{{ $soft }}</span>
                            @endforeach
                        </div>
                        <p style="font-size: 8.1pt; color: var(--text-muted);">
                            <strong>Highlights:</strong> Alumni with Honors (2024) · President BEM KM Fasilkom (2023) · Bangkit Academy (2023) · President HMIF (2022) · Bank Indonesia Scholarship (2022) · 1st Place Regional Programming Competition (2021).
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <footer class="slide-footer">
            <span>Interactive Portfolio: <a href="{{ $profile['live_url'] }}">{{ $profile['live_url'] }}</a></span>
            <span class="mono">Slide 03 / 0{{ $totalSlides }}</span>
        </footer>
    </section>

    <!-- SLIDES 4..N: Featured Projects (3 cards per 16:9 slide) -->
    @foreach($projectChunks as $chunkIndex => $chunk)
        @php
            $slideNumber = 4 + $chunkIndex;
            $isLastSlide = $loop->last;
        @endphp
        <section class="slide">
            <div class="slide-top-accent"></div>

            <header class="slide-header">
                <div>
                    <span class="slide-kicker">Featured Projects</span>
                    <h2 class="slide-title">Selected Works ({{ $chunkIndex + 1 }}/{{ count($projectChunks) }})</h2>
                </div>
                <div class="slide-header-right">Full galleries &amp; details at <a href="{{ $profile['live_url'] }}">{{ $profile['live_url'] }}</a></div>
            </header>

            <div class="slide-body">
                <div class="grid-3">
                    @foreach($chunk as $project)
                        @php
                            $cover = $project['cover'] ?? null;
                            $isMobile = ($project['layout'] ?? 'web') === 'mobile';
                        @endphp
                        <article class="project-card">
                            <div class="project-shot {{ $isMobile ? 'project-shot-mobile' : '' }}">
                                @if($cover && !empty($cover['has_image']) && !empty($cover['url']))
                                    <img src="{{ $cover['url'] }}" alt="{{ $project['name'] }}">
                                @else
                                    <div class="shot-placeholder">
                                        <strong>Screenshot Coming Soon</strong>
                                        <span>{{ $cover['caption'] ?? $project['name'] }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="project-body">
                                <div class="project-meta">
                                    <span class="project-tag mono">{{ $project['timeline'] }}</span>
                                    <span class="project-cat">{{ $project['category_label'] ?? 'Web' }}</span>
                                </div>
                                <h3 class="project-name">{{ $project['name'] }}</h3>
                                <div class="project-company">{{ $project['company'] ?? '' }}</div>
                                <p class="project-desc">{{ $project['short_desc'] }}</p>

                                <div class="pill-wrap" style="margin-top: auto;">
                                    @foreach(array_slice($project['tech'] ?? [], 0, 4) as $tech)
                                        <span class="pill pill-teal">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach

                    @if($isLastSlide && count($chunk) < 3)
                        <aside class="contact-slide-card">
                            <div>
                                <span class="slide-kicker">Let's Connect</span>
                                <h3 style="margin: 3px 0 4px; font-size: 13pt; font-weight: 800;">Contact &amp; Online Portfolio</h3>
                                <p style="margin: 0; font-size: 8.4pt; color: var(--text-soft);">Open to discussing career opportunities and software engineering collaborations.</p>
                            </div>

                            <div class="contact-list">
                                <div class="contact-entry">
                                    <span>Interactive Online Portfolio</span>
                                    <a href="{{ $profile['live_url'] }}">{{ $profile['live_url'] }}</a>
                                </div>
                                <div class="contact-entry">
                                    <span>WhatsApp / Phone</span>
                                    <a href="https://wa.me/{{ $profile['phone_international'] }}">{{ $profile['phone'] }}</a>
                                </div>
                                <div class="contact-entry">
                                    <span>Email</span>
                                    <a href="mailto:{{ $profile['email'] }}">{{ $profile['email'] }}</a>
                                </div>
                                <div class="contact-entry">
                                    <span>LinkedIn &bull; GitHub &bull; Instagram</span>
                                    <div class="contact-social-links">
                                        <a href="{{ $profile['linkedin'] }}">linkedin.com/in/fernandicogeo</a>
                                        <a href="{{ $profile['github'] }}">github.com/fernandicogeo</a>
                                        <a href="{{ $profile['instagram'] }}">instagram.com/fernandicogeo_</a>
                                    </div>
                                </div>
                            </div>
                        </aside>
                    @endif
                </div>
            </div>

            <footer class="slide-footer">
                <span>Interactive Portfolio: <a href="{{ $profile['live_url'] }}">{{ $profile['live_url'] }}</a></span>
                <span class="mono">Slide 0{{ $slideNumber }} / 0{{ $totalSlides }}</span>
            </footer>
        </section>
    @endforeach
</body>
</html>
