<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update village profile coordinates to Desa Cipetir
        DB::table('village_profile')
            ->where('id', 1)
            ->update([
                'address' => 'Jl. Cagak Renged Padangenyang Rt. 13/04, Desa Cipetir, Kec. Kadudampit, Kab. Sukabumi',
                'latitude' => -6.845833,
                'longitude' => 106.912500,
            ]);
    }

    public function down(): void
    {
        // No-op
    }
};
