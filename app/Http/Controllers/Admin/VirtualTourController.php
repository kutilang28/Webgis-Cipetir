<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VirtualTour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VirtualTourController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = VirtualTour::query();

        // Search filter
        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('tour_url', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->input('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $tours = $query->orderBy('sort_order', 'asc')
                      ->orderBy('id', 'desc')
                      ->paginate(10)
                      ->withQueryString();

        $stats = [
            'total'    => VirtualTour::count(),
            'active'   => VirtualTour::where('is_active', true)->count(),
            'inactive' => VirtualTour::where('is_active', false)->count(),
        ];

        return view('admin.virtual-tours.index', compact('tours', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $nextSortOrder = (VirtualTour::max('sort_order') ?? 0) + 1;
        return view('admin.virtual-tours.create', compact('nextSortOrder'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'slug'        => ['nullable', 'string', 'max:255', 'unique:virtual_tour,slug'],
            'description' => ['nullable', 'string'],
            'tour_url'    => ['nullable', 'string', 'max:500'],
            'zip_file'    => ['nullable', 'file', 'mimes:zip', 'max:102400'], // max 100MB
            'thumbnail'   => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'], // max 5MB
            'sort_order'  => ['nullable', 'integer', 'min:0'],
            'is_active'   => ['nullable', 'boolean'],
            'embed_type'  => ['nullable', 'string', 'in:marzipano,pannellum,iframe,custom_html'],
        ], [
            'title.required'    => 'Judul Virtual Tour wajib diisi.',
            'slug.unique'       => 'Slug sudah digunakan, pilih slug lain.',
            'zip_file.mimes'    => 'File yang diunggah harus berformat ZIP.',
            'zip_file.max'      => 'Ukuran file ZIP maksimal 100MB.',
            'thumbnail.image'   => 'Thumbnail harus berupa file gambar.',
            'thumbnail.max'     => 'Ukuran thumbnail maksimal 5MB.',
        ]);

        // Generate slug
        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (VirtualTour::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $tourUrl = $validated['tour_url'] ?? null;

        // Handle ZIP extraction
        if ($request->hasFile('zip_file')) {
            try {
                $tourUrl = $this->extractMarzipanoZip($request->file('zip_file'), $slug);
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors([
                    'zip_file' => $e->getMessage(),
                ]);
            }
        }

        // Validate that we have at least a tour_url
        if (empty($tourUrl)) {
            return back()->withInput()->withErrors([
                'tour_url' => 'Harap isi Path / URL Tur 360° atau unggah file ZIP hasil export Marzipano.'
            ]);
        }

        // Handle thumbnail upload
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('virtual-tours', 'public');
        }

        // Embed code & type
        $embedType = $validated['embed_type'] ?? 'marzipano';
        $embedCode = $request->input('embed_code');
        if (empty($embedCode)) {
            $embedCode = '<iframe src="' . htmlspecialchars($tourUrl) . '" width="100%" height="700" frameborder="0" allowfullscreen allow="fullscreen" title="' . htmlspecialchars($validated['title']) . '" style="border:0;display:block;"></iframe>';
        }
        $sanitizedCode = $embedCode;

        $tour = VirtualTour::create([
            'title'          => $validated['title'],
            'slug'           => $slug,
            'description'    => $validated['description'] ?? null,
            'tour_url'       => $tourUrl,
            'thumbnail'      => $thumbnailPath,
            'embed_type'     => $embedType,
            'embed_code'     => $embedCode,
            'sanitized_code' => $sanitizedCode,
            'is_active'      => $request->boolean('is_active', true),
            'sort_order'     => $validated['sort_order'] ?? 0,
            'updated_by'     => Auth::id(),
        ]);

        return redirect()->route('admin.virtual-tours.index')
            ->with('success', "Virtual Tour '{$tour->title}' berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VirtualTour $virtualTour)
    {
        return view('admin.virtual-tours.edit', compact('virtualTour'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VirtualTour $virtualTour)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'slug'        => ['nullable', 'string', 'max:255', 'unique:virtual_tour,slug,' . $virtualTour->id],
            'description' => ['nullable', 'string'],
            'tour_url'    => ['nullable', 'string', 'max:500'],
            'zip_file'    => ['nullable', 'file', 'mimes:zip', 'max:102400'], // max 100MB
            'thumbnail'   => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'], // max 5MB
            'sort_order'  => ['nullable', 'integer', 'min:0'],
            'is_active'   => ['nullable', 'boolean'],
            'embed_type'  => ['nullable', 'string', 'in:marzipano,pannellum,iframe,custom_html'],
        ], [
            'title.required'    => 'Judul Virtual Tour wajib diisi.',
            'slug.unique'       => 'Slug sudah digunakan, pilih slug lain.',
            'zip_file.mimes'    => 'File yang diunggah harus berformat ZIP.',
            'zip_file.max'      => 'Ukuran file ZIP maksimal 100MB.',
            'thumbnail.image'   => 'Thumbnail harus berupa file gambar.',
            'thumbnail.max'     => 'Ukuran thumbnail maksimal 5MB.',
        ]);

        // Slug handling
        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (VirtualTour::where('slug', $slug)->where('id', '!=', $virtualTour->id)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $tourUrl = $validated['tour_url'] ?? $virtualTour->tour_url;

        // Handle ZIP extraction if newly uploaded
        if ($request->hasFile('zip_file')) {
            try {
                $tourUrl = $this->extractMarzipanoZip($request->file('zip_file'), $slug);
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors([
                    'zip_file' => $e->getMessage(),
                ]);
            }
        }

        if (empty($tourUrl)) {
            return back()->withInput()->withErrors([
                'tour_url' => 'Harap isi Path / URL Tur 360° atau unggah file ZIP hasil export Marzipano.'
            ]);
        }

        // Handle thumbnail update
        $thumbnailPath = $virtualTour->thumbnail;
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail
            if ($virtualTour->thumbnail && Storage::disk('public')->exists($virtualTour->thumbnail)) {
                Storage::disk('public')->delete($virtualTour->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('virtual-tours', 'public');
        } elseif ($request->boolean('remove_thumbnail')) {
            if ($virtualTour->thumbnail && Storage::disk('public')->exists($virtualTour->thumbnail)) {
                Storage::disk('public')->delete($virtualTour->thumbnail);
            }
            $thumbnailPath = null;
        }

        // Embed code & type
        $embedType = $validated['embed_type'] ?? ($virtualTour->embed_type ?? 'marzipano');
        $embedCode = $request->input('embed_code');
        if (empty($embedCode)) {
            $embedCode = '<iframe src="' . htmlspecialchars($tourUrl) . '" width="100%" height="700" frameborder="0" allowfullscreen allow="fullscreen" title="' . htmlspecialchars($validated['title']) . '" style="border:0;display:block;"></iframe>';
        }
        $sanitizedCode = $embedCode;

        // Version history check
        if ($embedCode !== $virtualTour->embed_code) {
            $virtualTour->addVersionHistory($virtualTour->embed_code ?? '', Auth::id());
        }

        $virtualTour->update([
            'title'          => $validated['title'],
            'slug'           => $slug,
            'description'    => $validated['description'] ?? null,
            'tour_url'       => $tourUrl,
            'thumbnail'      => $thumbnailPath,
            'embed_type'     => $embedType,
            'embed_code'     => $embedCode,
            'sanitized_code' => $sanitizedCode,
            'is_active'      => $request->boolean('is_active', true),
            'sort_order'     => $validated['sort_order'] ?? 0,
            'updated_by'     => Auth::id(),
        ]);

        return redirect()->route('admin.virtual-tours.index')
            ->with('success', "Virtual Tour '{$virtualTour->title}' berhasil diperbarui.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VirtualTour $virtualTour)
    {
        $title = $virtualTour->title;

        // Delete thumbnail
        if ($virtualTour->thumbnail && Storage::disk('public')->exists($virtualTour->thumbnail)) {
            Storage::disk('public')->delete($virtualTour->thumbnail);
        }

        $virtualTour->delete();

        return redirect()->route('admin.virtual-tours.index')
            ->with('success', "Virtual Tour '{$title}' berhasil dihapus.");
    }

    /**
     * Toggle active status.
     */
    public function toggleActive(VirtualTour $virtualTour)
    {
        $virtualTour->is_active = !$virtualTour->is_active;
        $virtualTour->updated_by = Auth::id();
        $virtualTour->save();

        $statusText = $virtualTour->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Virtual Tour '{$virtualTour->title}' berhasil {$statusText}.");
    }

    /**
     * Extract a Marzipano ZIP file to public/vt360/{slug}/ and return relative path to index.html.
     */
    protected function extractMarzipanoZip($file, string $slug): string
    {
        $extractDir = public_path('vt360/' . $slug);

        if (!File::exists($extractDir)) {
            File::makeDirectory($extractDir, 0755, true, true);
        }

        if (!is_writable($extractDir)) {
            throw new \RuntimeException("Folder tujuan {$extractDir} tidak dapat ditulis (periksa izin direktori server).");
        }

        $zipPath = $file->getRealPath();
        $extracted = false;
        $errors = [];

        // 1. Try PHP ZipArchive first
        if (class_exists(\ZipArchive::class)) {
            $zip = new \ZipArchive();
            $openResult = $zip->open($zipPath);
            if ($openResult === true) {
                $extracted = $zip->extractTo($extractDir);
                $zip->close();
                if (!$extracted) {
                    $errors[] = 'ZipArchive::extractTo() gagal mengekstrak arsip.';
                }
            } else {
                $errors[] = "ZipArchive::open() gagal (kode: {$openResult}).";
            }
        } else {
            $errors[] = 'Ekstensi PHP ext-zip (ZipArchive) tidak tersedia di server.';
        }

        // 2. Fallback: system unzip (GNU tar on Linux cannot extract .zip files)
        if (!$extracted) {
            $escapedZip = escapeshellarg($zipPath);
            $escapedDir = escapeshellarg($extractDir);
            $output = [];
            $code = 1;
            exec("unzip -o {$escapedZip} -d {$escapedDir} 2>&1", $output, $code);
            if ($code === 0) {
                $extracted = true;
            } else {
                $errors[] = 'Perintah unzip gagal (kode: ' . $code . ').';
            }
        }

        // 3. Fallback: system tar (Windows bsdtar / compatible tar)
        if (!$extracted) {
            $escapedZip = escapeshellarg($zipPath);
            $escapedDir = escapeshellarg($extractDir);
            $output = [];
            $code = 1;
            exec("tar -xf {$escapedZip} -C {$escapedDir} 2>&1", $output, $code);
            if ($code === 0) {
                $extracted = true;
            } else {
                $errors[] = 'Perintah tar gagal (kode: ' . $code . ').';
            }
        }

        if (!$extracted) {
            throw new \RuntimeException(
                'Gagal mengekstrak file ZIP Virtual Tour. ' . implode(' ', $errors)
                . ' Pastikan ekstensi PHP ext-zip atau perintah unzip tersedia di server.'
            );
        }

        // Search for index.html at root of extractDir
        if (File::exists($extractDir . '/index.html')) {
            return '/vt360/' . $slug . '/index.html';
        }

        // Check if there is an inner subfolder containing index.html (common in Marzipano zip exports)
        $allFiles = File::allFiles($extractDir);
        foreach ($allFiles as $f) {
            if (strtolower($f->getFilename()) === 'index.html') {
                $rel = str_replace(public_path(), '', $f->getRealPath());
                return str_replace('\\', '/', $rel);
            }
        }

        throw new \RuntimeException(
            "File ZIP berhasil diekstrak ke /vt360/{$slug}/ tetapi file index.html tidak ditemukan di dalamnya."
        );
    }
}
