@extends('layouts.public')

@section('title', 'Peta WebGIS & Direktori Fasilitas — Desa Cipetir')
@section('meta_description', 'Peta WebGIS interaktif dan direktori fasilitas Desa Cipetir: Kantor Pemerintahan, Kawasan Agrowisata 10 Ha kaki Gunung Gede Pangrango, 30 Mata Air Alami, Fasilitas Kesehatan, Pendidikan, dan Sentra UMKM.')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet-measure.css') }}" />
<style>
    /* Custom Popup & Controls Styling */
    .leaflet-popup-content-wrapper {
        border-radius: 0.75rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(6, 78, 59, 0.15);
        padding: 0;
        overflow: hidden;
    }
    .leaflet-popup-content {
        margin: 0 !important;
        line-height: 1.5;
    }
    .leaflet-container {
        font-family: inherit;
    }
    .leaflet-control-measure {
        border-radius: 0.5rem !important;
        border: 2px solid rgba(0,0,0,0.2) !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15) !important;
    }
    .leaflet-control-measure a {
        background-color: #ffffff !important;
        color: #064E3B !important;
    }
    .leaflet-control-layers {
        border-radius: 0.75rem !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.12) !important;
        border: 1px solid rgba(0,0,0,0.1) !important;
        padding: 10px 14px !important;
    }
    .custom-div-pin {
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .custom-div-pin:hover {
        transform: scale(1.15) translateY(-4px);
        z-index: 9999 !important;
    }
    /* Permanent RW Tooltip Styling */
    .rw-label-tooltip {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        font-size: 11px !important;
        letter-spacing: 0.05em !important;
        text-shadow: 0 1px 3px rgba(0,0,0,0.9), 0 0 6px rgba(0,0,0,0.8), 0 0 2px #000000;
        pointer-events: none !important;
    }
    .rw-label-tooltip::before {
        display: none !important;
    }
</style>
@endpush

@section('content')

{{-- WebGIS & Directory Container (Alpine.js State) --}}
<section class="pt-6 pb-8 px-4 sm:px-6 bg-slate-50 min-h-screen" 
         x-data="{
             search: '',
             selectedCategory: 'all',
             locations: {{ Js::from($locations) }},
             get filteredLocations() {
                 return this.locations.filter(item => {
                     const catMatch = this.selectedCategory === 'all' || 
                                      (item.category && item.category.toLowerCase() === this.selectedCategory.toLowerCase());
                     const term = this.search.toLowerCase().trim();
                     if (!term) return catMatch;
                     const textMatch = (item.name && item.name.toLowerCase().includes(term)) ||
                                       (item.address && item.address.toLowerCase().includes(term)) ||
                                       (item.category && item.category.toLowerCase().includes(term)) ||
                                       (item.main_products && item.main_products.toLowerCase().includes(term));
                     return catMatch && textMatch;
                 });
             },
             panToLocation(lat, lng, id) {
                 if (window.leafletMap) {
                     window.leafletMap.flyTo([lat, lng], 17, { animate: true, duration: 1.5 });
                     document.getElementById('webgis-map-card').scrollIntoView({ behavior: 'smooth' });
                     setTimeout(() => {
                         if (window.mapMarkers && window.mapMarkers[id]) {
                             window.mapMarkers[id].openPopup();
                         }
                     }, 1600);
                 }
             },
             filterCategory(cat) {
                 this.selectedCategory = cat;
                 if (window.toggleCategoryLayer) {
                     window.toggleCategoryLayer(cat);
                 }
             }
         }">

    <div class="max-w-7xl mx-auto flex flex-col gap-8">

        {{-- Section 1: Peta WebGIS Interaktif (TOP) --}}
        <div class="card bg-white border border-slate-200 shadow-sm overflow-hidden rounded-2xl" id="webgis-map-card">
            {{-- Map Toolbar --}}
            <div class="p-4 sm:px-6 bg-white border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-[#064E3B] text-white flex items-center justify-center shadow-sm shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">Peta Spasial Desa Cipetir</h1>
                        <p class="text-xs text-slate-500">Gunakan kontrol di sudut kiri atas untuk ukur jarak/luas wilayah atau lacak lokasi Anda.</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                        Basemap: Google Hybrid / Esri / OSM
                    </span>
                    <button type="button" 
                            @click="if (window.leafletMap) window.leafletMap.flyTo([-6.845833, 106.912500], 14, { duration: 1.2 })"
                            class="btn btn-xs btn-outline btn-neutral gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Reset Fokus Peta
                    </button>
                </div>
            </div>

            {{-- Map Display Container --}}
            <div id="webgis-map" class="w-full h-[72vh] min-h-[540px] bg-slate-100 relative z-0"></div>

            {{-- Map Legend Bar --}}
            <div class="bg-slate-50 border-t border-slate-200 p-3 sm:px-6 flex items-center justify-between flex-wrap gap-3 text-xs text-slate-600">
                <span class="font-semibold text-slate-800">Legenda Layer Peta:</span>
                <div class="flex items-center gap-4 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                        <span class="inline-block w-4 h-0 border-t-2 border-dashed border-[#DC2626]"></span> Batas Desa (917 Ha)
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                        <span class="inline-block w-3.5 h-3.5 rounded bg-gradient-to-tr from-emerald-500 via-teal-400 to-blue-500 border border-white shadow-xs"></span> Poligon RW 01 - RW 09
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-[#064E3B]"></span> Pemerintahan
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-[#0D9488]"></span> Agrowisata & SDA
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-[#E11D48]"></span> Kesehatan
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-[#2563EB]"></span> Pendidikan
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-[#D97706]"></span> UMKM & Ekonomi
                    </span>
                </div>
            </div>
        </div>

        {{-- Section 2: 4 Kartu Statistik Spasial --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4" id="spatial-stats-grid">
            <div class="bg-white border border-slate-200/80 rounded-xl shadow-sm p-4 sm:p-5">
                <span class="text-xs font-medium text-slate-500 block mb-1">Total Luas Wilayah</span>
                <div class="text-2xl font-bold text-[#064E3B]">
                    917,00 <span class="text-xs font-semibold text-[#15803D]">Ha</span>
                </div>
            </div>
            <div class="bg-white border border-slate-200/80 rounded-xl shadow-sm p-4 sm:p-5">
                <span class="text-xs font-medium text-slate-500 block mb-1">Ketinggian Rata-rata</span>
                <div class="text-2xl font-bold text-[#064E3B]">
                    757 <span class="text-xs font-semibold text-[#15803D]">mdpl</span>
                </div>
            </div>
            <div class="bg-white border border-slate-200/80 rounded-xl shadow-sm p-4 sm:p-5">
                <span class="text-xs font-medium text-slate-500 block mb-1">Titik Mata Air Alami</span>
                <div class="text-2xl font-bold text-[#064E3B]">
                    30 <span class="text-xs font-semibold text-[#15803D]">Titik</span>
                </div>
            </div>
            <div class="bg-white border border-slate-200/80 rounded-xl shadow-sm p-4 sm:p-5">
                <span class="text-xs font-medium text-slate-500 block mb-1">Fasilitas Terpetakan</span>
                <div class="text-2xl font-bold text-[#064E3B]">
                    {{ $locations->count() }} <span class="text-xs font-semibold text-[#15803D]">Lokasi</span>
                </div>
            </div>
        </div>

        {{-- Section 3: Direktori Fasilitas & Sarana Desa (BOTTOM) --}}
        <div class="flex flex-col gap-6" id="direktori-fasilitas">
            {{-- Section Title & Filter Controls --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-[#064E3B] uppercase tracking-wider">Direktori Resmi</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                        Daftar Fasilitas & Potensi Wilayah
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Cari informasi detail, alamat, narasi operasional, dan petunjuk navigasi menuju fasilitas desa.
                    </p>
                </div>

                {{-- Live Search Input --}}
                <div class="w-full md:w-80 relative">
                    <input type="text"
                           x-model="search"
                           placeholder="Cari fasilitas, produk, alamat..."
                           class="input input-bordered w-full pl-10 pr-4 text-sm bg-white shadow-sm border-slate-300 focus:border-[#064E3B] focus:ring-1 focus:ring-[#064E3B]" />
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                </div>
            </div>

            {{-- Category Filter Pills --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
                <button type="button"
                        @click="filterCategory('all')"
                        class="btn btn-sm rounded-full transition-all text-xs font-medium"
                        :class="selectedCategory === 'all' ? 'btn-neutral bg-[#064E3B] hover:bg-[#064E3B]/90 text-white shadow-sm' : 'btn-ghost bg-white text-slate-700 border border-slate-200 hover:bg-slate-100'">
                    Semua Kategori (<span x-text="locations.length"></span>)
                </button>
                <button type="button"
                        @click="filterCategory('Pemerintahan')"
                        class="btn btn-sm rounded-full transition-all text-xs font-medium"
                        :class="selectedCategory === 'Pemerintahan' ? 'btn-neutral bg-[#064E3B] hover:bg-[#064E3B]/90 text-white shadow-sm' : 'btn-ghost bg-white text-slate-700 border border-slate-200 hover:bg-slate-100'">
                    🏛️ Pemerintahan
                </button>
                <button type="button"
                        @click="filterCategory('Agrowisata & SDA')"
                        class="btn btn-sm rounded-full transition-all text-xs font-medium"
                        :class="selectedCategory === 'Agrowisata & SDA' ? 'btn-neutral bg-[#0D9488] hover:bg-[#0D9488]/90 text-white shadow-sm' : 'btn-ghost bg-white text-slate-700 border border-slate-200 hover:bg-slate-100'">
                    🌲 Agrowisata & SDA
                </button>
                <button type="button"
                        @click="filterCategory('Kesehatan')"
                        class="btn btn-sm rounded-full transition-all text-xs font-medium"
                        :class="selectedCategory === 'Kesehatan' ? 'btn-neutral bg-[#E11D48] hover:bg-[#E11D48]/90 text-white shadow-sm' : 'btn-ghost bg-white text-slate-700 border border-slate-200 hover:bg-slate-100'">
                    🏥 Kesehatan
                </button>
                <button type="button"
                        @click="filterCategory('Pendidikan')"
                        class="btn btn-sm rounded-full transition-all text-xs font-medium"
                        :class="selectedCategory === 'Pendidikan' ? 'btn-neutral bg-[#2563EB] hover:bg-[#2563EB]/90 text-white shadow-sm' : 'btn-ghost bg-white text-slate-700 border border-slate-200 hover:bg-slate-100'">
                    🎓 Pendidikan
                </button>
                <button type="button"
                        @click="filterCategory('UMKM & Ekonomi')"
                        class="btn btn-sm rounded-full transition-all text-xs font-medium"
                        :class="selectedCategory === 'UMKM & Ekonomi' ? 'btn-neutral bg-[#D97706] hover:bg-[#D97706]/90 text-white shadow-sm' : 'btn-ghost bg-white text-slate-700 border border-slate-200 hover:bg-slate-100'">
                    🛍️ UMKM & Ekonomi
                </button>
            </div>

            {{-- Facilities Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="loc in filteredLocations" :key="loc.id">
                    <div class="card bg-white border border-slate-200 shadow-sm hover:shadow-md hover:border-[#15803D]/40 transition-all duration-300 flex flex-col justify-between overflow-hidden group rounded-2xl">
                        {{-- Card Photo / Thumbnail Section (h-44 w-full) --}}
                        <div class="h-44 w-full overflow-hidden bg-slate-100 relative shrink-0">
                            <template x-if="loc.image_url">
                                <div class="w-full h-full relative overflow-hidden">
                                    <img :src="loc.image_url" 
                                         :alt="loc.name" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.style.display='flex';">
                                    {{-- Fallback jika file gambar gagal dimuat --}}
                                    <div class="hidden w-full h-full items-center justify-center bg-gradient-to-br from-[#064E3B]/10 to-[#15803D]/15 text-[#064E3B]/60 flex-col gap-1.5 p-4 text-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#064E3B]/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span class="text-[11px] font-semibold text-[#064E3B]/70" x-text="loc.name"></span>
                                    </div>
                                </div>
                            </template>
                            <template x-if="!loc.image_url">
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#064E3B]/10 to-[#15803D]/15 text-[#064E3B]/60 flex-col gap-1.5 p-4 text-center">
                                    <div class="w-10 h-10 rounded-full bg-white/70 flex items-center justify-center shadow-xs">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#064E3B]/70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <span class="text-[11px] font-semibold text-[#064E3B]/80 line-clamp-1 max-w-[85%]" x-text="loc.name"></span>
                                    <span class="text-[10px] text-slate-400">Desa Cipetir</span>
                                </div>
                            </template>
                        </div>

                        <div class="card-body p-5 flex flex-col gap-3 flex-1 justify-between">
                            {{-- Card Header: Category & Open badge --}}
                            <div class="flex items-start justify-between gap-2">
                                <span class="badge badge-sm font-semibold border-0 py-2.5 px-3 rounded-md"
                                      :class="{
                                          'bg-emerald-100 text-emerald-800': loc.category === 'Pemerintahan',
                                          'bg-teal-100 text-teal-800': loc.category === 'Agrowisata & SDA',
                                          'bg-rose-100 text-rose-800': loc.category === 'Kesehatan',
                                          'bg-blue-100 text-blue-800': loc.category === 'Pendidikan',
                                          'bg-amber-100 text-amber-800': loc.category === 'UMKM & Ekonomi',
                                          'bg-slate-100 text-slate-800': !loc.category || loc.category === 'Umum'
                                      }"
                                      x-text="loc.category || 'Umum'">
                                </span>

                                <span x-show="loc.is_open_visit" class="badge badge-outline badge-success text-[11px] font-medium shrink-0">
                                    Menerima Kunjungan
                                </span>
                            </div>

                            {{-- Title --}}
                            <h3 class="font-bold text-lg text-slate-900 group-hover:text-[#064E3B] transition-colors leading-snug" x-text="loc.name"></h3>

                            {{-- Address --}}
                            <p class="text-xs text-slate-500 flex items-start gap-1.5 leading-relaxed">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span x-text="loc.address"></span>
                            </p>

                            <div class="divider my-0 opacity-40"></div>

                            {{-- Product / Function --}}
                            <div x-show="loc.main_products" class="text-xs text-slate-700">
                                <span class="font-semibold text-slate-900 block mb-0.5">Fungsi / Layanan Utama:</span>
                                <p class="text-slate-600 line-clamp-2" x-text="loc.main_products"></p>
                            </div>

                            {{-- Edu Activities or Capacity --}}
                            <div x-show="loc.edu_activities" class="bg-slate-50 p-2.5 rounded-lg border border-slate-100 text-xs">
                                <span class="font-semibold text-slate-800 block mb-0.5">Aktivitas & Informasi:</span>
                                <p class="text-slate-600 leading-relaxed line-clamp-3" x-text="loc.edu_activities"></p>
                            </div>

                            <div x-show="loc.visit_capacity" class="text-xs text-slate-500 flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span>Kapasitas: <strong class="text-slate-700" x-text="loc.visit_capacity"></strong></span>
                            </div>
                        </div>

                        {{-- Card Actions --}}
                        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                            <button type="button"
                                    @click="panToLocation(loc.latitude, loc.longitude, loc.id)"
                                    class="btn btn-xs bg-[#064E3B] hover:bg-[#064E3B]/90 text-white gap-1 border-0 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Lihat di Peta
                            </button>

                            <div class="flex items-center gap-1.5">
                                <a :href="'https://maps.google.com/?q=' + loc.latitude + ',' + loc.longitude"
                                   target="_blank"
                                   title="Buka di Google Maps"
                                   class="btn btn-xs btn-outline border-slate-300 text-slate-700 hover:bg-slate-200 gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                    Rute
                                </a>

                                <template x-if="loc.phone">
                                    <a :href="'https://wa.me/' + loc.phone.replace(/[^0-9]/g, '')"
                                       target="_blank"
                                       title="Hubungi Kontak"
                                       class="btn btn-xs btn-outline btn-success gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Empty State --}}
            <div x-show="filteredLocations.length === 0" 
                 class="card bg-white border border-slate-200 py-16 px-6 text-center shadow-sm">
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="text-base font-bold text-slate-800">Tidak Ada Fasilitas yang Cocok</h4>
                <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1">
                    Coba sesuaikan kata kunci pencarian atau ubah filter kategori fasilitas di atas.
                </p>
                <div class="mt-4">
                    <button type="button" @click="search = ''; selectedCategory = 'all'" class="btn btn-xs btn-outline btn-neutral">
                        Reset Semua Filter
                    </button>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="{{ asset('vendor/leaflet/leaflet-measure.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const centerLat = -6.845833;
        const centerLng = 106.912500;
        const initialZoom = 14;

        // Initialize Leaflet Map
        const map = L.map('webgis-map', {
            zoomControl: true,
            maxZoom: 20,
            minZoom: 11
        }).setView([centerLat, centerLng], initialZoom);

        window.leafletMap = map;

        // 1. Basemaps
        const osmStandard = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a>'
        });

        const googleSatellite = L.tileLayer('https://mt1.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            attribution: '&copy; Google Maps Satellite'
        });

        const googleHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            attribution: '&copy; Google Maps Hybrid'
        });

        const esriWorldImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: '&copy; Esri, Maxar, Earthstar Geographics'
        });

        // Default Basemap: Google Maps Hybrid
        googleHybrid.addTo(map);

        // 2. Measure Control Tool
        try {
            if (typeof L.Control.Measure !== 'undefined') {
                const measureControl = new L.Control.Measure({
                    position: 'topleft',
                    primaryLengthUnit: 'meters',
                    secondaryLengthUnit: 'kilometers',
                    primaryAreaUnit: 'sqmeters',
                    secondaryAreaUnit: 'hectares',
                    activeColor: '#EAB308',
                    completedColor: '#064E3B'
                });
                measureControl.addTo(map);
            }
        } catch (e) {
            console.warn('Leaflet measure control init failed:', e);
        }

        // 3. Locate (GPS) Control
        const locateControl = L.control({ position: 'topleft' });
        locateControl.onAdd = function() {
            const div = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
            div.innerHTML = `
                <a href="#" title="Lacak Posisi Saya (GPS)" style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;background:#fff;color:#064E3B;text-decoration:none;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3A8.994 8.994 0 0013 3.06V1h-2v2.06A8.994 8.994 0 003.06 11H1v2h2.06A8.994 8.994 0 0011 20.94V23h2v-2.06A8.994 8.994 0 0020.94 13H23v-2h-2.06zM12 19c-3.87 0-7-3.13-7-7s3.13-7 7-7 7 3.13 7 7-3.13 7-7 7z"/>
                    </svg>
                </a>
            `;
            div.onclick = function(ev) {
                ev.preventDefault();
                map.locate({ setView: true, maxZoom: 17 });
            };
            return div;
        };
        locateControl.addTo(map);

        // 4. Custom Icon Factory for Categories
        function getCategoryIcon(cat) {
            let color = '#064E3B';
            let iconSvg = '';

            if (cat === 'Pemerintahan') {
                color = '#064E3B';
                iconSvg = `<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>`;
            } else if (cat === 'Agrowisata & SDA') {
                color = '#0D9488';
                iconSvg = `<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;
            } else if (cat === 'Kesehatan') {
                color = '#E11D48';
                iconSvg = `<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>`;
            } else if (cat === 'Pendidikan') {
                color = '#2563EB';
                iconSvg = `<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>`;
            } else if (cat === 'UMKM & Ekonomi') {
                color = '#D97706';
                iconSvg = `<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>`;
            } else {
                color = '#15803D';
                iconSvg = `<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>`;
            }

            return L.divIcon({
                className: 'custom-div-pin',
                html: `
                    <div style="background-color: ${color}; width: 34px; height: 34px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.3); border: 2.5px solid #ffffff;">
                        <div style="transform: rotate(45deg); display: flex; align-items: center; justify-content: center;">
                            ${iconSvg}
                        </div>
                    </div>
                `,
                iconSize: [34, 34],
                iconAnchor: [17, 34],
                popupAnchor: [0, -34]
            });
        }

        // 5. Markers & Category Layer Groups (production_locations)
        window.mapMarkers = {};
        const rawLocations = {{ Js::from($locations) }};
        const categoryLayers = {
            'Pemerintahan': L.layerGroup().addTo(map),
            'Agrowisata & SDA': L.layerGroup().addTo(map),
            'Kesehatan': L.layerGroup().addTo(map),
            'Pendidikan': L.layerGroup().addTo(map),
            'UMKM & Ekonomi': L.layerGroup().addTo(map),
            'Umum': L.layerGroup().addTo(map)
        };

        rawLocations.forEach(function(loc) {
            if (loc.latitude && loc.longitude) {
                const cat = loc.category || 'Umum';
                const icon = getCategoryIcon(cat);

                const photoHtml = loc.image_url ? `
                    <div style="width: 100%; height: 128px; border-radius: 8px; overflow: hidden; margin-bottom: 10px; background: #f1f5f9; border: 1px solid #e2e8f0;">
                        <img src="${loc.image_url}" alt="${loc.name}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.parentElement.style.display='none'">
                    </div>
                ` : '';

                const popupHtml = `
                    <div style="font-family: inherit; width: 280px; padding: 14px;">
                        ${photoHtml}
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                            <span style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; background: #ECFDF5; color: #064E3B; padding: 3px 8px; border-radius: 9999px;">
                                ${cat}
                            </span>
                            ${loc.is_open_visit ? '<span style="font-size: 10px; font-weight: 600; color: #15803D;">● Terbuka</span>' : ''}
                        </div>
                        <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0; line-height: 1.3;">
                            ${loc.name}
                        </h4>
                        <p style="font-size: 11px; color: #64748b; margin: 0 0 10px 0; line-height: 1.4;">
                            ${loc.address}
                        </p>
                        ${loc.main_products ? `<div style="font-size: 11px; color: #334155; margin-bottom: 8px;"><strong>Layanan:</strong> ${loc.main_products}</div>` : ''}
                        <div style="display: flex; gap: 6px; margin-top: 10px;">
                            <a href="https://maps.google.com/?q=${loc.latitude},${loc.longitude}" target="_blank" 
                               style="flex: 1; text-align: center; background: #064E3B; color: #ffffff; text-decoration: none; padding: 6px 10px; border-radius: 6px; font-size: 11px; font-weight: 600;">
                                Buka Rute
                            </a>
                            ${loc.phone ? `
                                <a href="https://wa.me/${loc.phone.replace(/[^0-9]/g, '')}" target="_blank"
                                   style="text-align: center; background: #10B981; color: #ffffff; text-decoration: none; padding: 6px 10px; border-radius: 6px; font-size: 11px; font-weight: 600;">
                                    Kontak
                                </a>
                            ` : ''}
                        </div>
                    </div>
                `;

                const marker = L.marker([loc.latitude, loc.longitude], { icon: icon, zIndexOffset: 1000 })
                    .bindPopup(popupHtml, { maxWidth: 300, minWidth: 260 });
                window.mapMarkers[loc.id] = marker;

                if (categoryLayers[cat]) {
                    categoryLayers[cat].addLayer(marker);
                } else {
                    categoryLayers['Umum'].addLayer(marker);
                }
            }
        });

        // 6. Smart Auto-Load GeoJSON Renderer (Kompatibel Export ArcGIS)
        const geoJsonLayersList = {{ Js::from($geoJsonLayers ?? []) }};
        const geoJsonOverlayMaps = {};
        const blockPalette = ['#10B981', '#0D9488', '#3B82F6', '#8B5CF6', '#F59E0B', '#EC4899', '#14B8A6', '#6366F1', '#84CC16'];

        function escapeHtml(val) {
            if (val === null || val === undefined) return '';
            return String(val)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        const ignoredGisKeys = new Set([
            'OBJECTID', 'OBJECTID_1', 'FID', 'FID_1',
            'SHAPE_LENGTH', 'SHAPE_AREA', 'SHAPE_LENG', 'SHAPE__AREA', 'SHAPE__LENGTH',
            'GLOBALID', 'TIPE_FITUR', 'FILLCOLOR'
        ]);

        const labelAliasMap = {
            'NAMOBJ': 'Nama Objek',
            'WADMRW': 'Wilayah RW',
            'WADMRT': 'Wilayah RT',
            'WADMKD': 'Desa / Kelurahan',
            'WADMKC': 'Kecamatan',
            'WADMKK': 'Kabupaten / Kota',
            'WADMPR': 'Provinsi',
            'KETERANGAN': 'Keterangan',
            'REMARK': 'Catatan',
            'LUASWH': 'Luas Resmi',
            'kode_rw': 'Kode RW',
            'dusun': 'Dusun',
            'DUSUN': 'Dusun',
            'kampung': 'Kampung',
            'KAMPUNG': 'Kampung',
            'jumlah_rt': 'Jumlah RT',
            'JUMLAH_RT': 'Jumlah RT',
            'dasar_hukum': 'Dasar Hukum',
            'luas': 'Luas Wilayah',
            'ketinggian': 'Ketinggian',
            'kode_wilayah': 'Kode Wilayah',
            'kecamatan': 'Kecamatan',
            'kabupaten': 'Kabupaten',
            'provinsi': 'Provinsi',
            'batas_utara': 'Batas Utara',
            'batas_selatan': 'Batas Selatan',
            'batas_timur': 'Batas Timur',
            'batas_barat': 'Batas Barat'
        };

        function formatAttributeLabel(key) {
            if (labelAliasMap[key]) return labelAliasMap[key];
            return key.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
        }

        function isDivisionPolygon(p) {
            return !!(p.tipe_fitur === 'wilayah_rw' || p.kode_rw || p.WADMRW || p.RW || p.DUSUN || p.dusun);
        }

        function isBoundaryPolygon(p, filename) {
            if (isDivisionPolygon(p)) return false;
            const lowerFile = (filename || '').toLowerCase();
            return !!(
                p.tipe_fitur === 'batas_desa' ||
                lowerFile.includes('batas') ||
                lowerFile.includes('desa') ||
                (p.nama && String(p.nama).toLowerCase().includes('batas')) ||
                (p.NAMOBJ && String(p.NAMOBJ).toLowerCase().includes('batas'))
            );
        }

        function buildGeoJsonPopup(feature, layerInfo) {
            const p = feature.properties || {};
            const geomType = feature.geometry ? feature.geometry.type : '';

            const primaryTitle = p.NAMOBJ || p.nama || p.NAMA || p.name || p.NAME || p.kode_rw || p.WADMRW || (p.RW ? 'RW ' + p.RW : null) || p.dusun || p.DUSUN || p.REMARK || layerInfo.name;
            const badgeText = isBoundaryPolygon(p, layerInfo.filename)
                ? 'Batas Wilayah'
                : (p.dusun || p.DUSUN || p.WADMKD || layerInfo.name);
            const isBoundary = isBoundaryPolygon(p, layerInfo.filename);

            // Calculate polygon area using Turf.js
            let areaHaHtml = '';
            if ((geomType === 'Polygon' || geomType === 'MultiPolygon') && typeof turf !== 'undefined') {
                try {
                    const areaSqm = turf.area(feature);
                    if (areaSqm > 0) {
                        const areaHa = (areaSqm / 10000).toLocaleString('id-ID', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                        areaHaHtml = `
                            <tr style="border-bottom: 1px solid #E2E8F0; background: #ECFDF5;">
                                <td style="padding: 5px 8px; font-weight: 700; color: #064E3B; width: 42%;">Luas Poligon</td>
                                <td style="padding: 5px 8px; font-weight: 800; color: #064E3B;">${areaHa} Ha</td>
                            </tr>
                        `;
                    }
                } catch (e) {
                    console.warn('Turf area calculation skipped:', e);
                }
            }

            // Build concise attribute rows filtering out internal GIS keys
            const rowsHtml = [];
            Object.entries(p).forEach(function([key, val]) {
                if (val === null || val === undefined || String(val).trim() === '') return;
                if (ignoredGisKeys.has(key.toUpperCase())) return;
                // Skip duplicating primary title if key is purely the title
                if ((key === 'nama' || key === 'NAMOBJ' || key === 'NAMA') && String(val) === String(primaryTitle)) return;

                rowsHtml.push(`
                    <tr style="border-bottom: 1px solid #F1F5F9;">
                        <td style="padding: 4px 8px; font-weight: 600; color: #475569; vertical-align: top; width: 42%;">${escapeHtml(formatAttributeLabel(key))}</td>
                        <td style="padding: 4px 8px; color: #0f172a; vertical-align: top;">${escapeHtml(val)}</td>
                    </tr>
                `);
            });

            const tableHtml = (areaHaHtml || rowsHtml.length > 0) ? `
                <div style="margin-top: 8px; border: 1px solid #E2E8F0; border-radius: 8px; overflow: hidden; max-height: 200px; overflow-y: auto; background: #FFFFFF;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 11px;">
                        ${areaHaHtml}
                        ${rowsHtml.join('')}
                    </table>
                </div>
            ` : '';

            return `
                <div style="font-family: inherit; width: 300px; padding: 14px; background: #ffffff;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 6px; margin-bottom: 6px;">
                        <span style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; background: ${isBoundary ? '#FEE2E2' : '#ECFDF5'}; color: ${isBoundary ? '#DC2626' : '#064E3B'}; padding: 3px 8px; border-radius: 9999px;">
                            ${escapeHtml(badgeText)}
                        </span>
                        <span style="font-size: 10px; color: #64748b; font-weight: 600;">${escapeHtml(layerInfo.name)}</span>
                    </div>
                    <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0; line-height: 1.35;">
                        ${escapeHtml(primaryTitle)}
                    </h4>
                    ${tableHtml}
                </div>
            `;
        }

        function keepDatabaseMarkersOnTop() {
            Object.values(categoryLayers).forEach(function(catLayer) {
                catLayer.eachLayer(function(m) {
                    if (m.setZIndexOffset) m.setZIndexOffset(1000);
                });
            });
        }

        // Register a Leaflet LayerGroup for every discovered GeoJSON file synchronously
        const geoJsonGroupEntries = geoJsonLayersList.map(function(layerInfo) {
            const lg = L.layerGroup().addTo(map);
            const isBatasFile = (layerInfo.filename || '').toLowerCase().includes('batas');
            const label = (isBatasFile ? '🛑 ' : '🗺️ ') + layerInfo.name;
            geoJsonOverlayMaps[label] = lg;
            return { layerInfo, lg };
        });

        // Fetch & render each GeoJSON file intelligently
        Promise.all(geoJsonGroupEntries.map(function({ layerInfo, lg }) {
            return fetch(layerInfo.url)
                .then(res => {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(data => {
                    if (!data) return;

                    let polyColorIdx = 0;
                    const geoLayer = L.geoJSON(data, {
                        style: function(feature) {
                            const p = feature.properties || {};
                            const geomType = feature.geometry ? feature.geometry.type : '';

                            // LineString / MultiLineString (Jalan, Sungai, Irigasi)
                            if (geomType === 'LineString' || geomType === 'MultiLineString') {
                                const lowerName = (layerInfo.filename + ' ' + (p.NAMOBJ || p.nama || '')).toLowerCase();
                                let lineColor = '#15803D';
                                if (lowerName.includes('sungai') || lowerName.includes('irigasi') || lowerName.includes('air')) {
                                    lineColor = '#0284C7';
                                } else if (lowerName.includes('jalan') || lowerName.includes('akses')) {
                                    lineColor = '#F59E0B';
                                }
                                return {
                                    color: p.stroke || lineColor,
                                    weight: 3.5,
                                    opacity: 0.9
                                };
                            }

                            // Boundary Polygon (Batas Desa) — fill: false agar klik di dalam poligon menembus ke layer RW di bawahnya
                            if (isBoundaryPolygon(p, layerInfo.filename)) {
                                return {
                                    color: '#DC2626',
                                    weight: 3.5,
                                    dashArray: '8, 6',
                                    fill: false
                                };
                            }

                            // Division / Land-use Polygon
                            const fillCol = p.fillColor || blockPalette[polyColorIdx++ % blockPalette.length];
                            return {
                                fillColor: fillCol,
                                fillOpacity: 0.35,
                                color: '#FFFFFF',
                                weight: 1.5
                            };
                        },
                        pointToLayer: function(feature, latlng) {
                            return L.circleMarker(latlng, {
                                radius: 7,
                                fillColor: '#EAB308',
                                color: '#064E3B',
                                weight: 2.5,
                                opacity: 1,
                                fillOpacity: 0.92
                            });
                        },
                        onEachFeature: function(feature, layer) {
                            const p = feature.properties || {};
                            const geomType = feature.geometry ? feature.geometry.type : '';

                            // Permanent center label for non-boundary polygons
                            if ((geomType === 'Polygon' || geomType === 'MultiPolygon') && !isBoundaryPolygon(p, layerInfo.filename)) {
                                const tooltipLabel = p.kode_rw || p.WADMRW || (p.RW ? 'RW ' + p.RW : '') || p.NAMOBJ || p.nama || p.NAMA || p.dusun || p.DUSUN;
                                if (tooltipLabel) {
                                    layer.bindTooltip(String(tooltipLabel), {
                                        permanent: true,
                                        direction: 'center',
                                        className: 'rw-label-tooltip'
                                    });
                                }

                                // Gold hover border highlight
                                layer.on({
                                    mouseover: function(e) {
                                        e.target.setStyle({
                                            fillOpacity: 0.55,
                                            color: '#EAB308',
                                            weight: 2.5
                                        });
                                    },
                                    mouseout: function(e) {
                                        geoLayer.resetStyle(e.target);
                                    }
                                });
                            } else if (geomType === 'LineString' || geomType === 'MultiLineString') {
                                layer.on({
                                    mouseover: function(e) {
                                        e.target.setStyle({
                                            color: '#EAB308',
                                            weight: 5
                                        });
                                    },
                                    mouseout: function(e) {
                                        geoLayer.resetStyle(e.target);
                                    }
                                });
                            }

                            const popupHtml = buildGeoJsonPopup(feature, layerInfo);
                            layer.bindPopup(popupHtml, { maxWidth: 320, minWidth: 260 });
                        }
                    });

                    geoLayer.addTo(lg);
                    if (geoLayer.bringToBack) {
                        geoLayer.bringToBack();
                    }
                    keepDatabaseMarkersOnTop();
                })
                .catch(err => {
                    console.warn('Gagal memuat layer GeoJSON ' + layerInfo.filename + ':', err);
                });
        }));

        // Dynamic zoom label visibility: hide labels when zoomed out far to avoid clutter
        map.on('zoomend', function() {
            const currentZoom = map.getZoom();
            const tooltips = document.querySelectorAll('.rw-label-tooltip');
            tooltips.forEach(function(el) {
                if (currentZoom < 13) {
                    el.style.opacity = '0';
                    el.style.pointerEvents = 'none';
                } else {
                    el.style.opacity = '1';
                }
            });
        });

        // 7. Layer Switcher (Basemap & Overlays)
        const baseMaps = {
            "Google Hybrid (Satelit + Jalan)": googleHybrid,
            "Esri World Imagery (Citra Satelit)": esriWorldImagery,
            "OpenStreetMap (Peta Jalan)": osmStandard,
            "Google Satellite (Satelit Murni)": googleSatellite
        };

        const overlayMaps = Object.assign({}, geoJsonOverlayMaps, {
            "🏛️ Pemerintahan": categoryLayers['Pemerintahan'],
            "🌲 Agrowisata & SDA": categoryLayers['Agrowisata & SDA'],
            "🏥 Kesehatan": categoryLayers['Kesehatan'],
            "🎓 Pendidikan": categoryLayers['Pendidikan'],
            "🛍️ UMKM & Ekonomi": categoryLayers['UMKM & Ekonomi']
        });

        L.control.layers(baseMaps, overlayMaps, { collapsed: true, position: 'topright' }).addTo(map);

        // Helper to toggle category when pill clicked
        window.toggleCategoryLayer = function(cat) {
            if (cat === 'all') {
                Object.values(categoryLayers).forEach(layer => {
                    if (!map.hasLayer(layer)) map.addLayer(layer);
                });
            } else {
                Object.keys(categoryLayers).forEach(key => {
                    if (key === cat) {
                        if (!map.hasLayer(categoryLayers[key])) map.addLayer(categoryLayers[key]);
                    }
                });
            }
        };

        // 8. Deep Linking with URL parameters (?lat=...&lng=...&zoom=18)
        const urlParams = new URLSearchParams(window.location.search);
        const pLat = urlParams.get('lat');
        const pLng = urlParams.get('lng');
        const pZoom = urlParams.get('zoom') || 17;

        if (pLat && pLng) {
            const targetLat = parseFloat(pLat);
            const targetLng = parseFloat(pLng);

            setTimeout(function() {
                map.flyTo([targetLat, targetLng], parseInt(pZoom), {
                    animate: true,
                    duration: 1.5
                });

                setTimeout(function() {
                    let popupOpened = false;
                    Object.values(window.mapMarkers || {}).forEach(function(marker) {
                        if (!popupOpened && marker.getLatLng) {
                            const ll = marker.getLatLng();
                            if (Math.abs(ll.lat - targetLat) < 0.0006 && Math.abs(ll.lng - targetLng) < 0.0006) {
                                marker.openPopup();
                                popupOpened = true;
                            }
                        }
                    });
                }, 1650);
            }, 600);
        }
    });
</script>
@endpush
