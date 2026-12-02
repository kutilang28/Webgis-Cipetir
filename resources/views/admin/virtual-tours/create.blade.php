@extends('layouts.admin')

@section('title', 'Tambah Virtual Tour 360°')

@section('breadcrumb')
    <li><a href="{{ route('admin.virtual-tours.index') }}" class="text-base-content/60 hover:text-primary">Virtual Tour 360°</a></li>
    <li><span class="text-primary font-medium">Tambah Tour</span></li>
@endsection

@section('content')
    <div class="flex flex-col gap-2 mb-6">
        <h1 class="text-2xl font-bold font-serif text-base-content">Tambah Virtual Tour 360°</h1>
        <p class="text-xs text-base-content/60 font-sans">Daftarkan panorama 360° baru atau unggah hasil ekspor Marzipano Tool</p>
    </div>

    <form action="{{ route('admin.virtual-tours.store') }}"
          method="POST"
          enctype="multipart/form-data"
          x-data="{
              thumbnailPreview: null,
              uploadMode: 'path',
              previewUrl(event) {
                  const file = event.target.files[0];
                  if (file) {
                      const reader = new FileReader();
                      reader.onload = (e) => { this.thumbnailPreview = e.target.result; };
                      reader.readAsDataURL(file);
                  }
              }
          }"
          class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf

        {{-- Left Column (8 cols): Main Details & 360 Source --}}
        <div class="lg:col-span-8 flex flex-col gap-6">

            {{-- Card 1: Informasi Utama --}}
            <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body p-6">
                    <h2 class="card-title text-base font-bold font-serif text-base-content border-b border-base-200 pb-2 mb-4">
                        Informasi Utama Tour
                    </h2>

                    <div class="space-y-4">
                        {{-- Judul --}}
                        <div class="form-control w-full">
                            <label class="label"><span class="label-text font-semibold">Judul Virtual Tour <span class="text-error">*</span></span></label>
                            <input type="text"
                                   name="title"
                                   value="{{ old('title') }}"
                                   placeholder="Contoh: Panorama Agrowisata & Kaki Gede Pangrango"
                                   class="input input-bordered w-full @error('title') input-error @enderror"
                                   required />
                            @error('title')
                                <span class="text-error text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Slug (Optional) --}}
                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-semibold">Slug URL (Opsional)</span>
                                <span class="label-text-alt text-base-content/50">Otomatis jika dikosongkan</span>
                            </label>
                            <input type="text"
                                   name="slug"
                                   value="{{ old('slug') }}"
                                   placeholder="contoh: panorama-agrowisata-cipetir"
                                   class="input input-bordered w-full font-mono text-sm @error('slug') input-error @enderror" />
                            @error('slug')
                                <span class="text-error text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="form-control w-full">
                            <label class="label"><span class="label-text font-semibold">Deskripsi Lokasi / Cerita Panorama</span></label>
                            <textarea name="description"
                                      rows="4"
                                      placeholder="Jelaskan daya tarik, titik lokasi, atau sejarah singkat area 360° ini..."
                                      class="textarea textarea-bordered w-full">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 2: Sumber & File Panorama 360° --}}
            <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body p-6">
                    <div class="flex items-center justify-between border-b border-base-200 pb-2 mb-4">
                        <h2 class="card-title text-base font-bold font-serif text-base-content">
                            Sumber Panorama 360° (Marzipano Engine)
                        </h2>
                        {{-- Tab switch mode --}}
                        <div class="join">
                            <button type="button"
                                    @click="uploadMode = 'path'"
                                    :class="uploadMode === 'path' ? 'btn-primary text-white' : 'btn-ghost'"
                                    class="btn btn-xs join-item">
                                Path / URL
                            </button>
                            <button type="button"
                                    @click="uploadMode = 'zip'"
                                    :class="uploadMode === 'zip' ? 'btn-primary text-white' : 'btn-ghost'"
                                    class="btn btn-xs join-item">
                                Unggah ZIP
                            </button>
                        </div>
                    </div>

                    {{-- Mode 1: Path / URL Panorama --}}
                    <div x-show="uploadMode === 'path'" class="space-y-4">
                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-semibold">Path / URL Tur 360° <span class="text-error">*</span></span>
                            </label>
                            <input type="text"
                                   name="tour_url"
                                   value="{{ old('tour_url', '/vt360/cipetir/index.html') }}"
                                   placeholder="Contoh: /vt360/cipetir/index.html atau https://..."
                                   class="input input-bordered w-full font-mono text-sm @error('tour_url') input-error @enderror" />
                            <label class="label">
                                <span class="label-text-alt text-base-content/60">
                                    Mendukung folder lokal seperti <code class="bg-base-200 px-1 rounded">/marzipano/.../index.html</code>, <code class="bg-base-200 px-1 rounded">/vt360/.../index.html</code>, atau URL iframe embed eksternal.
                                </span>
                            </label>
                            @error('tour_url')
                                <span class="text-error text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Mode 2: Upload File ZIP --}}
                    <div x-show="uploadMode === 'zip'" x-cloak class="space-y-4">
                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-semibold">File ZIP Hasil Export Marzipano</span>
                                <span class="label-text-alt text-base-content/50">Maks. 100MB</span>
                            </label>
                            <input type="file"
                                   name="zip_file"
                                   accept=".zip"
                                   class="file-input file-input-bordered file-input-primary w-full" />
                            <p class="text-xs text-base-content/60 mt-1">
                                File ZIP akan diekstrak otomatis ke <code class="bg-base-200 px-1 rounded">public/vt360/{slug}/</code> dan file <code class="bg-base-200 px-1 rounded">index.html</code> akan terhubung secara otomatis.
                            </p>
                            @error('zip_file')
                                <span class="text-error text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Panduan Singkat Marzipano --}}
                    <div class="alert alert-info/10 border border-info/20 mt-4 text-xs">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-info shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="space-y-1 text-base-content/80">
                            <p class="font-bold text-info">💡 Cara Membuat File Marzipano 360°:</p>
                            <ol class="list-decimal list-inside space-y-0.5 text-base-content/70">
                                <li>Buka generator online gratis di <strong>marzipano.net/tool</strong>.</li>
                                <li>Unggah foto panorama equirectangular 360° Desa Cipetir.</li>
                                <li>Klik <strong>Export</strong> untuk mengunduh paket ZIP.</li>
                                <li>Unggah file ZIP tersebut langsung di form ini atau ekstrak ke folder <code class="bg-base-200 px-1 rounded">public/vt360/</code>.</li>
                            </ol>
                        </div>
                    </div>

                    {{-- Engine Selection (Advanced) --}}
                    <div class="collapse collapse-arrow border border-base-200 bg-base-200/30 rounded-xl mt-4">
                        <input type="checkbox" />
                        <div class="collapse-title text-xs font-semibold text-base-content/70">
                            ⚙ Pengaturan Lanjutan (Engine & Embed Code Kustom)
                        </div>
                        <div class="collapse-content space-y-3">
                            <div class="form-control w-full">
                                <label class="label"><span class="label-text font-semibold text-xs">Viewer Engine</span></label>
                                <select name="embed_type" class="select select-bordered select-sm w-full">
                                    <option value="marzipano" {{ old('embed_type', 'marzipano') === 'marzipano' ? 'selected' : '' }}>Marzipano (HTML5 / Multi-resolution)</option>
                                    <option value="pannellum" {{ old('embed_type') === 'pannellum' ? 'selected' : '' }}>Pannellum (WebGL JSON)</option>
                                    <option value="iframe" {{ old('embed_type') === 'iframe' ? 'selected' : '' }}>Iframe Embed Standar</option>
                                </select>
                            </div>
                            <div class="form-control w-full">
                                <label class="label">
                                    <span class="label-text font-semibold text-xs">Embed Code Kustom (Opsional)</span>
                                    <span class="label-text-alt text-base-content/50">Dibuat otomatis jika kosong</span>
                                </label>
                                <textarea name="embed_code" rows="2" class="textarea textarea-bordered textarea-sm font-mono text-xs">{{ old('embed_code') }}</textarea>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- Right Column (4 cols): Thumbnail & Publishing Options --}}
        <div class="lg:col-span-4 flex flex-col gap-6">

            {{-- Card: Thumbnail Preview --}}
            <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body p-6">
                    <h2 class="card-title text-base font-bold font-serif text-base-content border-b border-base-200 pb-2 mb-4">
                        Gambar Thumbnail
                    </h2>

                    <div class="form-control w-full">
                        <label class="label">
                            <span class="label-text font-semibold text-xs">Pilih Foto Sampul 360°</span>
                        </label>
                        <input type="file"
                               name="thumbnail"
                               accept="image/jpeg,image/png,image/webp"
                               @change="previewUrl"
                               class="file-input file-input-bordered file-input-sm w-full @error('thumbnail') file-input-error @enderror" />
                        <span class="text-[11px] text-base-content/50 mt-1">Format: JPG, PNG, WEBP (Maks. 5MB).</span>
                        @error('thumbnail')
                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Preview Container --}}
                    <div class="mt-4">
                        <div class="text-xs font-semibold text-base-content/60 mb-2">Pratinjau Thumbnail:</div>
                        <div class="w-full aspect-video rounded-xl bg-base-200 border-2 border-dashed border-base-300 flex items-center justify-center overflow-hidden relative shadow-inner">
                            <template x-if="thumbnailPreview">
                                <img :src="thumbnailPreview" alt="Pratinjau Sampul" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!thumbnailPreview">
                                <div class="text-center p-4 text-base-content/40">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto text-[#15803D]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-xs block mt-1">Belum ada thumbnail</span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card: Pengaturan Publikasi --}}
            <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body p-6">
                    <h2 class="card-title text-base font-bold font-serif text-base-content border-b border-base-200 pb-2 mb-4">
                        Publikasi
                    </h2>

                    <div class="space-y-4">
                        {{-- Urutan Tampil --}}
                        <div class="form-control w-full">
                            <label class="label"><span class="label-text font-semibold text-xs">Urutan Tampil (Sort Order)</span></label>
                            <input type="number"
                                   name="sort_order"
                                   value="{{ old('sort_order', $nextSortOrder) }}"
                                   min="0"
                                   class="input input-bordered input-sm w-full" />
                            <span class="text-[11px] text-base-content/50 mt-0.5">Urutan terkecil tampil paling depan.</span>
                        </div>

                        {{-- Toggle Status Aktif --}}
                        <div class="form-control bg-base-200/50 p-3 rounded-xl border border-base-200">
                            <label class="label cursor-pointer justify-between p-0">
                                <span class="label-text font-semibold text-sm">Status Aktif di Web</span>
                                <input type="checkbox"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                                       class="toggle toggle-success" />
                            </label>
                            <span class="text-[11px] text-base-content/60 mt-1">Jika aktif, tour ini dapat dijelajahi oleh pengunjung publik.</span>
                        </div>

                        <div class="divider my-2"></div>

                        {{-- Submit Buttons --}}
                        <div class="flex flex-col gap-2">
                            <button type="submit" class="btn btn-primary text-white w-full gap-2 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Simpan Virtual Tour
                            </button>
                            <a href="{{ route('admin.virtual-tours.index') }}" class="btn btn-ghost btn-sm w-full">
                                Batal
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
@endsection
