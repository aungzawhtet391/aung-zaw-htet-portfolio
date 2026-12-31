@php
    $isHome = request()->routeIs('home');
    $isResumePage = request()->routeIs('resume.show');
    $homePrefix = $isHome ? '' : route('home', absolute: false);
    $navLinks = [
        'about' => 'About',
        'skills' => 'Skills',
        'projects' => 'Projects',
        'journey' => 'Journey',
        'contact' => 'Contact',
    ];
@endphp

<header class="site-header" id="site-header">
    <div class="container nav-wrap">
        <a href="{{ $isHome ? '#top' : route('home', absolute: false) }}" class="brand" aria-label="{{ $portfolio['name'] }} — home">
            <span class="brand-mark" aria-hidden="true">{{ $portfolio['initials'] }}</span>
            <span class="brand-text">
                <strong>{{ $portfolio['name'] }}</strong>
                <small>{{ $portfolio['role'] }}</small>
            </span>
        </a>

        @if ($isHome)
            <nav class="desktop-nav" aria-label="Primary">
                @foreach ($navLinks as $id => $label)
                    <a href="#{{ $id }}" data-nav-link="{{ $id }}">{{ $label }}</a>
                @endforeach
            </nav>
        @endif

        <div class="nav-actions">
            @if ($isResumePage)
                <a href="{{ route('resume.download', absolute: false) }}" class="btn btn--primary btn--sm nav-resume-btn" data-download-cv>
                    <x-icon name="download" :size="17" />
                    <span>Download CV</span>
                </a>
            @else
                <a href="{{ route('resume.show', absolute: false) }}" class="btn btn--primary btn--sm nav-resume-btn" data-open-resume>
                    <x-icon name="file-text" :size="17" />
                    <span>View Resume</span>
                </a>
            @endif

            @if ($isHome)
                <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Open menu" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="menu-toggle-lines" aria-hidden="true"><span></span><span></span></span>
                </button>
            @endif
        </div>
    </div>
</header>

@if ($isHome)
    {{-- Kept outside the header so the header's backdrop blur does not become the containing block for this fixed menu. --}}
    <div class="mobile-menu" id="mobile-menu">
        <nav class="mobile-nav" aria-label="Mobile">
            @foreach ($navLinks as $id => $label)
                <a href="#{{ $id }}" data-mobile-link>
                    <span class="mobile-nav-index">0{{ $loop->iteration }}</span>
                    <span class="mobile-nav-label">{{ $label }}</span>
                    <x-icon name="arrow-up-right" :size="20" />
                </a>
            @endforeach
        </nav>
        <div class="mobile-menu-actions">
            <a href="{{ route('resume.show', absolute: false) }}" class="btn btn--primary btn--block" data-open-resume>
                <x-icon name="file-text" :size="18" />
                <span>View Resume</span>
            </a>
            <a href="{{ route('resume.download', absolute: false) }}" class="btn btn--ghost btn--block" data-download-cv>
                <x-icon name="download" :size="18" />
                <span>Download CV</span>
            </a>
            <a href="mailto:{{ $portfolio['email'] }}" class="mobile-email">
                <x-icon name="mail" :size="16" />
                {{ $portfolio['email'] }}
            </a>
        </div>
    </div>
@endif
