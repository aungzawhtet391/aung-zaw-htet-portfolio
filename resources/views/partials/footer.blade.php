@php
    $isHome = request()->routeIs('home');
    $isResumePage = request()->routeIs('resume.show');
    $homePrefix = $isHome ? '' : route('home', absolute: false);
@endphp

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="{{ $isHome ? '#top' : route('home', absolute: false) }}" class="brand brand--footer" aria-label="{{ $portfolio['name'] }} — home">
                <span class="brand-mark" aria-hidden="true">{{ $portfolio['initials'] }}<i>.</i></span>
                <span class="brand-text">
                    <strong>{{ $portfolio['name'] }}</strong>
                    <small>{{ $portfolio['role'] }}</small>
                </span>
            </a>
            <p>Final-year Computer Science student at UCS Pathein, building thoughtful web products from {{ $portfolio['location_short'] }}. Open to internship opportunities.</p>
            <div class="footer-socials">
                <a href="mailto:{{ $portfolio['email'] }}" class="social-link" aria-label="Email {{ $portfolio['name'] }}">
                    <x-icon name="mail" :size="18" />
                </a>
                @foreach ($portfolio['socials'] as $label => $url)
                    @if ($url)
                        <a href="{{ $url }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}">
                            <x-icon :name="strtolower($label)" :size="18" />
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="footer-col">
            <h3>Explore</h3>
            <ul>
                <li><a href="{{ $homePrefix }}#about">About me</a></li>
                <li><a href="{{ $homePrefix }}#skills">Skills</a></li>
                <li><a href="{{ $homePrefix }}#projects">Projects</a></li>
                <li><a href="{{ $homePrefix }}#journey">Education &amp; journey</a></li>
                <li><a href="{{ $homePrefix }}#contact">Contact</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Resume</h3>
            <ul>
                @if ($isResumePage)
                    <li><a href="{{ route('resume.show', absolute: false) }}">Resume page</a></li>
                @else
                    <li><a href="{{ route('resume.show', absolute: false) }}" data-open-resume>View resume</a></li>
                @endif
                <li><a href="{{ route('resume.download', absolute: false) }}" data-download-cv>Download CV (PDF)</a></li>
                <li><a href="mailto:{{ $portfolio['email'] }}">Email me</a></li>
            </ul>
            <p class="footer-location">
                <x-icon name="map-pin" :size="15" />
                {{ $portfolio['location_short'] }}
            </p>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>&copy; {{ date('Y') }} {{ $portfolio['name'] }}. Built with Laravel and care in {{ $portfolio['location_short'] }}.</p>
        <a href="{{ $isHome ? '#top' : route('home', absolute: false) }}" class="back-to-top">
            Back to top
            <x-icon name="arrow-up" :size="16" />
        </a>
    </div>
</footer>
