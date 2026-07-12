<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUDIO | Modern Grooming</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Syne:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    {{-- app.js must load before Alpine's CDN script: both execute as "deferred" in
         document order, and app.js registers Alpine.data('bookingForm', ...) on the
         alpine:init event, which Alpine fires as soon as it starts up. If Alpine's
         script ran first, it could start before that registration exists. --}}
    @vite(['resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Syne', 'sans-serif'],
                    },
                    colors: {
                        base: {
                            black: '#0a0a0a',
                            white: '#ffffff',
                            paper: '#f7f5f2',
                            gray: '#f4f4f5',
                            darkGray: '#27272a',
                            line: '#e5e2dc'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f5f2;
            color: #0a0a0a;
            position: relative;
        }

        h1,
        h2,
        h3,
        .font-display {
            font-family: 'Syne', sans-serif;
            letter-spacing: -0.02em;
        }

        /* Subtle paper grain so flat monochrome sections read as designed, not templated */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            opacity: 0.035;
            mix-blend-mode: multiply;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        .marquee-container {
            overflow: hidden;
            white-space: nowrap;
            width: 100vw;
            background: #0a0a0a;
            color: #fff;
            padding: 0.75rem 0;
        }

        .marquee-content {
            display: inline-block;
            animation: marquee 20s linear infinite;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .marquee-container:hover .marquee-content {
            animation-play-state: paused;
        }

        @keyframes marquee {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .marquee-content {
                animation: none;
            }
        }

        .hover-invert {
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .hover-invert:hover {
            background-color: #0a0a0a;
            color: #ffffff;
        }

        /* Elements entrance-animated by resources/js/app.js (framer-motion).
           Hidden by default to avoid a flash before the animation runs;
           noscript guarantees visibility without JS. */
        [data-hero-anim],
        [data-reveal] {
            opacity: 0;
        }

        /* Fixed curtain used for the between-page transition in app.js */
        #page-curtain {
            position: fixed;
            inset: 0;
            z-index: 200;
            background: #0a0a0a;
            transform: translateY(0%);
            pointer-events: none;
        }

        select.select-plain {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none' stroke='%230a0a0a' stroke-width='2'%3E%3Cpath d='M5 8l5 5 5-5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right center;
            background-size: 1.1rem;
        }

        :focus-visible {
            outline: 2px solid #0a0a0a;
            outline-offset: 3px;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
    <noscript>
        <style>
            [data-hero-anim],
            [data-reveal] {
                opacity: 1 !important;
            }

            #page-curtain {
                display: none !important;
            }
        </style>
    </noscript>
</head>

<body class="antialiased min-h-screen flex flex-col selection:bg-base-black selection:text-white">
    <div id="page-curtain" aria-hidden="true"></div>

    <!-- Marquee -->
    <div class="marquee-container border-b border-base-black">
        <div class="marquee-content">
            STUDIO GROOMING — WAJIB RESERVASI — BUKA SELASA S/D MINGGU — EST. 2026 — STUDIO GROOMING — WAJIB RESERVASI —
            BUKA SELASA S/D MINGGU — EST. 2026 —
        </div>
    </div>

    <!-- Minimal Nav -->
    <nav x-data="{ mobileMenuOpen: false }" class="bg-base-paper/90 backdrop-blur border-b border-base-black sticky top-0 z-50">
        <div class="px-6 py-6 flex justify-between items-center w-full">
            <a href="/" class="text-3xl font-display font-bold tracking-tighter hover:opacity-70 transition">STUDIO.</a>
            <div class="hidden md:flex items-center space-x-12 text-sm uppercase tracking-widest font-medium">
                <a href="{{ route('home') }}" class="relative pb-1 transition hover:opacity-60 {{ request()->routeIs('home') ? 'border-b-2 border-base-black' : '' }}">Beranda</a>
                <a href="{{ route('about') }}" class="relative pb-1 transition hover:opacity-60 {{ request()->routeIs('about') ? 'border-b-2 border-base-black' : '' }}">Tentang</a>
                <a href="{{ route('services') }}" class="relative pb-1 transition hover:opacity-60 {{ request()->routeIs('services') ? 'border-b-2 border-base-black' : '' }}">Layanan</a>
                <a href="{{ route('contact') }}" class="relative pb-1 transition hover:opacity-60 {{ request()->routeIs('contact') ? 'border-b-2 border-base-black' : '' }}">Kontak</a>
            </div>
            <div class="flex items-center gap-4">
                <a data-magnetic href="{{ route('book.create') }}"
                    class="hidden sm:inline-block text-sm uppercase tracking-widest font-bold border border-base-black px-6 py-3 hover-invert">Reservasi</a>
                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen"
                    aria-controls="mobile-menu-panel"
                    aria-label="Buka menu navigasi"
                    class="md:hidden relative z-20 w-11 h-11 flex items-center justify-center border border-base-black cursor-pointer">
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 6h16" />
                        <path d="M4 12h16" />
                        <path d="M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6L6 18" />
                        <path d="M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile menu panel -->
        <div
            id="mobile-menu-panel"
            x-show="mobileMenuOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden border-t border-base-black bg-base-paper px-6 py-8">
            <ul class="flex flex-col gap-6 text-base uppercase tracking-widest font-medium">
                <li><a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="{{ request()->routeIs('home') ? 'font-bold' : '' }}">Beranda</a></li>
                <li><a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="{{ request()->routeIs('about') ? 'font-bold' : '' }}">Tentang</a></li>
                <li><a href="{{ route('services') }}" @click="mobileMenuOpen = false" class="{{ request()->routeIs('services') ? 'font-bold' : '' }}">Layanan</a></li>
                <li><a href="{{ route('contact') }}" @click="mobileMenuOpen = false" class="{{ request()->routeIs('contact') ? 'font-bold' : '' }}">Kontak</a></li>
            </ul>
            <a href="{{ route('book.create') }}" @click="mobileMenuOpen = false"
                class="sm:hidden mt-8 block text-center text-sm uppercase tracking-widest font-bold border border-base-black px-6 py-4 hover-invert">Reservasi</a>
        </div>
    </nav>

    <main class="flex-grow w-full relative z-[2]">
        @yield('content')
    </main>

    <footer class="bg-base-black text-white pt-24 pb-12 px-6 border-t border-base-black">
        <div class="w-full flex flex-col md:flex-row justify-between items-end">
            <div class="mb-12 md:mb-0">
                <h2 class="text-6xl md:text-[8rem] font-display font-bold leading-none tracking-tighter">STUDIO.</h2>
            </div>
            <div class="flex space-x-12 text-sm uppercase tracking-widest text-gray-400">
                <div class="flex flex-col space-y-2">
                    <span class="text-white mb-2">Lokasi</span>
                    <span>Jl. Jamrud 2 No. 19 PPS</span>
                    <span>Gresik, Jawa Timur</span>
                </div>
                <div class="flex flex-col space-y-2">
                    <span class="text-white mb-2">Sosial</span>
                    <a href="#" class="hover:text-white transition">Instagram</a>
                    <a href="#" class="hover:text-white transition">Twitter</a>
                </div>
            </div>
        </div>
        <div
            class="mt-24 pt-6 border-t border-gray-800 flex justify-between text-xs uppercase tracking-widest text-gray-500">
            <span>&copy; {{ date('Y') }} STUDIO GROOMING.</span>
            <span>HAK CIPTA DILINDUNGI.</span>
        </div>
    </footer>
</body>

</html>
