<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@desacipetir.id'],
            [
                'name'            => 'Administrator Desa Cipetir',
                'email'           => 'admin@desacipetir.id',
                'password'        => Hash::make('Cipetir@2025'),
                'role'            => 'superadmin',
                'is_active'       => true,
                'failed_attempts' => 0,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]
        );
    }
}
