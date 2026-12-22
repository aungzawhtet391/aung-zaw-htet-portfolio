<article class="resume-paper">
    <header class="resume-head">
        <div class="resume-head-left">
            @php($resumePhoto = \App\Support\ResumePhoto::url())
            @if ($resumePhoto)
                <div class="resume-photo">
                    <img src="{{ $resumePhoto }}" alt="Portrait of {{ $resumeProfile['name'] }}">
                </div>
            @else
                <div class="resume-photo resume-photo--empty" aria-hidden="true">
                    <span>No photo</span>
                </div>
            @endif
            <div class="resume-head-main">
                <span class="resume-eyebrow">Curriculum Vitae</span>
                <h1>{{ $resumeProfile['name'] }}</h1>
                <p class="resume-role">{{ $resumeProfile['role'] }}</p>
            </div>
        </div>
        <ul class="resume-contact">
            <li>
                <x-icon name="mail" :size="15" />
                <a href="mailto:{{ $resumeProfile['email'] }}">{{ $resumeProfile['email'] }}</a>
            </li>
            <li>
                <x-icon name="phone" :size="15" />
                <a href="tel:{{ $resumeProfile['phone'] }}">{{ $resumeProfile['phone'] }}</a>
            </li>
            <li>
                <x-icon name="map-pin" :size="15" />
                <span>{{ $resumeProfile['location'] }}</span>
            </li>
            <li>
                <x-icon name="graduation-cap" :size="15" />
                <span>{{ $resumeProfile['education']['school_short'] }} · {{ $resumeProfile['education']['status'] }}</span>
            </li>
        </ul>
    </header>

    <div class="resume-rule" aria-hidden="true"></div>

    <div class="resume-body">
        <div class="resume-main">
            <section class="resume-section">
                <h2>Profile</h2>
                <p>{{ $resumeProfile['resume']['summary'] }}</p>
            </section>

            <section class="resume-section">
                <h2>Selected projects</h2>
                <div class="resume-projects">
                    @foreach ($resumeProjects as $project)
                        <article class="resume-project">
                            <div class="resume-project-head">
                                <h3>{{ $project['title'] }}</h3>
                                <span>{{ $project['type'] }}@if (! empty($project['year'])) · {{ $project['year'] }}@endif</span>
                            </div>
                            <p>{{ $project['summary'] }}</p>
                            <p class="resume-tech"><strong>Tech:</strong> {{ implode(' · ', $project['tech']) }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="resume-section">
                <h2>Education</h2>
                <div class="resume-edu">
                    <div class="resume-edu-head">
                        <h3>{{ $resumeProfile['education']['degree'] }}</h3>
                        <span>{{ $resumeProfile['education']['status'] }}</span>
                    </div>
                    <p class="resume-edu-school">{{ $resumeProfile['education']['school'] }}</p>
                    <p class="resume-course">
                        <strong>Relevant coursework:</strong> {{ implode(', ', $resumeProfile['resume']['coursework']) }}
                    </p>
                </div>
            </section>
        </div>

        <aside class="resume-side">
            <section class="resume-section">
                <h2>Technical skills</h2>
                @foreach ($resumeProfile['skill_groups'] as $group)
                    <div class="resume-skill-group">
                        <h3>{{ $group['title'] }}</h3>
                        <p>{{ implode(', ', $group['skills']) }}</p>
                    </div>
                @endforeach
            </section>

            <section class="resume-section">
                <h2>Strengths</h2>
                <ul class="resume-list">
                    @foreach ($resumeProfile['resume']['strengths'] as $strength)
                        <li>{{ $strength }}</li>
                    @endforeach
                </ul>
            </section>

            <section class="resume-section">
                <h2>Languages</h2>
                <ul class="resume-list">
                    @foreach ($resumeProfile['resume']['languages'] as $language)
                        <li><strong>{{ $language['name'] }}</strong> — {{ $language['level'] }}</li>
                    @endforeach
                </ul>
            </section>

            <section class="resume-section">
                <h2>Availability</h2>
                <p>{{ $resumeProfile['resume']['availability'] }}</p>
            </section>
        </aside>
    </div>

    <footer class="resume-foot">
        <span>{{ $resumeProfile['name'] }} · {{ $resumeProfile['role'] }}</span>
        <span>References available on request</span>
    </footer>
</article>
