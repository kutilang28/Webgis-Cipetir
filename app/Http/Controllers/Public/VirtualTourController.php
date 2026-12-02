<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\VirtualTour;
use Illuminate\Http\Request;

class VirtualTourController extends Controller
{
    /**
     * Display the fullscreen interactive Virtual Tour 360° landing page.
     */
    public function index(Request $request)
    {
        $tours = VirtualTour::active()
            ->ordered()
            ->get();

        $activeTour = null;
        if ($request->filled('tour')) {
            $param = $request->query('tour');
            $activeTour = $tours->firstWhere('slug', $param) ?? $tours->firstWhere('id', $param);
        }

        if (!$activeTour) {
            $activeTour = $tours->first();
        }

        $tourConfig = null;
        if ($activeTour && $activeTour->embed_type === 'pannellum') {
            $decoded = json_decode($activeTour->embed_code ?? '', true);
            $tourConfig = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        return view('public.home', compact('activeTour', 'tours', 'tourConfig'));
    }
}
