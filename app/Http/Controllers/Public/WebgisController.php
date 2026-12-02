<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ProductionLocation;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class WebgisController extends Controller
{
    /**
     * Display the interactive WebGIS map & village facilities directory.
     */
    public function index()
    {
        $locations = ProductionLocation::where('is_open_visit', true)
            ->orderBy('id', 'asc')
            ->get();

        $geoJsonDir = public_path('geojson/cipetir');
        $geoJsonLayers = [];

        if (File::exists($geoJsonDir)) {
            $files = File::glob($geoJsonDir . '/*.{geojson,json}', GLOB_BRACE) ?: [];
            sort($files, SORT_NATURAL | SORT_FLAG_CASE);

            foreach ($files as $filePath) {
                $filename = basename($filePath);
                $baseName = pathinfo($filename, PATHINFO_FILENAME);
                $formattedName = Str::title(str_replace(['-', '_'], ' ', $baseName));

                $geoJsonLayers[] = [
                    'filename' => $filename,
                    'name'     => $formattedName,
                    'url'      => asset('geojson/cipetir/' . $filename),
                ];
            }
        }

        return view('public.webgis', compact('locations', 'geoJsonLayers'));
    }
}
