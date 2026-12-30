<!DOCTYPE html>
<html lang="id" data-theme="cipetir-theme">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- SEO --}}
    <title>@yield('title', 'Portal Spasial & Virtual Tour 360° Desa Cipetir — Kabupaten Sukabumi')</title>
    <meta name="description" content="@yield('meta_description', 'Portal Spasial WebGIS dan Virtual Tour 360° interaktif Desa Cipetir, Kecamatan Kadudampit, Kabupaten Sukabumi, Jawa Barat.')">
    <meta name="keywords" content="desa cipetir, kadudampit, sukabumi, virtual tour 360, webgis desa, peta desa cipetir">
    <meta name="author" content="Pemerintah Desa Cipetir">
    <meta name="robots" content="@yield('robots', 'index, follow')">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('og_title', 'Portal Spasial & Virtual Tour 360° Desa Cipetir')">
    <meta property="og:description" content="@yield('meta_description', 'Jelajah panorama interaktif 360° dan Peta WebGIS Desa Cipetir, Kec. Kadudampit, Kab. Sukabumi.')">
    <meta property="og:url" content="{{ url()->current() }}">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @endif

    {{-- Canonical --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Extra Head --}}
    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-[#f8fafc] text-[#111827] font-sans antialiased selection:bg-[#EAB308] selection:text-[#111827]">

    {{-- ============================================================
         MAIN NAVBAR — Minimalis Terpadu
         Floating overlay on '/' (logo disembunyikan & pointer-events-none agar tidak menabrak sidebar Marzipano),
         solid Deep Green dengan brand lengkap pada '/webgis'
         ============================================================ --}}
    <header class="{{ request()->routeIs('home') ? 'fixed top-0 inset-x-0 z-40 pointer-events-none' : 'sticky top-0 z-40 bg-[#064E3B] shadow-md border-b border-[#04392b]' }} text-white transition-all duration-300"
            @if(request()->routeIs('home'))
                :class="tourStarted ? 'bg-transparent' : (scrolled ? 'bg-[#064E3B]/95 backdrop-blur-md shadow-md border-b border-[#04392b]' : 'bg-gradient-to-b from-[#111827]/80 via-[#064E3B]/40 to-transparent')"
                x-on:scroll.window="scrolled = window.scrollY > 60"
            @endif
            id="main-navbar"
            x-data="{ mobileOpen: false, tourStarted: false, scrolled: false }"
            @virtual-tour-started.window="tourStarted = $event.detail.started">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between {{ request()->routeIs('home') ? 'pointer-events-none' : '' }}">
            {{-- Kiri: Logo Kotak Emas DC + DESA CIPETIR / Kabupaten Sukabumi (tampil di awal & /webgis, hilang saat klik Mulai Virtual Tour) --}}
            <a href="{{ route('home') }}"
               class="flex items-center gap-3 group pointer-events-auto"
               id="nav-brand"
               @if(request()->routeIs('home'))
                   x-show="!tourStarted"
                   x-transition:enter="transition ease-out duration-250"
                   x-transition:enter-start="opacity-0 -translate-x-2"
                   x-transition:enter-end="opacity-100 translate-x-0"
                   x-transition:leave="transition ease-in duration-200"
                   x-transition:leave-start="opacity-100 translate-x-0"
                   x-transition:leave-end="opacity-0 -translate-x-2"
               @endif>
                <div class="w-10 h-10 rounded-xl bg-[#EAB308] flex items-center justify-center shadow-md group-hover:scale-105 transition-transform flex-shrink-0">
                    <span class="font-extrabold text-[#111827] text-base tracking-wider">DC</span>
                </div>
                <div>
                    <span class="font-bold text-base sm:text-lg text-white leading-tight block tracking-wide">DESA CIPETIR</span>
                    <span class="block text-xs font-medium text-[#FACC15] leading-tight">Kabupaten Sukabumi</span>
                </div>
            </a>

            {{-- Kanan: Hanya 2 Menu Navigasi Utama (tetap di pojok kanan atas dengan ml-auto) --}}
            <div class="hidden sm:flex items-center gap-2 ml-auto pointer-events-auto">
                <a href="{{ route('home') }}"
                   class="px-4 py-2 rounded-full text-sm transition-all duration-200 inline-flex items-center gap-2 {{ request()->routeIs('home') ? 'text-[#EAB308] font-bold bg-[#111827]/70 backdrop-blur-md border border-[#EAB308]/50 shadow-md' : 'text-white/90 font-medium hover:text-[#EAB308] hover:bg-white/10' }}">
                    <span>Virtual Tour 360°</span>
                </a>

                <a href="{{ route('webgis') }}"
                   class="px-4 py-2 rounded-full text-sm transition-all duration-200 inline-flex items-center gap-2 {{ request()->routeIs('webgis') ? 'text-[#EAB308] font-bold bg-white/10 backdrop-blur-sm border border-[#EAB308]/40 shadow-sm' : 'text-white/90 font-medium hover:text-[#EAB308] hover:bg-white/10 bg-[#111827]/50 backdrop-blur-md border border-white/15 sm:border-transparent sm:bg-transparent' }}">
                    <span>Peta WebGIS</span>
                </a>
            </div>

            {{-- Mobile Hamburger (tetap di pojok kanan atas dengan ml-auto) --}}
            <button class="btn btn-ghost btn-circle btn-sm text-white sm:hidden ml-auto pointer-events-auto bg-[#111827]/50 backdrop-blur-sm"
                    @click="mobileOpen = !mobileOpen"
                    aria-label="Menu navigasi"
                    id="mobile-menu-toggle">
                <svg x-show="!mobileOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </nav>

        {{-- Mobile Menu Dropdown --}}
        <div class="sm:hidden pointer-events-auto bg-[#064E3B]/95 backdrop-blur-md border-t border-white/10 overflow-hidden"
             x-show="mobileOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             x-cloak
             id="mobile-menu">
            <div class="px-4 py-3 space-y-1.5 text-sm font-medium">
                <a href="{{ route('home') }}"
                   class="block px-3.5 py-2.5 rounded-lg {{ request()->routeIs('home') ? 'bg-[#EAB308] text-[#111827] font-bold' : 'text-white/90 hover:bg-white/10' }}">
                    Virtual Tour 360°
                </a>
                <a href="{{ route('webgis') }}"
                   class="block px-3.5 py-2.5 rounded-lg {{ request()->routeIs('webgis') ? 'bg-[#EAB308] text-[#111827] font-bold' : 'text-white/90 hover:bg-white/10' }}">
                    Peta WebGIS
                </a>
            </div>
        </div>
    </header>

    {{-- ============================================================
         MAIN CONTENT
         ============================================================ --}}
    <main class="flex-1 flex flex-col" id="main-content">
        @yield('content')
    </main>

    {{-- ============================================================
         FOOTER — Resmi Desa Cipetir (Disembunyikan di Fullscreen Home)
         ============================================================ --}}
    @unless(View::hasSection('hide_footer'))
        <footer class="bg-[#111827] text-white mt-auto border-t-4 border-[#EAB308]" id="main-footer">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    {{-- Kolom 1: Profil Desa --}}
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#EAB308] flex items-center justify-center font-extrabold text-[#111827]">
                                DC
                            </div>
                            <div>
                                <h4 class="font-bold text-base text-white">PEMERINTAH DESA CIPETIR</h4>
                                <p class="text-xs text-[#FACC15]">Kec. Kadudampit, Kab. Sukabumi</p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            Portal Spasial WebGIS & Virtual Tour 360° Resmi Desa Cipetir (Kode Wilayah: 3202190008). Eksplorasi wilayah, fasilitas publik, dan panorama 360° lereng Gunung Gede Pangrango.
                        </p>
                    </div>

                    {{-- Kolom 2: Fitur Portal --}}
                    <div>
                        <h5 class="text-sm font-semibold uppercase tracking-wider text-[#EAB308] mb-3">Eksplorasi Digital</h5>
                        <ul class="space-y-2 text-xs text-gray-300">
                            <li><a href="{{ route('home') }}" class="hover:text-[#FACC15] transition-colors">Virtual Tour 360° Interaktif</a></li>
                            <li><a href="{{ route('webgis') }}" class="hover:text-[#FACC15] transition-colors">Peta WebGIS & Direktori Fasilitas</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 3: Alamat Kantor Desa --}}
                    <div>
                        <h5 class="text-sm font-semibold uppercase tracking-wider text-[#EAB308] mb-3">Kantor Desa Cipetir</h5>
                        <div class="space-y-2 text-xs text-gray-300">
                            <p>Jl. Cagak Renged Padangenyang Rt. 13/04, Desa Cipetir, Kec. Kadudampit, Kab. Sukabumi, Jawa Barat</p>
                            <p class="text-gray-400">Senin – Jumat, 08.00 – 16.00 WIB</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
                    <p>&copy; {{ date('Y') }} Pemerintah Desa Cipetir. Hak Cipta Dilindungi.</p>
                    <a href="{{ route('admin.login') }}" class="text-gray-400 hover:text-[#EAB308] transition-colors">
                        Login Administrator
                    </a>
                </div>
            </div>
        </footer>
    @endunless

    {{-- Extra Scripts --}}
    @stack('scripts')
</body>
</html>
