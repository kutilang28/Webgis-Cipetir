<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="cipetir-theme">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') — {{ config('app.name', 'Portal Desa Cipetir') }}</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">

<div class="drawer lg:drawer-open">
    <input id="admin-drawer" type="checkbox" class="drawer-toggle"/>

    <div class="drawer-content flex flex-col h-screen overflow-y-auto">
        {{-- Navbar --}}
        <div class="navbar bg-base-100 border-b border-base-300 sticky top-0 z-30 shadow-sm">
            {{-- Hamburger for mobile --}}
            <div class="flex-none lg:hidden">
                <label for="admin-drawer" aria-label="buka sidebar" class="btn btn-square btn-ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-5 w-5 stroke-current">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </label>
            </div>

            {{-- Brand / Title --}}
            <div class="flex-1 px-2 lg:px-4 flex items-center gap-2">
                <span class="font-bold text-lg text-primary hidden lg:block">
                    Desa Cipetir
                </span>
                <div class="text-sm breadcrumbs hidden lg:block ml-4 text-base-content/50">
                    <ul>
                        <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        @yield('breadcrumb')
                    </ul>
                </div>
                <span class="font-semibold text-base-content/70 text-sm lg:hidden truncate">
                    @yield('title')
                </span>
            </div>

            {{-- Right Section --}}
            <div class="flex-none flex items-center gap-2">
                {{-- User Dropdown --}}
                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost flex items-center gap-2 px-2 rounded-btn">
                        <div class="avatar placeholder">
                            <div class="bg-primary text-primary-content rounded-full w-8 h-8 flex items-center justify-center">
                                <span class="text-xs font-bold">
                                    {{ collect(explode(' ', Auth::user()->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                                </span>
                            </div>
                        </div>
                        <span class="text-sm font-medium hidden sm:block max-w-48 truncate" title="{{ Auth::user()->name }}">
                            {{ Auth::user()->name }}
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-base-content/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <ul tabindex="-1" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-50 mt-3 w-52 p-2 shadow-xl border border-base-300">
                        <li class="menu-title">
                            <span>{{ Auth::user()->email }}</span>
                        </li>
                        <li>
                            <a class="text-base-content/70">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Profil Saya
                            </a>
                        </li>
                        <li>
                            <a class="text-base-content/70">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Pengaturan
                            </a>
                        </li>
                        <div class="divider my-0.5"></div>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" id="btn-logout" class="w-full text-left text-error flex gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Keluar (Logout)
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Main Content Area --}}
        <main class="flex-1 p-5 lg:p-8 bg-base-200">
            @include('admin.partials._form-errors')
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="footer footer-center text-base-content/40 border-t border-base-300 bg-base-100 p-4">
            <aside>
                <p class="text-xs">
                    &copy; {{ date('Y') }} Portal Resmi Pemerintah Desa Cipetir, Kec. Kadudampit, Kab. Sukabumi.
                </p>
            </aside>
        </footer>
    </div>

    {{-- Drawer Side (Sidebar navigation) --}}
    <div class="drawer-side z-40">
        <label for="admin-drawer" aria-label="tutup sidebar" class="drawer-overlay"></label>
        <aside class="min-h-full w-64 flex flex-col border-r border-slate-200"
               style="background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);">

            {{-- ── Brand Header ── --}}
            <div class="flex items-center gap-3 px-5 py-4 border-b border-emerald-100 bg-gradient-to-r from-[#064E3B] to-[#15803D]">
                <div class="w-10 h-10 rounded-xl bg-[#EAB308] flex items-center justify-center shrink-0 shadow-md font-extrabold text-[#111827] text-sm tracking-widest">
                    DC
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-bold text-sm text-white leading-tight truncate">Admin Panel</span>
                    <span class="text-xs text-emerald-200 truncate">Desa Cipetir</span>
                </div>
            </div>

            {{-- ── Navigation Menu ── --}}
            <nav class="flex-1 py-3 px-2 overflow-y-auto">

                @php
                    // Reusable class helper
                    $activeClass  = 'flex items-center gap-3 w-full px-3 py-2.5 rounded-lg text-sm font-semibold text-white bg-[#064E3B] shadow-sm border-l-2 border-[#EAB308]';
                    $defaultClass = 'flex items-center gap-3 w-full px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-emerald-50 hover:text-[#064E3B] transition-colors duration-150';
                    $labelClass   = 'text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mt-5 mb-2 block select-none';
                @endphp

                {{-- ═══════════ UTAMA ═══════════ --}}
                <span class="{{ $labelClass }}">Utama</span>
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? $activeClass : $defaultClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                {{-- ═══════════ FITUR PORTAL ═══════════ --}}
                <span class="{{ $labelClass }}">Fitur Portal</span>
                <a href="{{ route('admin.virtual-tours.index') }}"
                   class="{{ request()->routeIs('admin.virtual-tours.*') ? $activeClass : $defaultClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.6 9h16.8M3.6 15h16.8"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3a15.3 15.3 0 014 9 15.3 15.3 0 01-4 9 15.3 15.3 0 01-4-9 15.3 15.3 0 014-9z"/>
                    </svg>
                    Virtual Tour 360°
                </a>
                <a href="{{ route('admin.locations.index') }}"
                   class="{{ request()->routeIs('admin.locations.*') ? $activeClass : $defaultClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    Peta WebGIS & Lokasi
                </a>

                {{-- ═══════════ SISTEM ═══════════ --}}
                <span class="{{ $labelClass }}">Sistem</span>
                <a href="{{ route('admin.settings.index') }}"
                   class="{{ request()->routeIs('admin.settings.*') ? $activeClass : $defaultClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Pengaturan Akun
                </a>
                <a href="{{ url('/') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="{{ $defaultClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="flex-1">Lihat Portal Publik ↗</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>

            </nav>

            {{-- ── Sidebar Footer: Profil Admin + Logout ── --}}
            <div class="border-t border-slate-200 p-3 bg-white">
                <div class="flex items-center gap-3 px-2 py-2 mb-2 rounded-lg bg-slate-50 border border-slate-100">
                    <div class="w-9 h-9 rounded-full bg-[#064E3B] text-white flex items-center justify-center shrink-0 font-bold text-xs shadow-sm">
                        {{ collect(explode(' ', Auth::user()->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-sm font-semibold text-slate-900 truncate leading-tight" title="{{ Auth::user()->name }}">
                            {{ Auth::user()->name }}
                        </span>
                        <span class="text-[11px] text-slate-500 capitalize truncate">
                            {{ Auth::user()->role ?? 'Administrator' }}
                        </span>
                    </div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-100 transition-colors duration-150">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar (Logout)
                    </button>
                </form>
            </div>

        </aside>
    </div>
</div>

@include('admin.partials._delete-modal')
@include('admin.partials._flash-toast')

@stack('scripts')
</body>
</html>
