<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>document.documentElement.classList.add('js');</script>

    <title>@yield('title', $portfolio['seo']['title'])</title>
    <meta name="description" content="@yield('description', $portfolio['seo']['description'])">
    <meta name="author" content="{{ $portfolio['name'] }}">
    <meta name="theme-color" content="#0a0c0b">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $portfolio['name'] }}">
    <meta property="og:title" content="@yield('title', $portfolio['seo']['title'])">
    <meta property="og:description" content="@yield('description', $portfolio['seo']['description'])">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $portfolio['seo']['title'])">
    <meta name="twitter:description" content="@yield('description', $portfolio['seo']['description'])">

    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preload" href="/fonts/bricolage-grotesque-normal-400_800.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/manrope-normal-400.woff2" as="font" type="font/woff2" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $portfolio['name'],
            'jobTitle' => $portfolio['role'],
            'email' => 'mailto:'.$portfolio['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Yangon',
                'addressRegion' => 'Yangon',
                'addressCountry' => 'MM',
            ],
            'alumniOf' => [
                '@type' => 'CollegeOrUniversity',
                'name' => $portfolio['education']['school'],
            ],
            'knowsAbout' => ['React.js', 'Node.js', 'Laravel', 'PHP', 'JavaScript', 'MySQL', 'Web Development'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
</head>
<body class="{{ request()->routeIs('resume.show') ? 'page-resume' : 'page-home' }}">
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="scroll-progress" id="scroll-progress" aria-hidden="true"></div>

    @include('partials.nav')

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer')

    @unless (request()->routeIs('resume.show'))
        @include('partials.resume-modal')
    @endunless

    @stack('modals')
    @stack('scripts')
</body>
</html>
