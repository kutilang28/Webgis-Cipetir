@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li><span class="text-primary font-medium">Dashboard</span></li>
@endsection

@section('content')
    {{-- Welcome banner --}}
    <div class="card bg-gradient-to-r from-[#064E3B] to-[#15803D] text-white shadow-lg mb-6">
        <div class="card-body py-6 px-7">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="card-title text-2xl font-bold mb-1">
                        Selamat datang, {{ Auth::user()->name }}!
                    </h2>
                    <p class="text-emerald-100 text-sm leading-relaxed max-w-xl">
                        Panel administrasi Portal Spasial & Virtual Tour 360° Desa Cipetir.
                        Kelola panorama Marzipano 360° dan titik lokasi Peta WebGIS Desa Cipetir dari sini.
                    </p>
                </div>
                {{-- Badge role --}}
                <div class="shrink-0">
                    <div class="badge bg-[#EAB308] text-[#111827] border-0 badge-lg font-bold capitalize gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        {{ Auth::user()->role }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Statistics ── --}}
    <div class="stats stats-vertical sm:stats-horizontal shadow-md bg-base-100 border border-base-300 w-full mb-6">

        {{-- Stat 1: Total Virtual Tour --}}
        <div class="stat">
            <div class="stat-figure text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M3.6 9h16.8M3.6 15h16.8"/>
                </svg>
            </div>
            <div class="stat-title text-xs font-semibold uppercase tracking-wider">Virtual Tour 360°</div>
            <div class="stat-value text-primary">{{ $stats['total_virtual_tours'] }}</div>
            <div class="stat-desc">{{ $stats['active_virtual_tours'] }} panorama aktif</div>
        </div>

        {{-- Stat 2: Virtual Tour Aktif --}}
        <div class="stat">
            <div class="stat-figure text-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="stat-title text-xs font-semibold uppercase tracking-wider">Tur Aktif Publik</div>
            <div class="stat-value text-success">{{ $stats['active_virtual_tours'] }}</div>
            <div class="stat-desc">Tampil di halaman utama (/)</div>
        </div>

        {{-- Stat 3: Titik Lokasi WebGIS --}}
        <div class="stat">
            <div class="stat-figure text-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
            </div>
            <div class="stat-title text-xs font-semibold uppercase tracking-wider">Titik Peta WebGIS</div>
            <div class="stat-value text-secondary">{{ $stats['total_locations'] }}</div>
            <div class="stat-desc">Fasilitas & potensi terpetakan</div>
        </div>

        {{-- Stat 4: Lokasi Terbuka --}}
        <div class="stat">
            <div class="stat-figure text-accent">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="stat-title text-xs font-semibold uppercase tracking-wider">Tampil di /webgis</div>
            <div class="stat-value text-accent">{{ $stats['open_locations'] }}</div>
            <div class="stat-desc">Marker aktif di peta publik</div>
        </div>

    </div>{{-- /stats --}}

    {{-- ── Quick Access Cards ── --}}
    <h3 class="text-xs font-bold uppercase tracking-widest text-base-content/50 mb-3">
        Akses Cepat Fitur Portal
    </h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        {{-- Card: Virtual Tour 360 --}}
        <a href="{{ route('admin.virtual-tours.index') }}"
           class="card bg-base-100 border border-base-300 hover:border-primary/40 hover:shadow-md
                  transition-all duration-200 cursor-pointer group">
            <div class="card-body py-5 px-5">
                <div class="flex items-start justify-between">
                    <div class="p-2.5 rounded-btn bg-primary/10 text-primary
                                group-hover:bg-primary group-hover:text-primary-content transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3.6 9h16.8M3.6 15h16.8"/>
                        </svg>
                    </div>
                    <div class="badge badge-ghost text-xs">{{ $stats['total_virtual_tours'] }} tur</div>
                </div>
                <h4 class="card-title text-sm mt-3 font-semibold text-base-content">Virtual Tour 360°</h4>
                <p class="text-xs text-base-content/60">Kelola panorama Marzipano & ZIP</p>
            </div>
        </a>

        {{-- Card: Peta WebGIS & Lokasi --}}
        <a href="{{ route('admin.locations.index') }}"
           class="card bg-base-100 border border-base-300 hover:border-secondary/40 hover:shadow-md
                  transition-all duration-200 cursor-pointer group">
            <div class="card-body py-5 px-5">
                <div class="flex items-start justify-between">
                    <div class="p-2.5 rounded-btn bg-secondary/10 text-secondary
                                group-hover:bg-secondary group-hover:text-secondary-content transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                    </div>
                    <div class="badge badge-ghost text-xs">{{ $stats['total_locations'] }} titik</div>
                </div>
                <h4 class="card-title text-sm mt-3 font-semibold text-base-content">Peta WebGIS & Lokasi</h4>
                <p class="text-xs text-base-content/60">Kelola marker fasilitas & koordinat</p>
            </div>
        </a>

        {{-- Card: Pengaturan Akun --}}
        <a href="{{ route('admin.settings.index') }}"
           class="card bg-base-100 border border-base-300 hover:border-accent/40 hover:shadow-md
                  transition-all duration-200 cursor-pointer group">
            <div class="card-body py-5 px-5">
                <div class="flex items-start justify-between">
                    <div class="p-2.5 rounded-btn bg-accent/10 text-accent
                                group-hover:bg-accent group-hover:text-accent-content transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div class="badge badge-ghost text-xs">Akun</div>
                </div>
                <h4 class="card-title text-sm mt-3 font-semibold text-base-content">Pengaturan Akun</h4>
                <p class="text-xs text-base-content/60">Profil & kata sandi admin</p>
            </div>
        </a>

        {{-- Card: Lihat Portal Publik --}}
        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
           class="card bg-base-100 border border-base-300 hover:border-neutral/40 hover:shadow-md
                  transition-all duration-200 cursor-pointer group">
            <div class="card-body py-5 px-5">
                <div class="flex items-start justify-between">
                    <div class="p-2.5 rounded-btn bg-neutral/10 text-neutral
                                group-hover:bg-neutral group-hover:text-neutral-content transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </div>
                    <div class="badge badge-ghost text-xs">Live</div>
                </div>
                <h4 class="card-title text-sm mt-3 font-semibold text-base-content">Buka Portal Publik</h4>
                <p class="text-xs text-base-content/60">Virtual Tour 360° & WebGIS</p>
            </div>
        </a>

    </div>{{-- /grid quick access --}}

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- ── Virtual Tour Terbaru ── --}}
        <div class="card bg-base-100 border border-base-300 shadow-sm">
            <div class="card-body py-5 px-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="card-title text-base font-bold text-base-content">Daftar Virtual Tour 360°</h3>
                        <p class="text-xs text-base-content/60">Panorama Marzipano yang terdaftar</p>
                    </div>
                    <a href="{{ route('admin.virtual-tours.index') }}" class="btn btn-primary btn-xs text-white">Kelola</a>
                </div>

                @if($recentTours->isEmpty())
                    <div class="text-center py-8 text-base-content/50 text-sm">Belum ada data virtual tour.</div>
                @else
                    <div class="w-full overflow-x-auto">
                        <table class="table table-zebra w-full text-xs">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Mode</th>
                                    <th>Status</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTours as $tour)
                                    <tr>
                                        <td class="font-semibold max-w-[180px] truncate">{{ $tour->title }}</td>
                                        <td class="capitalize whitespace-nowrap">{{ $tour->embed_type ?? 'marzipano' }}</td>
                                        <td class="whitespace-nowrap">
                                            @if($tour->is_active)
                                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-600 text-white">Aktif</span>
                                            @else
                                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-base-200 text-base-content/60">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="text-right whitespace-nowrap">
                                            <a href="{{ route('admin.virtual-tours.edit', $tour->id) }}" class="btn btn-ghost btn-xs text-primary whitespace-nowrap">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- ── Lokasi WebGIS Terbaru ── --}}
        <div class="card bg-base-100 border border-base-300 shadow-sm">
            <div class="card-body py-5 px-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="card-title text-base font-bold text-base-content">Titik Lokasi WebGIS Terbaru</h3>
                        <p class="text-xs text-base-content/60">Marker fasilitas & wilayah Desa Cipetir</p>
                    </div>
                    <a href="{{ route('admin.locations.index') }}" class="btn btn-primary btn-xs text-white">Kelola</a>
                </div>

                @if($recentLocations->isEmpty())
                    <div class="text-center py-8 text-base-content/50 text-sm">Belum ada titik lokasi WebGIS.</div>
                @else
                    <div class="w-full overflow-x-auto">
                        <table class="table table-zebra w-full text-xs">
                            <thead>
                                <tr>
                                    <th>Nama Lokasi</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentLocations as $loc)
                                    <tr>
                                        <td class="font-semibold max-w-[180px] truncate" title="{{ $loc->name }}">{{ Str::limit($loc->name, 34) }}</td>
                                        <td class="whitespace-nowrap">
                                            <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                {{ $loc->category ?? 'Umum' }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap">
                                            @if($loc->is_open_visit)
                                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-600 text-white">Aktif</span>
                                            @else
                                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-base-200 text-base-content/60">Arsip</span>
                                            @endif
                                        </td>
                                        <td class="text-right whitespace-nowrap">
                                            <a href="{{ route('admin.locations.edit', $loc->id) }}" class="btn btn-ghost btn-xs text-primary whitespace-nowrap">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Activity / Info row ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Last login info --}}
        <div class="card bg-base-100 border border-base-300 lg:col-span-2">
            <div class="card-body py-5 px-6">
                <h3 class="card-title text-sm font-semibold text-base-content/80 mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Info Sesi
                </h3>
                <ul class="space-y-2.5 text-sm">
                    <li class="flex items-center justify-between py-1.5 border-b border-base-200">
                        <span class="text-base-content/60">Pengguna</span>
                        <span class="font-semibold text-base-content">{{ Auth::user()->name }}</span>
                    </li>
                    <li class="flex items-center justify-between py-1.5 border-b border-base-200">
                        <span class="text-base-content/60">Role</span>
                        <span class="badge badge-primary badge-sm capitalize text-white">{{ Auth::user()->role }}</span>
                    </li>
                    <li class="flex items-center justify-between py-1.5 border-b border-base-200">
                        <span class="text-base-content/60">Email</span>
                        <span class="font-medium text-xs text-base-content/85">{{ Auth::user()->email }}</span>
                    </li>
                    <li class="flex items-center justify-between py-1.5">
                        <span class="text-base-content/60">Login Terakhir</span>
                        <span class="font-medium text-xs text-base-content/85">
                            {{ Auth::user()->last_login_at
                                ? Auth::user()->last_login_at->format('d M Y, H:i')
                                : 'Pertama kali login' }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Quick tips / notes --}}
        <div class="card bg-accent/10 border border-accent/20">
            <div class="card-body py-5 px-6">
                <h3 class="card-title text-sm font-semibold text-accent mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Catatan Pengelolaan
                </h3>
                <ul class="space-y-2 text-xs text-base-content/70 leading-relaxed">
                    <li class="flex gap-2">
                        <span class="text-accent mt-0.5">✦</span>
                        Pastikan minimal satu Virtual Tour 360° berstatus Aktif untuk halaman utama (/).
                    </li>
                    <li class="flex gap-2">
                        <span class="text-accent mt-0.5">✦</span>
                        Verifikasi koordinat Latitude/Longitude Desa Cipetir (-6.8458, 106.9125) sebelum menyimpan titik WebGIS.
                    </li>
                    <li class="flex gap-2">
                        <span class="text-accent mt-0.5">✦</span>
                        Gunakan paket export ZIP standar Marzipano Tool untuk tur 360° baru.
                    </li>
                </ul>
            </div>
        </div>
    </div>{{-- /activity row --}}
@endsection
