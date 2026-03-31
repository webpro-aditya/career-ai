<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <meta name="title" content="@yield('meta_title')">
    <meta name="description" content="@yield('meta_description')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/frontend.css') }}">
    @yield('styles')
</head>

<body>

    @include('layouts.header')
    @yield('content')
    @include('layouts.footer')

    <script>
        // Theme toggle
        (function() {
            const t = document.querySelector('[data-theme-toggle]');
            const r = document.documentElement;
            let d = r.getAttribute('data-theme') || (matchMedia('(prefers-color-scheme:dark)').matches ? 'dark' : 'light');
            r.setAttribute('data-theme', d);
            const sunSvg = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>';
            const moonSvg = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
            if (t) {
                t.innerHTML = d === 'dark' ? sunSvg : moonSvg;
                t.addEventListener('click', () => {
                    d = d === 'dark' ? 'light' : 'dark';
                    r.setAttribute('data-theme', d);
                    t.setAttribute('aria-label', 'Switch to ' + (d === 'dark' ? 'light' : 'dark') + ' mode');
                    t.innerHTML = d === 'dark' ? sunSvg : moonSvg;
                });
            }
        })();

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                const target = document.querySelector(a.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Animate score bars on load
        window.addEventListener('load', () => {
            const bars = document.querySelectorAll('.score-bar-fill');
            bars.forEach(bar => {
                const w = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = w;
                }, 500);
            });
        });
    </script>
    @yield('scripts')
</body>

</html>