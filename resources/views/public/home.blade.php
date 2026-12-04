@extends('layouts.public')

@section('title', 'Virtual Tour 360° — Desa Cipetir, Kab. Sukabumi')
@section('meta_description', $activeTour ? Str::limit($activeTour->description, 155) : 'Rasakan pengalaman eksplorasi interaktif melalui tur virtual 360° Desa Cipetir, Kecamatan Kadudampit, Kabupaten Sukabumi.')
@section('hide_footer', 'true')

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

<div class="relative w-full h-screen overflow-hidden bg-[#111827] select-none"
     x-data="{
         started: false,
         selectedTour: @js($initialTourId),
         currentTourUrl: @js($initialTourUrl),
         currentTitle: @js($initialTitle),
         tours: {{ Js::from($tours) }},
         iframeLoaded: false,
         init() {
             this.$watch('started', (value) => {
                 this.$dispatch('virtual-tour-started', { started: value });
             });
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
         1. BACKGROUND PANORAMA 360° INTERAKTIF (100vh)
         ============================================================ --}}
    @if($activeTour && $activeTour->is_active && $tourConfig)
        {{-- Pannellum Mode --}}
        <div x-data="virtualTour360()" x-init="init()" class="fixed inset-0 w-full h-screen z-0">
            <div id="cipetir-panorama" class="w-full h-full"></div>
        </div>
    @elseif($activeTour && $activeTour->is_active)
        {{-- Marzipano / Iframe Mode Fullscreen --}}
        <iframe
            id="marzipano-iframe"
            :src="currentTourUrl"
            class="fixed inset-0 w-full h-screen z-0 border-0 block"
            frameborder="0"
            allow="fullscreen; gyroscope; accelerometer"
            allowfullscreen
            :title="currentTitle"
            @load="iframeLoaded = true"
        ></iframe>
    @else
        {{-- Fallback Gradient jika belum ada tour aktif --}}
        <div class="fixed inset-0 w-full h-screen z-0 bg-gradient-to-br from-[#111827] via-[#064E3B] to-[#15803D]"></div>
    @endif

    {{-- ============================================================
         2. LAPISAN VIGNETTE GELAP-HIJAU LEMBUT (pointer-events-none)
         ============================================================ --}}
    <div class="fixed inset-0 z-10 bg-gradient-to-b from-[#111827]/65 via-[#064E3B]/45 to-[#111827]/75 pointer-events-none transition-opacity duration-500"
         x-show="!started"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
    </div>

    {{-- Vignette tepi halus saat eksplorasi aktif agar kontrol terbaca --}}
    <div class="fixed inset-0 z-10 bg-gradient-to-t from-[#111827]/60 via-transparent to-transparent pointer-events-none transition-opacity duration-500"
         x-show="started"
         x-cloak
         x-transition.opacity>
    </div>

    {{-- ============================================================
         3. HERO OVERLAY DI TENGAH LAYAR (started === false)
         ============================================================ --}}
    <div class="fixed inset-0 z-20 flex items-center justify-center px-4 sm:px-6 pointer-events-none"
         x-show="!started"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-250"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95">

        <div class="max-w-3xl mx-auto text-center pointer-events-auto">
            {{-- Pill Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/25 text-[#FACC15] text-xs font-bold tracking-widest uppercase mb-6 shadow-lg">
                <span>▷</span>
                <span>VIRTUAL TOUR 360° DESA CIPETIR</span>
            </div>

            {{-- Judul Besar Bertingkat --}}
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight leading-[1.1] drop-shadow-xl">
                <span class="block text-white">Jelajahi Keindahan</span>
                <span class="block text-[#EAB308] mt-1">Desa Cipetir</span>
            </h1>

            {{-- Subjudul Deskripsi --}}
            <p class="mt-5 text-sm sm:text-base md:text-lg text-white/90 max-w-2xl mx-auto leading-relaxed drop-shadow">
                Rasakan pengalaman eksplorasi interaktif melalui tur virtual 360° Desa Cipetir, Kecamatan Kadudampit. Jelajahi panorama kaki Gunung Gede Pangrango, sumber mata air, dan sudut desa dari mana saja.
            </p>

            {{-- Dua Tombol CTA Berdampingan --}}
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
                <button type="button"
                        @click="started = true"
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

    {{-- ============================================================
         4. KONTROL MELAYANG BAWAH LAYAR
         ============================================================ --}}
    {{-- State A: started === false -> Petunjuk halus --}}
    <div class="fixed bottom-6 inset-x-0 z-20 flex justify-center px-4 pointer-events-none"
         x-show="!started"
         x-transition.opacity>
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#111827]/50 backdrop-blur-md border border-white/15 text-xs text-white/80 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#EAB308]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
            </svg>
            <span>Drag untuk menjelajah panorama 360°</span>
        </div>
    </div>

    {{-- State B: started === true -> Bar kontrol melayang ringkas --}}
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
            {{-- Pilihan Lokasi Panorama (jika > 1 tour aktif) --}}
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

            {{-- Tombol Tampilkan Info --}}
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
