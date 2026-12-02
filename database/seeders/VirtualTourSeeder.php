<?php

namespace Database\Seeders;

use App\Models\VirtualTour;
use Illuminate\Database\Seeder;

class VirtualTourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $iframeCode = '<iframe src="/vt360/cipetir/index.html" width="100%" height="700" frameborder="0" allowfullscreen allow="fullscreen" title="Virtual Tour 360° Desa Cipetir" style="border:0;display:block;"></iframe>';

        if (VirtualTour::count() === 0) {
            VirtualTour::create([
                'title'           => 'Jelajah Virtual 360° Desa Cipetir',
                'slug'            => 'jelajah-virtual-360-desa-cipetir',
                'description'     => 'Telusuri panorama 360° lingkungan Desa Cipetir, Kecamatan Kadudampit, Kabupaten Sukabumi di kaki Gunung Gede Pangrango.',
                'tour_url'        => '/vt360/cipetir/index.html',
                'thumbnail'       => null,
                'embed_type'      => 'marzipano',
                'embed_code'      => $iframeCode,
                'sanitized_code'  => $iframeCode,
                'is_active'       => true,
                'sort_order'      => 1,
                'version_history' => [],
                'updated_by'      => null,
            ]);
        }
    }
}
