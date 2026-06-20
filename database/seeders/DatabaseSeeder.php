<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Menghapus user dengan email yang sama jika ada (untuk menghindari error duplicate)
        User::where('email', 'admin@gmail.com')->delete();

        // Membuat akun Admin
        User::create([
            'name' => 'Admin Kasir',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
        ]);
        
        $this->command->info('Akun Admin berhasil dibuat: admin@gmail.com | password: admin123');
    }
}