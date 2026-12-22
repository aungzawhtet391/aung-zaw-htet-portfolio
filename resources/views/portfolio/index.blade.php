@extends('layouts.app')

@php
    $filterCounts = ['All' => count($projects)];
    $projectTypes = [];
    foreach ($projects as $project) {
        $filterCounts[$project['type']] = ($filterCounts[$project['type']] ?? 0) + 1;
        $projectTypes[$project['type']] = true;
    }
    $filters = array_merge(['All'], array_keys($projectTypes));
@endphp

@section('content')
    {{-- ============================== HERO ============================== --}}
    <section class="hero" id="top" aria-labelledby="hero-title">
        <div class="hero-bg" aria-hidden="true">
            <div class="hero-grid"></div>
            <div class="hero-glow hero-glow--one"></div>
            <div class="hero-glow hero-glow--two"></div>
        </div>

        <div class="container hero-inner">
            <div class="hero-copy">
                <div class="hero-status" data-reveal>
                    <span class="status-dot"></span>
                    <span>{{ $portfolio['hero']['status'] }}</span>
                    <span class="status-divider"></span>
                    <span>{{ $portfolio['location_short'] }}</span>
                </div>

                <p class="hero-greeting" data-reveal style="--reveal-delay: 60ms">
                    <span class="greeting-line" aria-hidden="true"></span>
                    {{ $portfolio['hero']['greeting'] }}
                </p>

                <h1 class="hero-title" id="hero-title" data-reveal style="--reveal-delay: 120ms">
                    {{ $portfolio['hero']['title_top'] }}
                    <span class="hero-title-accent">{{ $portfolio['hero']['title_accent'] }}</span><br>
                    {{ $portfolio['hero']['title_rest'] }} <em>{{ $portfolio['hero']['title_em'] }}</em>
                </h1>

                <p class="hero-lead" data-reveal style="--reveal-delay: 180ms">
                    {{ $portfolio['hero']['description'] }}
                </p>

                <div class="hero-actions" data-reveal style="--reveal-delay: 240ms">
                    <button type="button" class="btn btn--primary btn--lg" data-open-resume>
                        <x-icon name="file-text" :size="19" />
                        <span>View Resume</span>
                        <span class="btn-arrow" aria-hidden="true"><x-icon name="arrow-up-right" :size="16" /></span>
                    </button>
                    <a href="{{ route('resume.download', absolute: false) }}" class="btn btn--ghost btn--lg" data-download-cv>
                        <x-icon name="download" :size="19" />
                        <span>Download CV</span>
                    </a>
                </div>

                <div class="hero-trust" data-reveal style="--reveal-delay: 300ms">
                    <div class="hero-trust-item">
                        <span class="hero-trust-icon"><x-icon name="graduation-cap" :size="19" /></span>
                        <span><small>Education</small><strong>UCS Pathein · Final year</strong></span>
                    </div>
                    <div class="hero-trust-item">
                        <span class="hero-trust-icon"><x-icon name="code" :size="19" /></span>
                        <span><small>Focus</small><strong>React.js · Node.js · Laravel · PHP</strong></span>
                    </div>
                </div>
            </div>

            <div class="hero-visual" data-reveal style="--reveal-delay: 180ms">
                <div class="hero-stage" id="hero-stage">
                    <div class="stage-glow" aria-hidden="true"></div>
                    <div class="stage-ring stage-ring--one" aria-hidden="true"></div>
                    <div class="stage-ring stage-ring--two" aria-hidden="true"></div>

                    <div class="id-card">
                        <div class="id-card-top">
                            <span class="id-brand">AZH<span>.</span></span>
                            <span class="id-badge"><i></i>Open to work</span>
                        </div>

                        <div class="id-monogram" aria-hidden="true">AZH</div>

                        <div class="id-card-info">
                            <span class="id-role">{{ $portfolio['role'] }}</span>
                            <p class="id-name">Aung Zaw Htet</p>
                            <div class="id-meta">
                                <span><x-icon name="graduation-cap" :size="13" /> UCS Pathein</span>
                                <span>Final year</span>
                            </div>
                        </div>

                        <div class="id-card-foot">
                            <span><x-icon name="map-pin" :size="13" /> {{ $portfolio['location_short'] }}</span>
                            <span class="id-barcode" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="code-window" aria-hidden="true">
                        <div class="code-top">
                            <span class="code-dots"><i></i><i></i><i></i></span>
                            <span class="code-file">developer.php</span>
                            <span class="code-lang">PHP 8.4</span>
                        </div>
                        <pre><code><span class="c-purple">&lt;?php</span>
<span class="c-blue">class</span> <span class="c-lime">AungZawHtet</span> {
  <span class="c-blue">public string</span> $role = <span class="c-orange">'Web Developer Intern'</span>;
  <span class="c-blue">public array</span> $stack = [<span class="c-orange">'React.js'</span>, <span class="c-orange">'Node.js'</span>, <span class="c-orange">'Laravel'</span>];
  <span class="c-blue">public string</span> $status = <span class="c-orange">'Open to internships'</span>;
}</code></pre>
                        <div class="code-foot">
                            <span class="code-pulse"></span>
                            Ready to build &amp; learn
                        </div>
                    </div>

                    <div class="orbit-badge" aria-hidden="true">
                        <svg viewBox="0 0 120 120">
                            <defs>
                                <path id="orbit-circle" d="M60,60 m-43,0 a43,43 0 1,1 86,0 a43,43 0 1,1 -86,0" />
                            </defs>
                            <text>
                                <textPath href="#orbit-circle" startOffset="0%">OPEN TO INTERNSHIP • LET'S BUILD • </textPath>
                            </text>
                        </svg>
                        <span class="orbit-center">✦</span>
                    </div>

                    <div class="tech-chip tech-chip--laravel"><i></i>Laravel</div>
                    <div class="tech-chip tech-chip--php"><i></i>PHP</div>
                    <div class="tech-chip tech-chip--js"><i></i>React.js</div>
                    <div class="tech-chip tech-chip--mysql"><i></i>Node.js</div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="hero-stats" data-reveal>
                @foreach ($portfolio['stats'] as $stat)
                    <div class="hero-stat">
                        <span class="hero-stat-value">{{ $stat['value'] }}</span>
                        <span class="hero-stat-label">{{ $stat['label'] }}</span>
                        <span class="hero-stat-note">{{ $stat['note'] }}</span>
                    </div>
                @endforeach
                <a href="#projects" class="hero-stat hero-stat--link">
                    <span class="hero-stat-link-title">See my work</span>
                    <span class="hero-stat-link-sub">Explore selected projects</span>
                    <span class="hero-stat-link-icon"><x-icon name="arrow-down" :size="18" /></span>
                </a>
            </div>
        </div>
    </section>

    {{-- ============================== TICKER ============================== --}}
    <div class="ticker" aria-hidden="true">
        <div class="ticker-track">
            @for ($i = 0; $i < 2; $i++)
                <div class="ticker-group">
                    @foreach ($portfolio['marquee'] as $item)
                        <span>{{ $item }}</span>
                        <i>✦</i>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    {{-- ============================== ABOUT ============================== --}}
    <section class="section about" id="about" aria-labelledby="about-title">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="section-label"><span class="section-index">01</span> About me</span>
                <span class="section-rule"></span>
                <span class="section-note">{{ $portfolio['location_short'] }} · UTC+6:30</span>
            </div>

            <div class="about-grid">
                <div class="about-main" data-reveal>
                    <h2 class="section-title" id="about-title">
                        {{ $portfolio['about']['heading'] }} <em>{{ $portfolio['about']['heading_em'] }}</em> {{ $portfolio['about']['heading_rest'] }}
                    </h2>
                    <p class="about-lead">{{ $portfolio['about']['lead'] }}</p>
                    <div class="about-text">
                        @foreach ($portfolio['about']['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    <a href="#contact" class="text-link text-link--lg">
                        Let’s work together
                        <x-icon name="arrow-down" :size="17" />
                    </a>
                </div>

                <aside class="about-side" data-reveal style="--reveal-delay: 120ms">
                    <div class="facts-card">
                        <div class="facts-card-head">
                            <span class="mono-label">Quick facts</span>
                            <span class="status-pill"><i></i>Open to work</span>
                        </div>
                        <dl class="facts-list">
                            @foreach ($portfolio['about']['facts'] as $fact)
                                <div class="fact-row">
                                    <dt>{{ $fact['label'] }}</dt>
                                    <dd>{{ $fact['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                        <div class="facts-card-foot">
                            <x-icon name="sparkles" :size="16" />
                            <span>Final-year student · Lifelong learner</span>
                        </div>
                    </div>
                </aside>
            </div>

            <div class="values-grid">
                @foreach ($portfolio['about']['values'] as $value)
                    <article class="value-card" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                        <span class="value-icon"><x-icon :name="$value['icon']" :size="22" /></span>
                        <div>
                            <h3>{{ $value['title'] }}</h3>
                            <p>{{ $value['text'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================== SKILLS ============================== --}}
    <section class="section skills" id="skills" aria-labelledby="skills-title">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="section-label"><span class="section-index">02</span> Skills &amp; toolbox</span>
                <span class="section-rule"></span>
                <span class="section-note">What I build with</span>
            </div>

            <div class="skills-intro" data-reveal>
                <h2 class="section-title" id="skills-title">Tools I use to <em>ship.</em></h2>
                <p>I pick practical tools that help me build reliable products — and I’m always adding new ones.</p>
            </div>

            <div class="skills-grid">
                @foreach ($portfolio['skill_groups'] as $group)
                    <article class="skill-card" data-reveal style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <div class="skill-card-top">
                            <span class="skill-icon"><x-icon :name="$group['icon']" :size="24" /></span>
                            <span class="skill-number">0{{ $loop->iteration }}</span>
                        </div>
                        <h3>{{ $group['title'] }}</h3>
                        <p>{{ $group['summary'] }}</p>
                        <ul class="skill-tags">
                            @foreach ($group['skills'] as $skill)
                                <li>{{ $skill }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>

            <div class="learning-strip" data-reveal>
                <span class="learning-dot" aria-hidden="true"></span>
                <span>{{ $portfolio['learning_now'] }}</span>
            </div>
        </div>
    </section>

    {{-- ============================== PROJECTS ============================== --}}
    <section class="section projects" id="projects" aria-labelledby="projects-title">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="section-label"><span class="section-index">03</span> Selected work</span>
                <span class="section-rule"></span>
                <span class="section-note">Built from scratch</span>
            </div>

            <div class="projects-intro">
                <div data-reveal>
                    <h2 class="section-title" id="projects-title">Projects I’ve <em>built.</em></h2>
                    <p>Real practice, real problems. Here are a few things I’ve designed, coded, and shipped from scratch.</p>
                </div>

                <div class="project-filters" role="group" aria-label="Filter projects by type" data-reveal>
                    @foreach ($filters as $filter)
                        <button
                            type="button"
                            class="filter-btn {{ $loop->first ? 'is-active' : '' }}"
                            data-filter="{{ $filter }}"
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                        >
                            {{ $filter }}
                            <span>{{ $filterCounts[$filter] ?? 0 }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <p class="sr-only" role="status" aria-live="polite" id="project-filter-status">Showing all {{ count($projects) }} projects.</p>

            <div class="projects-grid" id="projects-grid">
                @foreach ($projects as $project)
                    <article
                        class="project-card {{ $project['featured'] ? 'is-wide' : '' }}"
                        data-category="{{ $project['type'] }}"
                        data-project-card
                        style="--accent: {{ $project['accent'] }}; --reveal-delay: {{ ($loop->index % 2) * 90 }}ms"
                        data-reveal
                    >
                        <div class="project-visual" aria-hidden="true">
                            <div class="project-visual-glow"></div>
                            @include('partials.project-preview', ['project' => $project])
                        </div>

                        <div class="project-body">
                            <div class="project-meta">
                                <span class="project-type">{{ $project['type'] }}</span>
                                <span class="project-tag">{{ $project['tag'] }}</span>
                                @if (! empty($project['year']))
                                    <span class="project-year">{{ $project['year'] }}</span>
                                @endif
                            </div>

                            <h3 class="project-title">{{ $project['title'] }}</h3>
                            <p class="project-summary">{{ $project['summary'] }}</p>

                            <ul class="project-tech">
                                @foreach ($project['tech'] as $tech)
                                    <li>{{ $tech }}</li>
                                @endforeach
                            </ul>

                            <div class="project-actions">
                                <button type="button" class="project-link" data-project-open="{{ $project['slug'] }}">
                                    View case study
                                    <span class="project-link-icon"><x-icon name="arrow-up-right" :size="16" /></span>
                                </button>

                                @if ($project['demo_url'] || $project['repo_url'])
                                    <div class="project-external">
                                        @if ($project['demo_url'])
                                            <a href="{{ $project['demo_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $project['title'] }} live demo">
                                                <x-icon name="external-link" :size="16" />
                                            </a>
                                        @endif
                                        @if ($project['repo_url'])
                                            <a href="{{ $project['repo_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $project['title'] }} source code">
                                                <x-icon name="github" :size="16" />
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="projects-foot" data-reveal>
                <p><span class="mono-label">More on the way</span> I’m always building and learning. Want to see the code or talk about a project?</p>
                <a href="#contact" class="text-link">Let’s connect <x-icon name="arrow-up-right" :size="16" /></a>
            </div>
        </div>
    </section>

    {{-- ============================== JOURNEY ============================== --}}
    <section class="section journey" id="journey" aria-labelledby="journey-title">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="section-label"><span class="section-index">04</span> Education &amp; journey</span>
                <span class="section-rule"></span>
                <span class="section-note">Learning in public</span>
            </div>

            <div class="journey-grid">
                <div class="journey-intro" data-reveal>
                    <h2 class="section-title" id="journey-title">Still learning.<br><em>Always building.</em></h2>
                    <p>I don’t have years of job titles yet — I have curiosity, momentum, and projects that show I can learn fast and finish what I start.</p>

                    <div class="journey-card">
                        <span class="journey-card-icon"><x-icon name="graduation-cap" :size="22" /></span>
                        <div>
                            <small>Currently</small>
                            <strong>Final-year B.Sc. Computer Science</strong>
                            <span>University of Computer Studies, Pathein</span>
                        </div>
                    </div>

                    <button type="button" class="btn btn--ghost" data-open-resume>
                        <x-icon name="file-text" :size="18" />
                        <span>View full resume</span>
                    </button>
                </div>

                <ol class="timeline">
                    @foreach ($portfolio['journey'] as $item)
                        <li class="timeline-item" data-reveal style="--reveal-delay: {{ $loop->index * 70 }}ms">
                            <div class="timeline-rail" aria-hidden="true"><span class="timeline-dot"></span></div>
                            <div class="timeline-content">
                                <div class="timeline-meta">
                                    <span class="timeline-period">{{ $item['period'] }}</span>
                                    <span class="timeline-type">{{ $item['type'] }}</span>
                                </div>
                                <h3>{{ $item['title'] }}</h3>
                                <p class="timeline-org">{{ $item['org'] }}</p>
                                <p class="timeline-text">{{ $item['text'] }}</p>
                                <ul class="timeline-tags">
                                    @foreach ($item['tags'] as $tag)
                                        <li>{{ $tag }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ============================== CONTACT ============================== --}}
    <section class="section contact" id="contact" aria-labelledby="contact-title">
        <div class="container">
            <div class="contact-card" data-reveal>
                <div class="contact-copy">
                    <span class="section-label section-label--dark"><span class="section-index">05</span> Let’s connect</span>
                    <h2 class="section-title" id="contact-title">Have an opportunity?<br>Let’s <em>talk.</em></h2>
                    <p>I’m looking for an internship where I can learn, contribute, and build real things. If you think I’d be a good fit for your team, I’d love to hear from you.</p>

                    <div class="contact-actions">
                        <a href="mailto:{{ $portfolio['email'] }}" class="btn btn--dark btn--lg">
                            <x-icon name="mail" :size="19" />
                            <span>Email me</span>
                        </a>
                        <button type="button" class="btn btn--outline-dark btn--lg" data-copy-email="{{ $portfolio['email'] }}">
                            <x-icon name="copy" :size="18" />
                            <span data-copy-label>Copy email</span>
                        </button>
                    </div>
                    <p class="copy-feedback" role="status" aria-live="polite" data-copy-feedback></p>
                </div>

                <div class="contact-side">
                    <div class="contact-row">
                        <span class="contact-row-icon"><x-icon name="map-pin" :size="18" /></span>
                        <span><small>Based in</small><strong>{{ $portfolio['location'] }}</strong></span>
                    </div>
                    <div class="contact-row">
                        <span class="contact-row-icon"><x-icon name="graduation-cap" :size="18" /></span>
                        <span><small>Education</small><strong>{{ $portfolio['education']['school_short'] }} · {{ $portfolio['education']['status'] }}</strong></span>
                    </div>
                    <div class="contact-row">
                        <span class="contact-row-icon"><x-icon name="briefcase" :size="18" /></span>
                        <span><small>Looking for</small><strong>Web developer internship</strong></span>
                    </div>
                    <div class="contact-row">
                        <span class="contact-row-icon"><x-icon name="mail" :size="18" /></span>
                        <span><small>Email</small><strong>{{ $portfolio['email'] }}</strong></span>
                    </div>
                    <div class="contact-row">
                        <span class="contact-row-icon"><x-icon name="phone" :size="18" /></span>
                        <span><small>Phone</small><strong>{{ $portfolio['phone'] }}</strong></span>
                    </div>

                    <a href="{{ route('resume.download', absolute: false) }}" class="contact-cv-link" data-download-cv>
                        <span><x-icon name="download" :size="18" /> Download my CV</span>
                        <x-icon name="arrow-up-right" :size="18" />
                    </a>
                </div>

                <span class="contact-star" aria-hidden="true">✦</span>
            </div>
        </div>
    </section>
@endsection

@push('modals')
    @include('partials.project-modal')
@endpush

@push('scripts')
    <script type="application/json" id="projects-data">@json($projects, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>
@endpush
