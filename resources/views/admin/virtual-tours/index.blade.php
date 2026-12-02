@extends('layouts.admin')

@section('title', 'Kelola Virtual Tour 360°')

@section('breadcrumb')
    <li><span class="text-primary font-medium">Virtual Tour 360°</span></li>
@endsection

@section('content')
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold font-serif text-base-content">Kelola Virtual Tour 360°</h1>
            <p class="text-xs text-base-content/60 font-sans">Kelola titik lokasi panorama 360° dan integrasi tur virtual Marzipano Desa Cipetir</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                Lihat di Web Publik
            </a>
            <a href="{{ route('admin.virtual-tours.create') }}" class="btn btn-primary text-white btn-sm gap-2 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Tour 360°
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="card bg-base-100 border border-base-300 shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-base-content/60 uppercase tracking-wider">Total Tour 360°</div>
                    <div class="text-2xl font-bold text-primary mt-1">{{ $stats['total'] }}</div>
                </div>
                <div class="p-3 bg-primary/10 rounded-xl text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.6 9h16.8M3.6 15h16.8" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="card bg-base-100 border border-base-300 shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-base-content/60 uppercase tracking-wider">Status Aktif</div>
                    <div class="text-2xl font-bold text-success mt-1">{{ $stats['active'] }}</div>
                </div>
                <div class="p-3 bg-success/10 rounded-xl text-success">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="card bg-base-100 border border-base-300 shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-base-content/60 uppercase tracking-wider">Nonaktif</div>
                    <div class="text-2xl font-bold text-warning mt-1">{{ $stats['inactive'] }}</div>
                </div>
                <div class="p-3 bg-warning/10 rounded-xl text-warning">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="card bg-base-100 border border-base-300 shadow-sm mb-6">
        <div class="card-body p-4">
            <form action="{{ route('admin.virtual-tours.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="form-control flex-1">
                    <div class="relative w-full">
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Cari judul tour, path URL, atau deskripsi..."
                               class="input input-bordered input-sm w-full pr-10" />
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                    </div>
                </div>

                <div class="form-control w-full sm:w-44">
                    <select name="status" onchange="this.form.submit()" class="select select-bordered select-sm w-full">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hanya Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Hanya Nonaktif</option>
                    </select>
                </div>

                @if(request()->hasAny(['q', 'status']))
                    <a href="{{ route('admin.virtual-tours.index') }}" class="btn btn-ghost btn-sm text-error">
                        Reset Filter
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- Table / Card List --}}
    <div class="card bg-base-100 border border-base-300 shadow-sm">
        <div class="card-body p-0">
            @if($tours->isEmpty())
                <div class="text-center py-12 px-4">
                    <div class="w-16 h-16 rounded-full bg-primary/10 text-primary flex items-center justify-center mx-auto mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-base text-base-content mb-1">Belum Ada Virtual Tour 360°</h3>
                    <p class="text-xs text-base-content/60 max-w-sm mx-auto mb-4">
                        Tambahkan lokasi tur virtual baru atau unggah hasil ekspor Marzipano Tool untuk menampilkan panorama 360° Desa Cipetir.
                    </p>
                    <a href="{{ route('admin.virtual-tours.create') }}" class="btn btn-primary btn-sm text-white gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Tour Sekarang
                    </a>
                </div>
            @else
                <div class="w-full overflow-x-auto">
                    <table class="table table-zebra w-full text-sm">
                        <thead>
                            <tr class="bg-base-200/60 text-base-content/70 text-xs">
                                <th class="w-12 text-center">Urutan</th>
                                <th class="w-24">Thumbnail</th>
                                <th>Judul Tour & Info</th>
                                <th>Path / URL Panorama</th>
                                <th class="text-center">Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tours as $tour)
                                <tr class="hover:bg-base-200/40 transition-colors">
                                    {{-- Sort Order --}}
                                    <td class="text-center font-bold text-base-content/70 whitespace-nowrap">
                                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-xs font-mono bg-base-200 text-base-content/80">{{ $tour->sort_order }}</span>
                                    </td>

                                    {{-- Thumbnail --}}
                                    <td>
                                        <div class="w-20 h-14 rounded-lg overflow-hidden bg-base-300 border border-base-200 shadow-sm relative group flex items-center justify-center">
                                            @if($tour->thumbnail_url)
                                                <img src="{{ $tour->thumbnail_url }}" alt="{{ $tour->title }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="flex flex-col items-center justify-center text-base-content/40 text-[10px]">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#15803D]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.6 9h16.8M3.6 15h16.8" />
                                                    </svg>
                                                    <span class="font-bold text-[9px] mt-0.5">360°</span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Title & Info --}}
                                    <td>
                                        <div class="font-bold text-base-content hover:text-primary transition-colors">
                                            {{ $tour->title }}
                                        </div>
                                        @if($tour->slug)
                                            <div class="text-[11px] text-base-content/50 font-mono">
                                                slug: {{ $tour->slug }}
                                            </div>
                                        @endif
                                        @if($tour->description)
                                            <p class="text-xs text-base-content/60 line-clamp-1 mt-0.5 max-w-md">
                                                {{ $tour->description }}
                                            </p>
                                        @endif
                                    </td>

                                    {{-- Path / URL --}}
                                    <td>
                                        <div class="flex flex-col gap-1 max-w-[240px]">
                                            <code class="text-xs bg-base-200 px-2 py-1 rounded text-primary font-mono truncate" title="{{ $tour->effective_tour_url }}">
                                                {{ $tour->effective_tour_url }}
                                            </code>
                                            <span class="text-[10px] text-base-content/50 flex items-center gap-1 whitespace-nowrap">
                                                Engine: <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded-full text-[10px] font-semibold border border-base-300 uppercase">{{ $tour->embed_type ?? 'marzipano' }}</span>
                                            </span>
                                        </div>
                                    </td>

                                    {{-- Status & Toggle --}}
                                    <td class="text-center whitespace-nowrap">
                                        <form action="{{ route('admin.virtual-tours.toggle-active', $tour->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="btn btn-xs gap-1.5 whitespace-nowrap {{ $tour->is_active ? 'btn-success text-white' : 'btn-ghost text-base-content/50 border-base-300' }}"
                                                    title="Klik untuk ubah status aktif">
                                                @if($tour->is_active)
                                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                                    Aktif
                                                @else
                                                    <span class="w-1.5 h-1.5 rounded-full bg-base-content/40"></span>
                                                    Nonaktif
                                                @endif
                                            </button>
                                        </form>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1 whitespace-nowrap">
                                            {{-- Pratinjau Publik --}}
                                            <a href="{{ route('home', ['tour' => $tour->slug ?? $tour->id]) }}"
                                               target="_blank"
                                               class="btn btn-ghost btn-xs text-info hover:bg-info/10"
                                               title="Pratinjau di Halaman Publik">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>

                                            {{-- Edit --}}
                                            <a href="{{ route('admin.virtual-tours.edit', $tour->id) }}"
                                               class="btn btn-ghost btn-xs text-primary hover:bg-primary/10"
                                               title="Edit Data Tour">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>

                                            {{-- Hapus (Modal Trigger) --}}
                                            <button type="button"
                                                    onclick="document.getElementById('modal-delete-{{ $tour->id }}').showModal()"
                                                    class="btn btn-ghost btn-xs text-error hover:bg-error/10"
                                                    title="Hapus Tour">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>

                                        {{-- Modal Konfirmasi Hapus --}}
                                        <dialog id="modal-delete-{{ $tour->id }}" class="modal text-left">
                                            <div class="modal-box">
                                                <h3 class="font-bold text-lg text-error flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                    </svg>
                                                    Konfirmasi Hapus
                                                </h3>
                                                <p class="py-4 text-sm text-base-content/80">
                                                    Apakah Anda yakin ingin menghapus Virtual Tour <strong class="text-base-content">"{{ $tour->title }}"</strong>? Tindakan ini tidak dapat dibatalkan.
                                                </p>
                                                <div class="modal-action">
                                                    <form method="dialog">
                                                        <button class="btn btn-sm btn-ghost">Batal</button>
                                                    </form>
                                                    <form action="{{ route('admin.virtual-tours.destroy', $tour->id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-error text-white">
                                                            Ya, Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                            <form method="dialog" class="modal-backdrop">
                                                <button>tutup</button>
                                            </form>
                                        </dialog>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($tours->hasPages())
                    <div class="p-4 border-t border-base-200">
                        {{ $tours->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
