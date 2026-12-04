@extends('layouts.admin')

@section('title', 'Peta WebGIS & Lokasi Desa')

@section('breadcrumb')
    <li><span class="text-primary font-medium">Peta WebGIS & Lokasi</span></li>
@endsection

@section('content')
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold font-serif text-base-content">Peta WebGIS & Lokasi Desa</h1>
            <p class="text-xs text-base-content/60 font-sans">Kelola titik koordinat fasilitas umum, agrowisata, dan lokasi strategis Desa Cipetir</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('webgis') }}" target="_blank" class="btn btn-outline btn-sm gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                Lihat Peta WebGIS
            </a>
            <a href="{{ route('admin.locations.create') }}" class="btn btn-primary text-white btn-sm gap-2 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Tambah Lokasi
            </a>
        </div>
    </div>

    {{-- Info Banner --}}
    <div class="alert alert-info alert-soft mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-sm">Data lokasi ini ditampilkan secara langsung di halaman publik <strong>Peta WebGIS Desa Cipetir (/webgis)</strong>.</span>
    </div>

    {{-- Search bar --}}
    <div class="card bg-base-100 border border-base-300 shadow-sm mb-6">
        <div class="card-body p-4">
            <form action="{{ route('admin.locations.index') }}" method="GET"
                  x-data="{ q: '{{ request('q') }}' }"
                  x-ref="searchForm"
                  class="flex flex-col sm:flex-row gap-3">
                <div class="form-control flex-1 relative">
                    <input type="text"
                           name="q"
                           x-model="q"
                           x-on:input.debounce.500ms="$refs.searchForm.submit()"
                           placeholder="Cari nama lokasi atau alamat..."
                           class="input input-bordered w-full pr-10" />
                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-neutral shadow-sm">Cari</button>
                    @if(request()->filled('q'))
                        <a href="{{ route('admin.locations.index') }}" class="btn btn-ghost">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Table / Empty State --}}
    <div class="card bg-base-100 border border-base-300 shadow-sm">
        @if($locations->isEmpty())
            <div class="card-body py-16 text-center flex flex-col items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-base-content/25 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                </svg>
                <h3 class="text-lg font-bold text-base-content font-serif mb-1">Belum Ada Titik Lokasi</h3>
                <p class="text-sm text-base-content/55 max-w-sm">Daftar titik lokasi untuk Peta WebGIS Desa Cipetir masih kosong. Mulai tambahkan titik pertama.</p>
                <div class="mt-5 flex gap-2">
                    <a href="{{ route('admin.locations.create') }}" class="btn btn-primary btn-sm text-white">
                        Tambah Titik Pertama
                    </a>
                    @if(request()->filled('q'))
                        <a href="{{ route('admin.locations.index') }}" class="btn btn-ghost btn-sm">Reset Filter</a>
                    @endif
                </div>
            </div>
        @else
            <div class="w-full overflow-x-auto">
                <table class="table table-zebra w-full text-sm">
                    <thead>
                        <tr class="text-base-content/70">
                            <th>Nama Lokasi</th>
                            <th>Kategori</th>
                            <th>Alamat & Kontak</th>
                            <th class="text-center">Kunjungan</th>
                            <th class="text-center">Koordinat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($locations as $loc)
                            <tr class="hover:bg-base-200/50 transition-colors">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="avatar">
                                            <div class="w-10 h-10 rounded-btn {{ !$loc->photo_url ? 'bg-base-300' : '' }}">
                                                @if($loc->photo_url)
                                                    <img src="{{ asset('storage/' . preg_replace('#^(public/|storage/)#', '', $loc->photo_url)) }}" alt="{{ $loc->name }}" class="object-cover" />
                                                @else
                                                    <div class="flex items-center justify-center w-full h-full text-base-content/30">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div>
                                            <div class="font-bold text-base-content">{{ $loc->name }}</div>
                                            @if($loc->main_products)
                                                <div class="text-xs text-base-content/55 mt-0.5 truncate max-w-[200px]">{{ $loc->main_products }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap">
                                    <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-full text-xs font-semibold border
                                        @if($loc->category == 'Pemerintahan') bg-emerald-100 text-emerald-800 border-emerald-300
                                        @elseif($loc->category == 'Agrowisata & SDA') bg-teal-100 text-teal-800 border-teal-300
                                        @elseif($loc->category == 'Kesehatan') bg-rose-100 text-rose-800 border-rose-300
                                        @elseif($loc->category == 'Pendidikan') bg-blue-100 text-blue-800 border-blue-300
                                        @elseif($loc->category == 'UMKM & Ekonomi') bg-amber-100 text-amber-800 border-amber-300
                                        @elseif($loc->category == 'Ibadah') bg-purple-100 text-purple-800 border-purple-300
                                        @else bg-gray-100 text-gray-800 border-gray-300
                                        @endif">
                                        {{ $loc->category ?? 'Umum' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-xs text-base-content/70 line-clamp-2 max-w-[220px]" title="{{ $loc->address }}">
                                        {{ $loc->address }}
                                    </div>
                                    @if($loc->phone)
                                        <div class="text-xs text-base-content/50 mt-1 flex items-center gap-1 whitespace-nowrap">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            {{ $loc->phone }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    @if($loc->is_open_visit)
                                        <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-full text-xs font-semibold border border-emerald-300 bg-emerald-50 text-emerald-700">Buka Kunjungan</span>
                                    @else
                                        <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-full text-xs font-semibold border border-base-300 bg-base-200/60 text-base-content/60">Tutup</span>
                                    @endif
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <div class="flex flex-col items-center justify-center gap-0.5 text-xs text-base-content/60 font-mono whitespace-nowrap">
                                        <span>{{ number_format($loc->latitude, 6) }}</span>
                                        <span>{{ number_format($loc->longitude, 6) }}</span>
                                    </div>
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $loc->latitude }},{{ $loc->longitude }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="text-[10px] text-info hover:underline mt-1 inline-block whitespace-nowrap">
                                        Lihat Peta
                                    </a>
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center gap-1 whitespace-nowrap">
                                        <a href="{{ route('admin.locations.edit', $loc) }}" class="btn btn-ghost btn-xs text-primary gap-1 hover:bg-primary/10 whitespace-nowrap shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                            Edit
                                        </a>
                                        <button type="button"
                                                data-delete-url="{{ route('admin.locations.destroy', $loc) }}"
                                                data-delete-type="lokasi"
                                                data-delete-name="{{ $loc->name }}"
                                                onclick="openConfirmDeleteModal(this)"
                                                class="btn btn-ghost btn-xs text-error gap-1 hover:bg-error/10 whitespace-nowrap shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($locations->hasPages())
                <div class="card-body p-4 border-t border-base-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="text-xs text-base-content/60">
                        Menampilkan {{ $locations->firstItem() }} - {{ $locations->lastItem() }} dari {{ $locations->total() }} lokasi
                    </div>
                    <div class="join">
                        {{ $locations->links('pagination::tailwind') }}
                    </div>
                </div>
            @endif
        @endif
    </div>

    {{-- ============================================================
         LAYER SPASIAL GEOJSON (EXPORT ARCGIS)
         ============================================================ --}}
    <div class="card bg-base-100 border border-base-300 shadow-sm mt-8" id="geojson-manager">
        <div class="card-body p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-base-200 pb-4 mb-5">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-bold font-serif text-base-content">Layer Spasial GeoJSON (Export ArcGIS)</h2>
                        <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-full text-xs font-semibold bg-[#064E3B] text-white">{{ count($geoJsonFiles) }} File Aktif</span>
                    </div>
                    <p class="text-xs text-base-content/60 mt-1">
                        Setiap file <code>.geojson</code> / <code>.json</code> di folder <code>public/geojson/cipetir/</code> otomatis dimuat sebagai layer interaktif di Peta WebGIS.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Left: Active GeoJSON Files Table (7 cols) --}}
                <div class="lg:col-span-7">
                    @if(empty($geoJsonFiles))
                        <div class="border border-dashed border-base-300 rounded-xl p-8 text-center bg-base-200/40">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto text-base-content/30 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            <p class="text-sm font-semibold text-base-content/70">Belum ada file GeoJSON di <code>public/geojson/cipetir/</code></p>
                            <p class="text-xs text-base-content/50 mt-1">Unggah file hasil export ArcGIS melalui form di samping.</p>
                        </div>
                    @else
                        <div class="w-full overflow-x-auto border border-base-200 rounded-xl">
                            <table class="table table-zebra w-full text-sm">
                                <thead>
                                    <tr class="text-xs text-base-content/70 bg-base-200/50">
                                        <th>Nama Layer / File</th>
                                        <th>Ukuran</th>
                                        <th>Diperbarui</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($geoJsonFiles as $gf)
                                        <tr>
                                            <td>
                                                <div class="font-bold text-base-content">{{ $gf['name'] }}</div>
                                                <div class="text-[11px] font-mono text-base-content/55">{{ $gf['filename'] }}</div>
                                            </td>
                                            <td class="text-xs whitespace-nowrap font-mono">{{ $gf['size_human'] }}</td>
                                            <td class="text-xs whitespace-nowrap text-base-content/70">{{ $gf['updated_at'] }}</td>
                                            <td class="text-center whitespace-nowrap">
                                                <div class="flex items-center justify-center gap-1">
                                                    <a href="{{ $gf['url'] }}" target="_blank" class="btn btn-ghost btn-xs text-info" title="Lihat JSON Mentah">
                                                        JSON ↗
                                                    </a>
                                                    <button type="button"
                                                            data-delete-url="{{ route('admin.locations.geojson.destroy', $gf['filename']) }}"
                                                            data-delete-type="layer GeoJSON"
                                                            data-delete-name="{{ $gf['filename'] }}"
                                                            onclick="openConfirmDeleteModal(this)"
                                                            class="btn btn-ghost btn-xs text-error hover:bg-error/10 gap-1 whitespace-nowrap shrink-0">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                {{-- Right: Upload Form & 3-Step ArcGIS Guide (5 cols) --}}
                <div class="lg:col-span-5 flex flex-col gap-4">
                    {{-- Upload Form --}}
                    <div class="border border-base-300 rounded-xl p-4 bg-base-200/30">
                        <h3 class="font-bold text-sm text-base-content mb-3">Upload File .geojson Baru</h3>
                        <form action="{{ route('admin.locations.geojson.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div class="form-control w-full">
                                <input type="file"
                                       name="geojson_file"
                                       accept=".geojson,.json,application/geo+json,application/json"
                                       class="file-input file-input-bordered file-input-sm file-input-primary w-full @error('geojson_file') file-input-error @enderror"
                                       required />
                                <span class="text-[11px] text-base-content/55 mt-1.5">
                                    Format <code>.geojson</code> / <code>.json</code> valid (<code>FeatureCollection</code> / <code>Feature</code>), maks. 20 MB.
                                </span>
                                @error('geojson_file')
                                    <span class="text-error text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm text-white w-full gap-2 shadow-xs">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                Upload Layer GeoJSON
                            </button>
                        </form>
                    </div>

                    {{-- 3-Step ArcGIS Guide Box --}}
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 text-xs text-slate-700">
                        <div class="font-bold text-[#064E3B] mb-2 flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#15803D]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Panduan Export Shapefile (.shp) dari ArcGIS:
                        </div>
                        <ol class="list-decimal pl-4 space-y-1.5 leading-relaxed">
                            <li>Buka ArcMap / ArcGIS Pro &rarr; <strong>ArcToolbox &rarr; Conversion Tools &rarr; JSON &rarr; Features To JSON</strong>.</li>
                            <li>Centang opsi <strong>Output to GeoJSON</strong> dan pastikan sistem koordinat <strong>WGS 1984 (EPSG:4326)</strong>.</li>
                            <li>Unggah file <code>.geojson</code> di form ini atau salin langsung ke folder <code>public/geojson/cipetir/</code>.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus (Identik dengan Virtual Tour 360°) --}}
    <dialog id="confirm-delete-modal" class="modal text-left">
        <div class="modal-box whitespace-normal break-words">
            <h3 class="font-bold text-lg text-error flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                Konfirmasi Hapus
            </h3>
            <p class="py-4 text-sm text-base-content/80 whitespace-normal break-words">
                Apakah Anda yakin ingin menghapus <span id="confirm-delete-target-type">lokasi</span> <strong class="text-base-content">"<span id="confirm-delete-target-name"></span>"</strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="modal-action">
                <form method="dialog">
                    <button type="submit" class="btn btn-sm btn-ghost">Batal</button>
                </form>
                <form id="confirm-delete-form" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-error text-white">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button type="submit">tutup</button>
        </form>
    </dialog>
@endsection

@push('scripts')
<script>
    function openConfirmDeleteModal(button) {
        const modal = document.getElementById('confirm-delete-modal');
        const form = document.getElementById('confirm-delete-form');
        const typeEl = document.getElementById('confirm-delete-target-type');
        const nameEl = document.getElementById('confirm-delete-target-name');

        if (!modal || !form || !nameEl) return;

        form.action = button.getAttribute('data-delete-url') || '';
        if (typeEl) {
            typeEl.textContent = button.getAttribute('data-delete-type') || 'lokasi';
        }
        nameEl.textContent = button.getAttribute('data-delete-name') || '';

        modal.showModal();
    }
</script>
@endpush
