<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('virtual_tour', function (Blueprint $table) {
            if (!Schema::hasColumn('virtual_tour', 'slug')) {
                $table->string('slug', 255)->nullable()->after('title');
            }
            if (!Schema::hasColumn('virtual_tour', 'tour_url')) {
                $table->string('tour_url', 500)->nullable()->after('description');
            }
            if (!Schema::hasColumn('virtual_tour', 'thumbnail')) {
                $table->string('thumbnail', 255)->nullable()->after('tour_url');
            }
            if (!Schema::hasColumn('virtual_tour', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });

        // Populate existing tour with proper defaults if null
        $existing = DB::table('virtual_tour')->whereNull('tour_url')->orWhere('tour_url', '')->get();
        foreach ($existing as $row) {
            $url = '/marzipano/sitiwinangun/index.html';
            if (!empty($row->embed_code) && preg_match('/src=["\']([^"\']+)["\']/', $row->embed_code, $matches)) {
                $url = $matches[1];
            }
            DB::table('virtual_tour')->where('id', $row->id)->update([
                'tour_url' => $url,
                'slug' => 'jelajah-virtual-360-desa-cipetir',
                'sort_order' => 1,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('virtual_tour', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('virtual_tour', 'sort_order')) $cols[] = 'sort_order';
            if (Schema::hasColumn('virtual_tour', 'thumbnail')) $cols[] = 'thumbnail';
            if (Schema::hasColumn('virtual_tour', 'tour_url')) $cols[] = 'tour_url';
            if (Schema::hasColumn('virtual_tour', 'slug')) $cols[] = 'slug';
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
