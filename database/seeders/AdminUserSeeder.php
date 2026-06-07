<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah user dengan email admin sudah ada
        $admin = DB::table('users')->where('email', 'admin@velorina.com')->first();
        
        if (!$admin) {
            // Jika belum ada, buat baru
            DB::table('users')->insert([
                'name' => 'Administrator',
                'email' => 'admin@velorina.com',
                'email_verified_at' => now(),
                'password' => Hash::make('admin123'),
                'is_admin' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            echo "✅ Admin user berhasil dibuat!\n";
        } else {
            // Jika sudah ada, update jadi admin
            DB::table('users')->where('email', 'admin@velorina.com')->update([
                'is_admin' => true,
                'password' => Hash::make('admin123'),
            ]);
            echo "✅ User dengan email {$admin->email} sudah diupdate menjadi admin!\n";
        }
    }
}