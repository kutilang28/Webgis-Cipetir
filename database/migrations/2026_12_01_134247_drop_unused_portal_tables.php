<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop foreign key constraint & obsolete artisan_id column on production_locations
        if (Schema::hasTable('production_locations') && Schema::hasColumn('production_locations', 'artisan_id')) {
            Schema::table('production_locations', function (Blueprint $table) {
                $table->dropForeign(['artisan_id']);
                $table->dropColumn('artisan_id');
            });
        }

        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('collections');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('board_members');
        Schema::dropIfExists('history_pages');
        Schema::dropIfExists('village_profile');
        Schema::dropIfExists('village_profiles');
        Schema::dropIfExists('production_stages');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('artisans');

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // One-way cleanup migration for deprecated portal modules.
    }
};
