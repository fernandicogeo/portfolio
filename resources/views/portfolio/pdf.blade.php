<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile['name'] }} — Portfolio PDF</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page {
            size: A4 portrait;
            margin: 13mm 12mm 14mm;
        }

        :root {
            --bg: #ffffff;
            --surface: #f8fafc;
            --surface-alt: #f1f5f9;
            --border: #cbd5e1;
            --border-teal: rgba(13, 148, 136, 0.35);
            --text: #0f172a;
            --text-soft: #334155;
            --text-muted: #475569;
            --accent: #0f766e;
            --accent-light: #f0fdfa;
            --accent-blue: #0284c7;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 9.5pt;
            line-height: 1.5;
        }

        .mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Consolas, monospace;
        }

        a {
            color: var(--accent);
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .page-wrap {
            width: 100%;
            max-width: 100%;
        }

        /* Hero / Cover Header */
        .hero-box {
            background: linear-gradient(135deg, #f0fdfa 0%, #f8fafc 55%, #eff6ff 100%);
            border: 1.5px solid var(--border-teal);
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 14px;
        }

        .hero-top {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 12px;
        }

        .portrait-box {
            width: 82px;
            height: 82px;
            border-radius: 16px;
            border: 2px solid var(--accent);
            overflow: hidden;
            background: #e2e8f0;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18pt;
            color: var(--accent);
        }

        .portrait-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
        }

        .hero-kicker {
            display: inline-block;
            font-size: 7.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--accent);
            background: #ccfbf1;
            padding: 2px 8px;
            border-radius: 999px;
            margin-bottom: 4px;
        }

        h1 {
            margin: 0;
            font-size: 20pt;
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.15;
            color: var(--text);
        }

        .hero-role {
            margin: 3px 0 0;
            font-size: 10.5pt;
            font-weight: 700;
            color: var(--accent);
        }

        .hero-summary {
            margin: 0 0 12px;
            color: var(--text-soft);
            font-size: 9pt;
            line-height: 1.55;
        }

        .portfolio-url-banner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 6px 12px;
            padding: 8px 12px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid var(--border-teal);
            margin-bottom: 12px;
            font-size: 8.4pt;
        }

        .portfolio-url-banner strong {
            color: var(--text);
        }

        .portfolio-url-banner a {
            font-weight: 700;
            color: var(--accent);
        }

        .highlights-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }

        .highlight-item {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 7px 9px;
        }

        .highlight-val {
            display: block;
            font-size: 10.5pt;
            font-weight: 800;
            color: var(--text);
        }

        .highlight-lbl {
            display: block;
            font-size: 7.4pt;
            color: var(--text-muted);
        }

        /* Section Headings */
        .section {
            margin-bottom: 10px;
        }

        .section-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            border-bottom: 2px solid var(--text);
            padding-bottom: 3px;
            margin-bottom: 7px;
            break-after: avoid;
            page-break-after: avoid;
        }

        .section-title {
            margin: 0;
            font-size: 11.5pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text);
        }

        .section-sub {
            font-size: 8pt;
            color: var(--accent);
            font-weight: 700;
        }

        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 9px 12px;
            break-inside: avoid;
        }

        .card-title {
            margin: 0 0 6px;
            font-size: 9.8pt;
            font-weight: 700;
            color: var(--text);
        }

        .card p {
            margin: 0 0 6px;
            font-size: 8.6pt;
            color: var(--text-soft);
        }

        .card p:last-child {
            margin-bottom: 0;
        }

        .clean-list {
            margin: 4px 0 0;
            padding-left: 15px;
            color: var(--text-muted);
            font-size: 8.3pt;
        }

        .clean-list li + li {
            margin-top: 3px;
        }

        /* Experience */
        .exp-list {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .exp-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-left: 3px solid var(--accent);
            border-radius: 8px;
            padding: 6px 10px;
            break-inside: avoid;
        }

        .exp-top {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 8px;
        }

        .exp-role {
            font-weight: 700;
            font-size: 9.2pt;
            color: var(--text);
        }

        .exp-period {
            font-size: 7.6pt;
            font-weight: 600;
            color: var(--accent);
            background: var(--accent-light);
            border: 1px solid var(--border-teal);
            padding: 1px 7px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .exp-company {
            font-size: 8.2pt;
            font-weight: 600;
            color: var(--text-soft);
            margin: 2px 0 3px;
        }

        .exp-summary {
            margin: 0;
            font-size: 8.2pt;
            color: var(--text-muted);
        }

        /* Skills & Achievements */
        .pill-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        .pill {
            display: inline-block;
            font-size: 7.7pt;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 6px;
            background: #ffffff;
            border: 1px solid var(--border);
            color: var(--text-soft);
        }

        .pill-teal {
            background: var(--accent-light);
            border-color: var(--border-teal);
            color: var(--accent);
        }

        .ach-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px 12px;
        }

        .ach-item {
            display: flex;
            align-items: baseline;
            gap: 6px;
            font-size: 8.1pt;
            color: var(--text-soft);
        }

        .ach-year {
            font-size: 7.2pt;
            font-weight: 700;
            color: var(--accent);
            background: var(--accent-light);
            border: 1px solid var(--border-teal);
            padding: 1px 5px;
            border-radius: 4px;
            flex-shrink: 0;
        }

        /* Projects Page Break */
        .projects-section {
            page-break-before: always;
            break-before: page;
        }

        .project-block {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 14px;
            break-inside: avoid;
        }

        .project-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 6px;
        }

        .project-num {
            font-size: 7.5pt;
            font-weight: 700;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .project-name {
            margin: 2px 0;
            font-size: 11pt;
            font-weight: 800;
            color: var(--text);
        }

        .project-company {
            font-size: 8.3pt;
            font-weight: 600;
            color: var(--text-muted);
        }

        .project-badges {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
            flex-shrink: 0;
        }

        .project-desc {
            margin: 6px 0 8px;
            font-size: 8.6pt;
            color: var(--text-soft);
            line-height: 1.5;
        }

        .project-meta-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-bottom: 9px;
        }

        .shots-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .shots-grid-mobile {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 210px));
            justify-content: start;
            gap: 10px;
        }

        .shot-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            break-inside: avoid;
        }

        .shot-frame {
            aspect-ratio: 16 / 9;
            background: #eef2f6;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shot-frame-mobile {
            aspect-ratio: 9 / 16;
            max-height: 250px;
            margin-inline: auto;
            width: 100%;
            background: #eef2f6;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shot-frame img,
        .shot-frame-mobile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .shot-placeholder {
            padding: 12px;
            text-align: center;
            color: var(--text-muted);
            font-size: 7.8pt;
        }

        .shot-placeholder strong {
            display: block;
            color: var(--accent);
            margin-bottom: 3px;
            font-size: 8pt;
        }

        .shot-caption {
            padding: 5px 8px;
            font-size: 7.6pt;
            font-weight: 600;
            color: var(--text-soft);
            border-top: 1px solid var(--border);
            background: #ffffff;
        }

        /* Contact Footer */
        .contact-footer {
            margin-top: 12px;
            background: linear-gradient(135deg, #f0fdfa, #f8fafc);
            border: 1.5px solid var(--border-teal);
            border-radius: 12px;
            padding: 12px 15px;
            break-inside: avoid;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 6px 14px;
            font-size: 8.4pt;
            margin-top: 6px;
        }

        .contact-row strong {
            color: var(--text);
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <!-- Hero Cover -->
        <section class="hero-box">
            <div class="hero-top">
                <div class="portrait-box">
                    @if(!empty($profile['has_photo']))
                        <img src="{{ $profile['photo_url'] }}" alt="{{ $profile['name'] }}">
                    @else
                        FG
                    @endif
                </div>
                <div>
                    <span class="hero-kicker">{{ $profile['location'] }} &bull; Portfolio</span>
                    <h1>{{ $profile['name'] }}</h1>
                    <p class="hero-role">{{ $profile['role_line'] }}</p>
                </div>
            </div>

            <p class="hero-summary">{{ $profile['summary'] }}</p>

            <div class="portfolio-url-banner">
                <div>
                    <strong>Interactive Online Portfolio:</strong>
                    <a href="{{ $profile['live_url'] }}" class="mono">{{ $profile['live_url'] }}</a>
                </div>
                <div>
                    <strong>Source Repo:</strong>
                    <a href="{{ $profile['repository'] }}" class="mono">{{ $profile['repository'] }}</a>
                </div>
            </div>

            <div class="highlights-row">
                @foreach($highlights as $item)
                    <div class="highlight-item">
                        <span class="highlight-val">{{ $item['value'] }}</span>
                        <span class="highlight-lbl">{{ $item['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- About Me & Education -->
        <section class="section">
            <div class="section-head">
                <h2 class="section-title">About Me &amp; Education</h2>
                <span class="section-sub">Professional Profile</span>
            </div>

            <div class="two-col">
                <div class="card">
                    <h3 class="card-title">Brief Profile</h3>
                    <p>{{ $profile['about_intro'] }}</p>
                    <p>{{ $profile['about_secondary'] }}</p>
                </div>

                <div class="card">
                    <h3 class="card-title">Education</h3>
                    @foreach($education as $edu)
                        <p style="font-weight: 700; color: var(--text); margin-bottom: 2px;">
                            {{ $edu['institution'] }} — {{ $edu['location'] }}
                        </p>
                        <p style="font-weight: 600; color: var(--accent); margin-bottom: 4px;">
                            {{ $edu['degree'] }} &bull; GPA: {{ $edu['gpa'] }} &bull; <span class="mono">{{ $edu['period'] }}</span>
                        </p>
                        <ul class="clean-list">
                            @foreach($edu['highlights'] as $highlight)
                                <li>{{ $highlight }}</li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Career Interests -->
        <section class="section">
            <div class="section-head">
                <h2 class="section-title">Career Interests</h2>
                <span class="section-sub">Focus Areas</span>
            </div>
            <div class="two-col">
                @foreach($careerInterests as $interest)
                    <div class="card">
                        <h3 class="card-title">{{ $interest['title'] }}</h3>
                        <p>{{ $interest['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Work Experience -->
        <section class="section">
            <div class="section-head">
                <h2 class="section-title">Work Experience</h2>
                <span class="section-sub">{{ count($experiences) }} Roles</span>
            </div>
            <div class="exp-list">
                @foreach($experiences as $exp)
                    <div class="exp-item">
                        <div class="exp-top">
                            <span class="exp-role">{{ $exp['role'] }}</span>
                            <span class="exp-period mono">{{ $exp['period'] }}</span>
                        </div>
                        <div class="exp-company">{{ $exp['company'] }} &bull; {{ $exp['location'] }} ({{ $exp['type'] }})</div>
                        <p class="exp-summary">{{ $exp['summary'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Technical Skills & Achievements -->
        <section class="section">
            <div class="section-head">
                <h2 class="section-title">Technical Skills &amp; Achievements</h2>
                <span class="section-sub">Capabilities</span>
            </div>

            <div class="two-col" style="margin-bottom: 7px;">
                @foreach($skills['categories'] as $category)
                    <div class="card">
                        <h3 class="card-title">{{ $category['name'] }}</h3>
                        <div class="pill-wrap">
                            @foreach($category['items'] as $skillItem)
                                <span class="pill pill-teal">{{ $skillItem }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card" style="margin-bottom: 7px;">
                <h3 class="card-title">Soft Skills</h3>
                <div class="pill-wrap">
                    @foreach($skills['soft_skills'] as $soft)
                        <span class="pill">{{ $soft }}</span>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <h3 class="card-title">Achievements &amp; Certifications</h3>
                <ul class="ach-list">
                    @foreach($skills['achievements'] as $ach)
                        <li class="ach-item">
                            <span class="ach-year mono">{{ $ach['year'] }}</span>
                            <span>{{ $ach['title'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <!-- Featured Projects & Full Screenshot Gallery -->
        <section class="section projects-section">
            <div class="section-head">
                <h2 class="section-title">Featured Projects &amp; Screenshot Gallery</h2>
                <span class="section-sub">{{ count($projects) }} Projects</span>
            </div>

            @foreach($projects as $project)
                @php
                    $isMobile = ($project['layout'] ?? 'web') === 'mobile';
                @endphp
                <article class="project-block">
                    <div class="project-header">
                        <div>
                            <span class="project-num mono">Project {{ str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT) }} &bull; {{ $project['category_label'] ?? 'Web' }}</span>
                            <h3 class="project-name">{{ $project['name'] }}</h3>
                            <div class="project-company">{{ $project['company'] ?? '' }}</div>
                        </div>
                        <div class="project-badges">
                            <span class="exp-period mono">{{ $project['timeline'] }}</span>
                        </div>
                    </div>

                    <p class="project-desc">{{ $project['full_desc'] ?? $project['short_desc'] }}</p>

                    <div class="project-meta-pills">
                        @foreach($project['impact'] ?? [] as $imp)
                            <span class="pill">{{ $imp }}</span>
                        @endforeach
                        @foreach($project['tech'] ?? [] as $tech)
                            <span class="pill pill-teal">{{ $tech }}</span>
                        @endforeach
                        @foreach($project['links'] ?? [] as $lnk)
                            <a href="{{ $lnk['url'] }}" class="pill pill-teal">{{ $lnk['label'] }}</a>
                        @endforeach
                    </div>

                    @if(!empty($project['screenshots']))
                        <div class="{{ $isMobile ? 'shots-grid-mobile' : 'shots-grid' }}">
                            @foreach($project['screenshots'] as $shot)
                                <div class="shot-card">
                                    <div class="{{ $isMobile ? 'shot-frame-mobile' : 'shot-frame' }}">
                                        @if(!empty($shot['has_image']) && !empty($shot['url']))
                                            <img src="{{ $shot['url'] }}" alt="{{ $project['name'] }} - {{ $shot['caption'] }}">
                                        @else
                                            <div class="shot-placeholder">
                                                <strong>Screenshot Coming Soon</strong>
                                                <span>Preview will be added shortly</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="shot-caption">{{ $shot['caption'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </article>
            @endforeach

            <!-- Contact Footer -->
            <section class="contact-footer">
                <h2 class="section-title" style="font-size: 10.5pt; margin-bottom: 4px;">Contact &amp; Links</h2>
                <div class="contact-grid">
                    <div class="contact-row"><strong>Live Portfolio:</strong> <a href="{{ $profile['live_url'] }}">{{ $profile['live_url'] }}</a></div>
                    <div class="contact-row"><strong>WhatsApp / Phone:</strong> <a href="https://wa.me/{{ $profile['phone_international'] }}">{{ $profile['phone'] }}</a></div>
                    <div class="contact-row"><strong>Email:</strong> <a href="mailto:{{ $profile['email'] }}">{{ $profile['email'] }}</a></div>
                    <div class="contact-row"><strong>LinkedIn:</strong> <a href="{{ $profile['linkedin'] }}">linkedin.com/in/fernandicogeo</a></div>
                    <div class="contact-row"><strong>GitHub:</strong> <a href="{{ $profile['github'] }}">github.com/fernandicogeo</a></div>
                    <div class="contact-row"><strong>Instagram:</strong> <a href="{{ $profile['instagram'] }}">instagram.com/fernandicogeo_</a></div>
                </div>
            </section>
        </section>
    </div>
</body>
</html>
