<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create admin role if it doesn't exist
        DB::table('admin_roles')->insertOrIgnore([
            'id' => 1,
            'name' => 'Master Admin',
            'module_access' => null,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('admins')->updateOrInsert(
            ['id' => 1],
            [
                'f_name' => 'Master Admin',
                'l_name' => 'Khandakar',
                'phone' => '01759412381',
                'email' => 'admin@admin.com',
                'image' => 'def.png',
                'password' => bcrypt(12345678),
                'remember_token' => Str::random(10),
                'identity_number' => 'ADMIN001',
                'identity_type' => 'admin_id',
                'identity_image' => 'def.png',
                'admin_role_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        );
    }
}
