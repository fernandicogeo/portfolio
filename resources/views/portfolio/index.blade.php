<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile['name'] }} — {{ $profile['role_line'] }}</title>
    <meta name="description" content="{{ $profile['summary'] }}">
    <meta name="theme-color" content="#070b14">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Open Graph / Social Preview -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $profile['name'] }} — {{ $profile['role_line'] }}">
    <meta property="og:description" content="{{ $profile['summary'] }}">
    <meta property="og:url" content="{{ url('/') }}">
    @if(!empty($profile['photo_url']))
        <meta property="og:image" content="{{ $profile['photo_url'] }}">
        <meta name="twitter:image" content="{{ $profile['photo_url'] }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $profile['name'] }} — {{ $profile['role_line'] }}">
    <meta name="twitter:description" content="{{ $profile['summary'] }}">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('portfolio-theme');
                if (saved === 'light' || saved === 'dark') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v={{ filemtime(public_path('css/portfolio.css')) }}">
</head>
<body>
    <div id="scrollProgress" class="scroll-progress" aria-hidden="true"></div>
    <div class="bg-grid" aria-hidden="true"></div>

    <!-- Header / Navigation -->
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="#home" class="brand">
                <span class="brand-badge">{{ $profile['brand'] }}</span>
                <span>{{ $profile['name'] }}</span>
            </a>

            <nav id="navLinks" class="nav-links" aria-label="Main Navigation">
                <a href="#home" class="active">Home</a>
                <a href="#about">About Me</a>
                <a href="#skills">Skills</a>
                <a href="#projects">Projects</a>
                <a href="#contact">Contact</a>
                <a href="{{ route('portfolio.cv.download') }}" class="btn btn-primary btn-sm nav-mobile-cta">
                    Download CV
                </a>
            </nav>

            <div class="nav-actions">
                <button id="themeToggle" class="theme-toggle" type="button" aria-label="Switch to light mode" title="Toggle Dark / Light Mode">
                    <svg class="theme-icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                    <svg class="theme-icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
                <a href="{{ route('portfolio.cv.download') }}" class="btn btn-primary btn-sm">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Download CV
                </a>
                <button id="navToggle" class="nav-toggle" type="button" aria-label="Toggle Menu" aria-expanded="false">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
            </div>
        </div>
    </header>

    <main>
        <!-- Home / Hero Section -->
        <section id="home" class="hero">
            <div class="container hero-grid">
                <div class="reveal is-visible">
                    <div class="status-pill">
                        <span class="status-dot"></span>
                        <span>{{ $profile['location'] }} &bull; Open to Connect</span>
                    </div>

                    <h1>{{ $profile['name'] }}</h1>
                    <p class="hero-role">{{ $profile['role_line'] }}</p>
                    <p class="hero-summary">{{ $profile['summary'] }}</p>

                    <div class="hero-actions">
                        <a href="#projects" class="btn btn-primary">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            View Projects
                        </a>
                        <a href="{{ route('portfolio.cv.download') }}" class="btn btn-secondary">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            Download CV
                        </a>
                        <a href="{{ route('portfolio.cv') }}" class="btn btn-ghost">
                            Preview CV
                        </a>
                        <a href="{{ route('portfolio.pdf.download') }}" class="btn btn-ghost">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg>
                            Download Portfolio PDF
                        </a>
                    </div>

                    <div class="hero-socials">
                        <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="social-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                            LinkedIn
                        </a>
                        <a href="{{ $profile['github'] }}" target="_blank" rel="noopener noreferrer" class="social-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.87 1.52 2.34 1.07 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.92 0-1.11.38-2 1.03-2.71-.1-.25-.45-1.29.1-2.64 0 0 .84-.27 2.75 1.02.79-.22 1.65-.33 2.5-.33.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.35.2 2.39.1 2.64.65.71 1.03 1.6 1.03 2.71 0 3.82-2.34 4.66-4.57 4.91.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2z"/></svg>
                            GitHub
                        </a>
                        <a href="{{ $profile['instagram'] }}" target="_blank" rel="noopener noreferrer" class="social-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                            Instagram
                        </a>
                    </div>
                </div>

                <aside class="hero-card reveal is-visible" aria-label="Professional Highlights">
                    <div class="hero-card-header">
                        <div class="avatar-monogram">
                            @if(!empty($profile['has_photo']))
                                <img src="{{ $profile['photo_url'] }}" alt="{{ $profile['name'] }}" class="hero-portrait-img">
                            @else
                                FG
                            @endif
                        </div>
                        <div>
                            <h2 class="hero-card-title">{{ $profile['cv_role_title'] }}</h2>
                            <p class="hero-card-sub">{{ $profile['company'] }} &bull; Full-Stack &amp; Android</p>
                        </div>
                    </div>

                    <div class="highlights-grid">
                        @foreach($highlights as $item)
                            <div class="highlight-box">
                                <span class="highlight-val">{{ $item['value'] }}</span>
                                <span class="highlight-lbl">{{ $item['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </aside>
            </div>
        </section>

        <!-- About Me Section -->
        <section id="about" class="section">
            <div class="container">
                <div class="section-header reveal">
                    <div>
                        <span class="section-kicker">About Me</span>
                        <h2 class="section-title">Professional Background</h2>
                        <p class="section-desc">Bridging full-stack software engineering, mobile development, and industrial manufacturing digitalization.</p>
                    </div>
                    <a href="{{ route('portfolio.cv.download') }}" class="btn btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        Download CV (PDF)
                    </a>
                </div>

                <div class="about-top-grid">
                    <!-- Brief Profile -->
                    <article class="card reveal">
                        <h3 class="card-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Brief Profile
                        </h3>
                        <p class="about-copy">{{ $profile['about_intro'] }}</p>
                        <p class="about-copy" style="margin-bottom: 0;">{{ $profile['about_secondary'] }}</p>
                    </article>

                    <!-- Education -->
                    <article class="card reveal">
                        <h3 class="card-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                            Education
                        </h3>
                        @foreach($education as $edu)
                            <div class="edu-item">
                                <h4 class="edu-school">{{ $edu['institution'] }} — {{ $edu['location'] }}</h4>
                                <div class="edu-meta">
                                    <span>{{ $edu['degree'] }}</span>
                                    <span>GPA: {{ $edu['gpa'] }}</span>
                                    <span class="mono">{{ $edu['period'] }}</span>
                                </div>
                                <ul class="clean-list">
                                    @foreach($edu['highlights'] as $highlight)
                                        <li>{{ $highlight }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </article>
                </div>

                <div class="about-bottom-grid">
                    <!-- Work Experience -->
                    <article class="card reveal">
                        <h3 class="card-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                            Work Experience
                        </h3>
                        <div class="timeline">
                            @foreach($experiences as $exp)
                                <div class="timeline-item {{ $loop->index >= 3 ? 'timeline-item-extra is-collapsed' : '' }}">
                                    <div class="timeline-head">
                                        <h4 class="timeline-role">{{ $exp['role'] }}</h4>
                                        <span class="timeline-period mono">{{ $exp['period'] }}</span>
                                    </div>
                                    <p class="timeline-company">{{ $exp['company'] }} &bull; {{ $exp['location'] }} ({{ $exp['type'] }})</p>
                                    <p class="timeline-summary">{{ $exp['summary'] }}</p>
                                </div>
                            @endforeach
                        </div>
                        @if(count($experiences) > 3)
                            <div class="exp-toggle-wrap">
                                <button
                                    id="expToggleBtn"
                                    type="button"
                                    class="btn btn-ghost btn-sm"
                                    data-total-count="{{ count($experiences) }}"
                                    aria-expanded="false"
                                >
                                    Show All Experience ({{ count($experiences) }})
                                </button>
                            </div>
                        @endif
                    </article>

                    <!-- Career Interests + Download CV -->
                    <article class="card reveal" style="display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <h3 class="card-title">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                                Career Interests
                            </h3>
                            <div class="interests-list">
                                @foreach($careerInterests as $interest)
                                    <div class="interest-box">
                                        <h4>{{ $interest['title'] }}</h4>
                                        <p>{{ $interest['desc'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div style="padding-top: 0.9rem; border-top: 1px solid var(--border); display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; justify-content: space-between;">
                            <span style="font-size: 0.84rem; color: var(--text-muted);">Need the full ATS-formatted resume?</span>
                            <a href="{{ route('portfolio.cv.download') }}" class="btn btn-primary btn-sm">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                Download CV
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Technical Skills Section -->
        <section id="skills" class="section">
            <div class="container">
                <div class="section-header reveal">
                    <div>
                        <span class="section-kicker">Technical Skills</span>
                        <h2 class="section-title">Tech Stack &amp; Capabilities</h2>
                        <p class="section-desc">Core languages, frameworks, databases, and integration tools used across web, mobile, and manufacturing systems.</p>
                    </div>
                </div>

                <div class="skills-grid">
                    @foreach($skills['categories'] as $category)
                        <article class="card reveal">
                            <h3 class="card-title">{{ $category['name'] }}</h3>
                            <div class="pill-wrap">
                                @foreach($category['items'] as $skillItem)
                                    <span class="skill-pill skill-pill-accent">{{ $skillItem }}</span>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="skills-subgrid">
                    <article class="card reveal">
                        <h3 class="card-title">Soft Skills</h3>
                        <div class="pill-wrap">
                            @foreach($skills['soft_skills'] as $soft)
                                <span class="skill-pill">{{ $soft }}</span>
                            @endforeach
                        </div>
                    </article>

                    <article class="card reveal">
                        <h3 class="card-title">Achievements &amp; Certifications</h3>
                        <ul class="achievement-list">
                            @foreach($skills['achievements'] as $ach)
                                <li class="achievement-item">
                                    <span class="achievement-year mono">{{ $ach['year'] }}</span>
                                    <span>{{ $ach['title'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <!-- Featured Projects Section -->
        <section id="projects" class="section">
            <div class="container">
                <div class="section-header reveal">
                    <div>
                        <span class="section-kicker">Featured Projects</span>
                        <h2 class="section-title">Selected Works</h2>
                        <p class="section-desc">Filter by domain or click any project card to view impact highlights and slide through its screenshots.</p>
                    </div>
                    <a href="{{ route('portfolio.pdf.download') }}" class="btn btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        Download Portfolio PDF
                    </a>
                </div>

                @if(!empty($projectCategories))
                    <div class="project-filters reveal" role="group" aria-label="Filter projects by category">
                        @foreach($projectCategories as $cat)
                            <button
                                type="button"
                                class="filter-btn {{ $loop->first ? 'active' : '' }}"
                                data-filter-category="{{ $cat['key'] }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                            >
                                {{ $cat['label'] }}
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="projects-grid">
                    @foreach($projects as $project)
                        @php
                            $cover = $project['cover'];
                            $slideCount = count($project['screenshots']);
                        @endphp
                        <button
                            type="button"
                            class="project-card reveal"
                            data-category="{{ $project['category'] ?? 'web' }}"
                            data-project-json="{{ json_encode($project, JSON_HEX_APOS | JSON_HEX_QUOT) }}"
                            aria-label="Open details for {{ $project['name'] }}"
                        >
                            <div class="project-shot">
                                @if($cover && $cover['has_image'])
                                    <img
                                        src="{{ $cover['url'] }}"
                                        alt="{{ $project['name'] }} screenshot"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                @else
                                    <div class="shot-placeholder">
                                        <div class="shot-window-bar">
                                            <div class="shot-dots" aria-hidden="true">
                                                <span></span><span></span><span></span>
                                            </div>
                                            <span class="shot-badge mono">Screenshot Coming Soon</span>
                                        </div>

                                        <div class="shot-center">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                            <span class="shot-center-title">{{ $cover['caption'] ?? $project['name'] }}</span>
                                            <span class="shot-center-sub">Click card to view project details &amp; gallery</span>
                                        </div>

                                        <div class="shot-footer mono">
                                            <span>{{ $project['category_label'] ?? $project['slug'] }}</span>
                                            <span>{{ $project['timeline'] }}</span>
                                        </div>
                                    </div>
                                @endif

                                <span class="shot-count-pill mono">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                    {{ $slideCount }} {{ $slideCount === 1 ? 'Slide' : 'Slides' }}
                                </span>
                            </div>

                            <div class="project-body">
                                <div class="project-meta-row">
                                    <span class="project-timeline mono">{{ $project['timeline'] }}</span>
                                    <span class="project-open-hint">
                                        View Details
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                    </span>
                                </div>
                                <h3 class="project-name">{{ $project['name'] }}</h3>
                                <p class="project-desc">{{ $project['short_desc'] }}</p>

                                @if(!empty($project['impact']))
                                    <div class="project-impact-row">
                                        @foreach($project['impact'] as $imp)
                                            <span class="impact-pill">{{ $imp }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="section">
            <div class="container">
                <div class="section-header reveal">
                    <div>
                        <span class="section-kicker">Contact</span>
                        <h2 class="section-title">Let's Connect</h2>
                        <p class="section-desc">Open to discussing career opportunities, engineering collaborations, or software projects.</p>
                    </div>
                </div>

                <div class="contact-grid">
                    <div class="contact-cards reveal">
                        <a href="mailto:{{ $profile['email'] }}" class="contact-item">
                            <div class="contact-item-left">
                                <div class="contact-icon">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                </div>
                                <div style="min-width: 0;">
                                    <span class="contact-label">Email</span>
                                    <span class="contact-value">{{ $profile['email'] }}</span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ $profile['email'] }}">Copy</button>
                        </a>

                        <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="contact-item">
                            <div class="contact-item-left">
                                <div class="contact-icon">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                                </div>
                                <div style="min-width: 0;">
                                    <span class="contact-label">LinkedIn</span>
                                    <span class="contact-value">linkedin.com/in/fernandicogeo</span>
                                </div>
                            </div>
                            <span class="btn btn-ghost btn-sm">Open</span>
                        </a>

                        <a href="{{ $profile['github'] }}" target="_blank" rel="noopener noreferrer" class="contact-item">
                            <div class="contact-item-left">
                                <div class="contact-icon">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.87 1.52 2.34 1.07 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.92 0-1.11.38-2 1.03-2.71-.1-.25-.45-1.29.1-2.64 0 0 .84-.27 2.75 1.02.79-.22 1.65-.33 2.5-.33.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.35.2 2.39.1 2.64.65.71 1.03 1.6 1.03 2.71 0 3.82-2.34 4.66-4.57 4.91.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2z"/></svg>
                                </div>
                                <div style="min-width: 0;">
                                    <span class="contact-label">GitHub</span>
                                    <span class="contact-value">github.com/fernandicogeo</span>
                                </div>
                            </div>
                            <span class="btn btn-ghost btn-sm">Open</span>
                        </a>

                        <a href="{{ $profile['instagram'] }}" target="_blank" rel="noopener noreferrer" class="contact-item">
                            <div class="contact-item-left">
                                <div class="contact-icon">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                </div>
                                <div style="min-width: 0;">
                                    <span class="contact-label">Instagram</span>
                                    <span class="contact-value">instagram.com/fernandicogeo_</span>
                                </div>
                            </div>
                            <span class="btn btn-ghost btn-sm">Open</span>
                        </a>
                    </div>

                    <div class="contact-cta-box reveal">
                        <div>
                            <span class="section-kicker" style="margin-bottom: 0.45rem;">Direct Contact</span>
                            <h3>Get in Touch Quickly</h3>
                            <p>Recruiters and hiring managers can reach me directly via WhatsApp, phone (<span class="mono">{{ $profile['phone'] }}</span>), or email for interviews and technical discussions.</p>
                        </div>

                        <div class="contact-cta-actions">
                            <a href="https://wa.me/{{ $profile['phone_international'] }}?text={{ urlencode('Hello Fernandico, I would like to connect regarding an opportunity or project.') }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                Contact via WhatsApp ({{ $profile['phone'] }})
                            </a>
                            <a href="tel:+{{ $profile['phone_international'] }}" class="btn btn-secondary">
                                Call {{ $profile['phone'] }}
                            </a>
                            <a href="mailto:{{ $profile['email'] }}" class="btn btn-ghost">
                                Send Email
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <span>&copy; {{ date('Y') }} {{ $profile['name'] }}. Built with Laravel.</span>
            <div class="footer-links">
                <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                <a href="{{ $profile['github'] }}" target="_blank" rel="noopener noreferrer">GitHub</a>
                <a href="{{ $profile['repository'] }}" target="_blank" rel="noopener noreferrer">Repository</a>
                <a href="{{ $profile['instagram'] }}" target="_blank" rel="noopener noreferrer">Instagram</a>
                <a href="{{ route('portfolio.cv.download') }}">Download CV</a>
                <a href="{{ route('portfolio.pdf.download') }}">Download Portfolio PDF</a>
            </div>
        </div>
    </footer>

    <!-- Project Detail Modal with Multi-Screenshot Carousel -->
    <div id="projectModal" class="project-modal" role="dialog" aria-modal="true" aria-labelledby="modalProjectTitle">
        <div class="project-modal-dialog">
            <div class="modal-header">
                <div>
                    <h3 id="modalProjectTitle" class="modal-title"></h3>
                    <p id="modalProjectSubtitle" class="modal-subtitle mono"></p>
                </div>
                <button id="modalCloseBtn" type="button" class="modal-close" aria-label="Close Project Details">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <div id="carouselStage" class="carousel-stage">
                <span id="carouselCounter" class="carousel-counter mono">1 / 1</span>
                <span id="carouselZoomHint" class="carousel-zoom-hint mono">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                    Click image for fullscreen
                </span>
                <div id="carouselTrack" class="carousel-track"></div>
                <button id="carouselPrev" type="button" class="carousel-btn carousel-prev" aria-label="Previous Screenshot">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <button id="carouselNext" type="button" class="carousel-btn carousel-next" aria-label="Next Screenshot">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>

            <div class="carousel-caption-bar">
                <span id="carouselCaption" class="carousel-caption"></span>
                <div id="carouselDots" class="carousel-dots"></div>
            </div>

            <div class="modal-body">
                <div id="modalProjectImpact" class="modal-impact-row"></div>
                <p id="modalProjectDesc" class="modal-desc"></p>
                <div id="modalProjectTech" class="pill-wrap"></div>
                <div id="modalProjectLinks" class="modal-links"></div>
            </div>
        </div>
    </div>

    <!-- Fullscreen Project Screenshot Lightbox -->
    <div id="imageFullscreen" class="image-fullscreen" role="dialog" aria-modal="true" aria-labelledby="fullscreenCaption">
        <div class="fullscreen-topbar">
            <div class="fullscreen-meta">
                <span id="fullscreenCounter" class="fullscreen-counter mono">1 / 1</span>
                <span id="fullscreenCaption" class="fullscreen-caption"></span>
            </div>
            <button id="fullscreenClose" type="button" class="fullscreen-close" aria-label="Close Fullscreen Image">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div id="fullscreenStage" class="fullscreen-stage">
            <img id="fullscreenImg" src="" alt="Fullscreen project screenshot" class="fullscreen-img">
            <button id="fullscreenPrev" type="button" class="carousel-btn carousel-prev" aria-label="Previous Fullscreen Screenshot">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <button id="fullscreenNext" type="button" class="carousel-btn carousel-next" aria-label="Next Fullscreen Screenshot">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>
    </div>

    <button id="backToTop" class="back-to-top" type="button" aria-label="Back to top" title="Back to top">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
    </button>

    <div id="copyToast" class="copy-toast" role="status" aria-live="polite"></div>

    <script src="{{ asset('js/portfolio.js') }}?v={{ filemtime(public_path('js/portfolio.js')) }}"></script>
</body>
</html>
