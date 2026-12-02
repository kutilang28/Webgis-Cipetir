<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductionLocation;
use App\Services\ActivityLogService;
use App\Services\ImageUploadService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductionLocationController extends Controller
{
    protected ActivityLogService $logger;
    protected ImageUploadService $uploader;

    public function __construct(ActivityLogService $logger, ImageUploadService $uploader)
    {
        $this->logger = $logger;
        $this->uploader = $uploader;
    }

    public function index(Request $request)
    {
        $query = ProductionLocation::query();

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $locations = $query->latest()->paginate(20)->withQueryString();
        $geoJsonFiles = $this->getGeoJsonFiles();

        return view('admin.locations.index', compact('locations', 'geoJsonFiles'));
    }

    public function create()
    {
        return view('admin.locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'address' => 'required|string|max:500',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'phone' => 'nullable|string|max:20',
            'main_products' => 'nullable|string',
            'visit_capacity' => 'nullable|string|max:100',
            'edu_activities' => 'nullable|string',
            'is_open_visit' => 'boolean',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $validated['is_open_visit'] = $request->boolean('is_open_visit');

        if ($request->hasFile('photo')) {
            $validated['photo_url'] = $this->uploader->upload($request->file('photo'), 'locations');
        }

        $location = ProductionLocation::create($validated);

        $this->logger->log('create_production_location', 'production_location', $location->id, null, $location->toArray());

        return redirect()->route('admin.locations.index')
            ->with('success', 'Titik lokasi WebGIS berhasil ditambahkan.');
    }

    public function edit(ProductionLocation $location)
    {
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request, ProductionLocation $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'address' => 'required|string|max:500',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'phone' => 'nullable|string|max:20',
            'main_products' => 'nullable|string',
            'visit_capacity' => 'nullable|string|max:100',
            'edu_activities' => 'nullable|string',
            'is_open_visit' => 'boolean',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $validated['is_open_visit'] = $request->boolean('is_open_visit');

        $oldData = $location->toArray();

        if ($request->hasFile('photo')) {
            $this->uploader->delete($location->photo_url);
            $validated['photo_url'] = $this->uploader->upload($request->file('photo'), 'locations');
        }

        $location->update($validated);

        $this->logger->log('update_production_location', 'production_location', $location->id, $oldData, $location->toArray());

        return redirect()->route('admin.locations.index')
            ->with('success', 'Titik lokasi WebGIS berhasil diperbarui.');
    }

    public function destroy(ProductionLocation $location)
    {
        $oldData = $location->toArray();

        if ($location->photo_url) {
            $this->uploader->delete($location->photo_url);
        }

        $location->delete();

        $this->logger->log('delete_production_location', 'production_location', $location->id, $oldData, null);

        return redirect()->route('admin.locations.index')
            ->with('success', 'Titik lokasi WebGIS berhasil dihapus.');
    }

    /**
     * Upload a new ArcGIS-exported GeoJSON file to public/geojson/cipetir/.
     */
    public function uploadGeoJson(Request $request)
    {
        $request->validate([
            'geojson_file' => ['required', 'file', 'max:20480'],
        ], [
            'geojson_file.required' => 'Pilih file .geojson atau .json terlebih dahulu.',
            'geojson_file.max'      => 'Ukuran file GeoJSON maksimal 20 MB.',
        ]);

        $file = $request->file('geojson_file');
        $ext = strtolower($file->getClientOriginalExtension());

        if (!in_array($ext, ['geojson', 'json'], true)) {
            return back()->withErrors([
                'geojson_file' => 'Ekstensi file tidak valid. Hanya file .geojson atau .json yang diizinkan.',
            ]);
        }

        $rawContent = file_get_contents($file->getRealPath());
        $decoded = json_decode($rawContent, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return back()->withErrors([
                'geojson_file' => 'Format JSON tidak valid. Pastikan file merupakan hasil export GeoJSON yang utuh.',
            ]);
        }

        $geoType = $decoded['type'] ?? null;
        if (!in_array($geoType, ['FeatureCollection', 'Feature'], true)) {
            return back()->withErrors([
                'geojson_file' => 'Struktur GeoJSON tidak valid: properti "type" harus bernilai "FeatureCollection" atau "Feature".',
            ]);
        }

        $targetDir = public_path('geojson/cipetir');
        File::ensureDirectoryExists($targetDir);

        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        if ($baseName === '') {
            $baseName = 'layer-' . date('Ymd-His');
        }
        $safeFilename = $baseName . '.' . $ext;

        $file->move($targetDir, $safeFilename);

        $this->logger->log('upload_geojson', 'geojson', null, null, ['filename' => $safeFilename]);

        return redirect()->route('admin.locations.index')
            ->with('success', "Layer GeoJSON '{$safeFilename}' berhasil diunggah dan otomatis aktif di /webgis.");
    }

    /**
     * Delete a GeoJSON file from public/geojson/cipetir/.
     */
    public function deleteGeoJson(string $filename)
    {
        $safeFilename = basename($filename);
        $ext = strtolower(pathinfo($safeFilename, PATHINFO_EXTENSION));
        $filePath = public_path('geojson/cipetir/' . $safeFilename);

        if (!in_array($ext, ['geojson', 'json'], true) || !File::exists($filePath)) {
            return redirect()->route('admin.locations.index')
                ->withErrors(['geojson' => "File GeoJSON '{$safeFilename}' tidak ditemukan."]);
        }

        File::delete($filePath);

        $this->logger->log('delete_geojson', 'geojson', null, ['filename' => $safeFilename], null);

        return redirect()->route('admin.locations.index')
            ->with('success', "Layer GeoJSON '{$safeFilename}' berhasil dihapus.");
    }

    /**
     * List all GeoJSON files in public/geojson/cipetir/.
     */
    private function getGeoJsonFiles(): array
    {
        $dir = public_path('geojson/cipetir');
        if (!File::exists($dir)) {
            return [];
        }

        $files = File::glob($dir . '/*.{geojson,json}', GLOB_BRACE) ?: [];
        sort($files, SORT_NATURAL | SORT_FLAG_CASE);

        return array_map(function ($path) {
            $filename = basename($path);
            $bytes = File::size($path);

            return [
                'filename'   => $filename,
                'name'       => Str::title(str_replace(['-', '_'], ' ', pathinfo($filename, PATHINFO_FILENAME))),
                'size_human' => $bytes >= 1048576
                    ? number_format($bytes / 1048576, 2) . ' MB'
                    : number_format(max(1, $bytes / 1024), 1) . ' KB',
                'updated_at' => Carbon::createFromTimestamp(File::lastModified($path))->format('d M Y, H:i'),
                'url'        => asset('geojson/cipetir/' . $filename),
            ];
        }, $files);
    }
}
