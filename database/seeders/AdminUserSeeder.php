<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Membuat akun awal untuk lingkungan lokal/UAT.
 *
 * Kredensial TIDAK ditulis di repositori. Isi ADMIN_EMAIL dan ADMIN_PASSWORD
 * di .env sebelum menjalankan seeder. Tanpa keduanya, seeder dilewati.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL/ADMIN_PASSWORD kosong; akun admin tidak dibuat.');

            return;
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Administrator EGZY'),
                'password' => $password,
            ]
        );

        $user->assignRole('admin');
    }
}
