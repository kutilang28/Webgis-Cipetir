@extends('layouts.public')

@section('title', 'Virtual Tour 360° — Desa Cipetir, Kab. Sukabumi')
@section('meta_description', $activeTour ? Str::limit($activeTour->description, 155) : 'Rasakan pengalaman eksplorasi interaktif melalui tur virtual 360° Desa Cipetir, Kecamatan Kadudampit, Kabupaten Sukabumi.')

@push('head')
    @if($tourConfig)
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css">
        <style>
            .pnlm-controls-container,
            .pnlm-compass,
            .pnlm-panorama-info { display: none !important; }
            #cipetir-panorama .pnlm-load-box { background: rgba(6, 78, 59, 0.85); border-radius: 1rem; }
        </style>
    @endif
@endpush

@section('content')

@php
    $initialTourUrl = $activeTour?->effective_tour_url ?? '/vt360/index.html';
    $initialTourId  = $activeTour?->id;
    $initialTitle   = $activeTour?->title ?? 'Virtual Tour 360° Desa Cipetir';
@endphp

<div x-data="{
         started: false,
         selectedTour: @js($initialTourId),
         currentTourUrl: @js($initialTourUrl),
         currentTitle: @js($initialTitle),
         tours: {{ Js::from($tours) }},
         iframeLoaded: false,
         init() {
             this.$watch('started', (value) => {
                 this.$dispatch('virtual-tour-started', { started: value });
                 document.body.classList.toggle('overflow-hidden', value);
                 if (value) {
                     window.scrollTo({ top: 0, behavior: 'auto' });
                 }
             });
         },
         startTour() {
             window.scrollTo({ top: 0, behavior: 'smooth' });
             this.started = true;
         },
         scrollToInfo() {
             const el = document.getElementById('tentang-desa');
             if (el) el.scrollIntoView({ behavior: 'smooth' });
         },
         selectTour(tour) {
             if (!tour || this.selectedTour === tour.id) return;
             this.selectedTour = tour.id;
             this.currentTitle = tour.title;
             const nextUrl = tour.effective_tour_url || tour.tour_url || '/vt360/index.html';
             this.iframeLoaded = false;
             this.currentTourUrl = nextUrl;
         }
     }">

    {{-- ============================================================
         SECTION 1: HERO PANORAMA 360° INTERAKTIF (100vh)
         ============================================================ --}}
    <section class="relative w-full h-screen overflow-hidden bg-[#111827] select-none"
             :class="started ? 'fixed inset-0 z-30' : 'relative'">

        {{-- 1. Background Panorama 360° --}}
        @if($activeTour && $activeTour->is_active && $tourConfig)
            <div x-data="virtualTour360()" x-init="init()" class="absolute inset-0 w-full h-full z-0">
                <div id="cipetir-panorama" class="w-full h-full"></div>
            </div>
        @elseif($activeTour && $activeTour->is_active)
            <iframe
                id="marzipano-iframe"
                :src="currentTourUrl"
                class="absolute inset-0 w-full h-full z-0 border-0 block"
                frameborder="0"
                allow="fullscreen; gyroscope; accelerometer"
                allowfullscreen
                :title="currentTitle"
                @load="iframeLoaded = true"
            ></iframe>
        @else
            <div class="absolute inset-0 w-full h-full z-0 bg-gradient-to-br from-[#111827] via-[#064E3B] to-[#15803D]"></div>
        @endif

        {{-- 2. Lapisan Vignette Gelap-Hijau Lembut (pointer-events-none) --}}
        <div class="absolute inset-0 z-10 bg-gradient-to-b from-[#111827]/65 via-[#064E3B]/45 to-[#111827]/75 pointer-events-none transition-opacity duration-500"
             x-show="!started"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
        </div>

        <div class="absolute inset-0 z-10 bg-gradient-to-t from-[#111827]/60 via-transparent to-transparent pointer-events-none transition-opacity duration-500"
             x-show="started"
             x-cloak
             x-transition.opacity>
        </div>

        {{-- 3. Hero Overlay di Tengah Layar (started === false) --}}
        <div class="absolute inset-0 z-20 flex items-center justify-center px-4 sm:px-6 pointer-events-none"
             x-show="!started"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-250"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">

            <div class="max-w-3xl mx-auto text-center pointer-events-auto">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/25 text-[#FACC15] text-xs font-bold tracking-widest uppercase mb-6 shadow-lg">
                    <span>▷</span>
                    <span>VIRTUAL TOUR 360° DESA CIPETIR</span>
                </div>

                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight leading-[1.1] drop-shadow-xl">
                    <span class="block text-white">Jelajahi Keindahan</span>
                    <span class="block text-[#EAB308] mt-1">Desa Cipetir</span>
                </h1>

                <p class="mt-5 text-sm sm:text-base md:text-lg text-white/90 max-w-2xl mx-auto leading-relaxed drop-shadow">
                    Rasakan pengalaman eksplorasi interaktif melalui tur virtual 360° Desa Cipetir, Kecamatan Kadudampit. Jelajahi panorama kaki Gunung Gede Pangrango, sumber mata air, dan sudut desa dari mana saja.
                </p>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
                    <button type="button"
                            @click="startTour()"
                            class="px-7 py-3.5 rounded-full bg-[#EAB308] hover:bg-[#FACC15] text-[#111827] font-semibold text-sm sm:text-base shadow-xl transition-all duration-200 transform hover:-translate-y-0.5 inline-flex items-center gap-2 cursor-pointer">
                        <span>Mulai Virtual Tour</span>
                        <span class="text-xs">▶</span>
                    </button>

                    <a href="{{ route('webgis') }}"
                       class="px-7 py-3.5 rounded-full bg-[#111827]/50 hover:bg-[#064E3B]/80 text-white font-semibold text-sm sm:text-base border border-white/30 backdrop-blur-sm shadow-xl transition-all duration-200 transform hover:-translate-y-0.5 inline-flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#FACC15]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        <span>Peta WebGIS</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- 4. Petunjuk Scroll & Drag Bawah Layar (started === false) --}}
        <div class="absolute bottom-6 inset-x-0 z-20 flex flex-col items-center gap-2 px-4 pointer-events-none"
             x-show="!started"
             x-transition.opacity>
            <button type="button"
                    @click="scrollToInfo()"
                    class="pointer-events-auto inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#111827]/55 hover:bg-[#064E3B]/85 backdrop-blur-md border border-white/20 text-xs text-white/90 shadow-md transition-colors cursor-pointer">
                <span>Scroll untuk Mengenal Desa Cipetir</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#FACC15] animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </button>
        </div>

        {{-- 5. Bar Kontrol Melayang Bawah Layar (started === true) --}}
        <div class="fixed bottom-5 inset-x-0 z-30 flex justify-center px-4 pointer-events-none"
             x-show="started"
             x-cloak
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 translate-y-3"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-3">
            <div class="pointer-events-auto flex flex-wrap items-center justify-center gap-2 bg-[#111827]/80 backdrop-blur-md border border-white/20 rounded-full px-3 py-2 shadow-2xl max-w-full">
                <template x-if="tours.length > 1">
                    <div class="flex items-center gap-1.5 overflow-x-auto max-w-[70vw] sm:max-w-lg no-scrollbar">
                        <template x-for="tour in tours" :key="tour.id">
                            <button type="button"
                                    @click="selectTour(tour)"
                                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all shrink-0 cursor-pointer"
                                    :class="selectedTour === tour.id
                                        ? 'bg-[#EAB308] text-[#111827] font-bold shadow-sm'
                                        : 'bg-white/10 text-white/90 hover:bg-white/20'">
                                <span x-text="tour.title"></span>
                            </button>
                        </template>
                    </div>
                </template>

                <template x-if="tours.length > 1">
                    <span class="hidden sm:inline-block w-px h-5 bg-white/20 mx-1"></span>
                </template>

                <button type="button"
                        @click="started = false"
                        class="px-4 py-1.5 rounded-full bg-[#064E3B] hover:bg-[#15803D] text-white text-xs font-semibold border border-[#EAB308]/40 transition-all inline-flex items-center gap-1.5 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#FACC15]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Tampilkan Info</span>
                </button>
            </div>
        </div>
    </section>

    {{-- ============================================================
         SECTION 2: SOROTAN TENTANG DESA CIPETIR (Editorial Card Style)
         ============================================================ --}}
    <section id="tentang-desa"
             x-show="!started"
             class="relative bg-gradient-to-b from-[#FAF8F2] via-[#F7F3E8] to-[#F8FAFC] py-20 sm:py-28 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            {{-- Eyebrow Pill dengan garis horizontal kiri-kanan --}}
            <div class="flex items-center justify-center gap-4 mb-10">
                <span class="h-px w-12 sm:w-20 bg-[#C7B37C]/60"></span>
                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#F2EBD5] border border-[#DFD1A7] text-[11px] font-bold tracking-[0.2em] uppercase text-[#064E3B]">
                    <span class="text-[#EAB308]">✦</span>
                    <span>Tentang Desa Cipetir</span>
                </span>
                <span class="h-px w-12 sm:w-20 bg-[#C7B37C]/60"></span>
            </div>

            {{-- Feature Info Card --}}
            <div class="relative bg-white/95 rounded-3xl border border-[#E6DEC5] shadow-[0_24px_60px_-24px_rgba(6,78,59,0.14)] px-6 sm:px-14 py-12 sm:py-16 text-center">
                <div class="mx-auto mb-6 w-12 h-12 rounded-2xl bg-[#064E3B]/8 border border-[#064E3B]/15 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#064E3B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                    </svg>
                </div>

                <h2 class="text-2xl sm:text-3xl md:text-[2.1rem] font-bold text-[#111827] leading-snug tracking-tight">
                    Desa Sejuk di Kaki Gunung Gede Pangrango
                </h2>

                <p class="mt-6 text-base sm:text-lg md:text-[1.15rem] text-slate-700 leading-relaxed max-w-2xl mx-auto">
                    Terletak di Kecamatan Kadudampit, Kabupaten Sukabumi, Desa Cipetir memiliki luas wilayah
                    <strong class="font-semibold text-[#064E3B]">917,00 Hektar</strong> pada ketinggian rata-rata
                    <strong class="font-semibold text-[#064E3B]">757 mdpl</strong> dengan suhu sejuk sekitar
                    <strong class="font-semibold text-[#064E3B]">26°C</strong>. Kekayaan
                    <strong class="font-semibold text-[#064E3B]">30 sumber mata air alami</strong> serta bentang
                    persawahan hijau menjadikan desa ini potensial untuk pertanian, konservasi alam, dan wisata desa.
                </p>
            </div>
        </div>
    </section>

    {{-- ============================================================
         SECTION 3: RINGKASAN GEOGRAFIS, BATAS WILAYAH & CTA
         ============================================================ --}}
    <section x-show="!started"
             class="bg-[#F8FAFC] pb-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto space-y-8">
            {{-- 4 Kartu Statistik Utama --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 text-center">
                    <span class="text-xs font-medium text-slate-500 block mb-1.5">Total Luas Wilayah</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#064E3B]">
                        917,00 <span class="text-xs font-bold text-[#15803D]">Ha</span>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 text-center">
                    <span class="text-xs font-medium text-slate-500 block mb-1.5">Ketinggian Rata-rata</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#064E3B]">
                        757 <span class="text-xs font-bold text-[#15803D]">mdpl</span>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 text-center">
                    <span class="text-xs font-medium text-slate-500 block mb-1.5">Mata Air Alami</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#064E3B]">
                        30 <span class="text-xs font-bold text-[#15803D]">Titik</span>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 text-center">
                    <span class="text-xs font-medium text-slate-500 block mb-1.5">Panorama 360°</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#064E3B]">
                        12 <span class="text-xs font-bold text-[#15803D]">Lokasi</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

@if($tourConfig)
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>
    <script>
        function virtualTour360() {
            return {
                viewer: null,
                config: @json($tourConfig),
                init() {
                    this.viewer = pannellum.viewer('cipetir-panorama', this.config);
                }
            };
        }
    </script>
@endpush
@endif

@endsection
