---
name: desa-cipetir-portal
description: Panduan standar arsitektur, desain UI hijau-emas, dan data spasial Desa Cipetir untuk Portal Spasial WebGIS & Virtual Tour 360° Desa Cipetir (Laravel 13 + Tailwind v4 + daisyUI v5 + Alpine.js + Leaflet + Marzipano 360°).
---

# Standar Pengembangan Portal Spasial & Virtual Tour 360° Desa Cipetir

Gunakan instruksi dalam skill ini setiap kali mengembangkan, memelihara, atau memperbarui fitur di dalam repository ini.

## 1. Fokus Aplikasi & Arsitektur
- **Fokus Aplikasi:** Portal Spasial & Virtual Tour 360° Desa Cipetir, Kecamatan Kadudampit, Kabupaten Sukabumi, Provinsi Jawa Barat (Kode Wilayah: `3202190008`).
- **Tech Stack:**
  - **Backend:** Laravel 13 (PHP ^8.4) dengan Eloquent ORM dan database MySQL (`cipetir`).
  - **Frontend:** Tailwind CSS v4 (`@tailwindcss/vite`), daisyUI v5, dan Alpine.js v3.
  - **Virtual Tour 360°:** Marzipano Viewer (`public/marzipano/` dan `public/vt360/`) serta dukungan embed/Pannellum.
  - **Peta Spasial WebGIS:** Leaflet (`public/vendor/leaflet/` + `leaflet-measure`) dengan data poligon batas desa & RW di `public/geojson/cipetir/batas-wilayah.geojson`.
- **Model & Tabel Utama yang Dipertahankan:**
  - `VirtualTour` (`virtual_tour`) — Manajemen tur panorama 360° (`/admin/virtual-tours`).
  - `ProductionLocation` (`production_locations`) — Manajemen titik lokasi fasilitas & potensi WebGIS (`/admin/locations`).
  - `User` (`users`) — Autentikasi Admin (`/admin/login`, Dashboard `/admin/dashboard`, dan Pengaturan Akun `/admin/settings`).
  - `ActivityLog` (`activity_logs`) — Log aktivitas admin pada modul yang aktif.

## 2. Identitas Visual & Palet Warna Resmi
Seluruh antarmuka publik maupun panel admin wajib mempertahankan konsistensi palet warna resmi Desa Cipetir:
- **Deep Green (Primary / Navbar / Header):** `#064E3B`
- **Emerald (Secondary / Gradasi / Hover):** `#15803D`
- **Gold (Accent / CTA Utama / Sorotan):** `#EAB308`
- **Gold Light (Hover CTA / Badge Text):** `#FACC15`
- **Dark (Teks Utama / Latar Viewer):** `#111827`
- **Identitas Brand:** Logo kotak emas berinisial `DC` dengan teks `DESA CIPETIR — Kec. Kadudampit, Kab. Sukabumi`.

## 3. Struktur Halaman Publik (2 Fitur Utama)
Aplikasi publik disederhanakan menjadi **2 halaman utama**:
1. **`/` (`route('home')`) — Virtual Tour 360° Fullscreen Interaktif dengan Hero Overlay:**
   - View: `resources/views/public/home.blade.php` dengan navbar transparan/glass melayang (`fixed top-0 inset-x-0 z-40`).
   - Background `<iframe>` Marzipano layar penuh (`fixed inset-0 w-full h-screen z-0`) yang langsung dapat di-drag.
   - *Hero Overlay* di tengah layar (`x-data="{ started: false, selectedTour: ... }"`) dengan pill badge `▷ VIRTUAL TOUR 360° DESA CIPETIR`, judul bertingkat (`Jelajahi Keindahan` / `Desa Cipetir`), tombol `Mulai Virtual Tour ▶`, tombol `Peta WebGIS`, serta kontrol melayang bawah layar.
2. **`/webgis` (`route('webgis')`, redirect 301 dari `/jelajah`) — Peta Spasial Interaktif & Direktori Fasilitas Desa Cipetir:**
   - View: `resources/views/public/webgis.blade.php` dengan navbar solid Deep Green (`bg-[#064E3B] shadow-md`).
   - Menggunakan peta native **Leaflet.js** (tanpa embed iframe eksternal) dengan pilihan basemap (Google Hybrid, Esri World Imagery, OSM, Google Satellite), alat ukur jarak/luas (`leaflet-measure`), geolokasi, *Smart Auto-Load GeoJSON Renderer* untuk seluruh file di `public/geojson/cipetir/`, serta marker `production_locations` beserta foto di popup.
   - Dilengkapi direktori fasilitas desa di bagian bawah dengan filter kategori dan pencarian *real-time* Alpine.js.

## 4. Integrasi Layer Spasial ArcGIS (Auto-Load GeoJSON)
- **Direktori Auto-Discovery:** Seluruh file `.geojson` dan `.json` di dalam `public/geojson/cipetir/` otomatis dipindai oleh `Public\WebgisController@index` dan didaftarkan ke kontrol layer Leaflet (aktif secara default).
- **Panduan Export dari ArcMap / ArcGIS Pro:**
  1. Buka ArcMap / ArcGIS Pro → **ArcToolbox → Conversion Tools → JSON → Features To JSON**.
  2. Centang opsi **Output to GeoJSON** dan pastikan sistem koordinat **WGS 1984 (EPSG:4326)**.
  3. Unggah melalui kartu **Layer Spasial GeoJSON** di `/admin/locations` (validasi JSON `FeatureCollection`/`Feature`) atau salin langsung ke `public/geojson/cipetir/`.
- **Smart Renderer & Atribut ArcGIS:**
  - *Polygon/MultiPolygon*: File bertipe batas (`batas`/`desa`) dirender dengan garis merah putus-putus (`#DC2626`, `dashArray: '8, 6'`, `fill: false`); poligon pembagian wilayah/lahan memakai palet warna blok kontras (`fillOpacity: 0.35`), label tooltip permanen, serta efek hover border emas (`#EAB308`).
  - *LineString/MultiLineString*: Garis vektor tegas (jalan/sungai/irigasi).
  - *Point/MultiPoint*: Marker lingkaran GPS (`circleMarker`) emas-hijau.
  - *Popup Dinamis & Turf.js*: Otomatis membaca kolom standar ArcGIS (`NAMOBJ`, `WADMRW`, `WADMRT`, `WADMKD`, `RW`, `DUSUN`, `KETERANGAN`, `NAMA`), menyembunyikan kolom teknis (`OBJECTID`, `FID`, `Shape_Length`, `Shape_Area`), serta menghitung luas poligon otomatis dalam satuan **Hektar (Ha)** menggunakan `turf.area(feature)`.

## 5. Aturan Data Wilayah & Aset Gambar
- **Data Geografis Resmi (Prodeskel 2025):**
  - Kantor Desa Cipetir: `Jl. Cagak Renged Padangenyang Rt. 13/04, Desa Cipetir, Kec. Kadudampit, Kab. Sukabumi` (`-6.845833, 106.912500`).
  - Ketinggian rata-rata `757 mdpl`, suhu `26°C`, total luas wilayah `917,00 Ha`, dan `30` sumber mata air alami.
  - Batas wilayah: Utara (Taman Nasional Gunung Gede Pangrango), Selatan (Desa Sukaresmi), Timur (Desa Undrus Binangun), Barat (Desa Sukamaju).
- **Aturan Aset Gambar:** Jangan membuat, men-generate, atau mengunduh file gambar dummy ke dalam database maupun folder aset (`public/`, `storage/`). Gunakan *placeholder* default jika kolom foto/thumbnail masih kosong (`null`).
- **Verifikasi Wajib:** Setelah perubahan pada file Blade, CSS, atau JS, bersihkan cache view/route dan jalankan `npm run build` untuk memastikan aset Vite terkompilasi tanpa error.
