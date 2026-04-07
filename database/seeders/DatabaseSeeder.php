<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Aspirasi;
use App\Models\Feedback;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
        ]);

        $kategoriData = [
            ['nama' => 'Kebersihan', 'deskripsi' => 'Aspirasi terkait kebersihan lingkungan sekolah.'],
            ['nama' => 'Fasilitas', 'deskripsi' => 'Masalah dan saran fasilitas ruang kelas, WC, laboratorium.'],
            ['nama' => 'Keamanan', 'deskripsi' => 'Keluhan tentang keamanan sekolah dan sarana keamanan.'],
        ];

        foreach ($kategoriData as $data) {
            Kategori::firstOrCreate(['nama' => $data['nama']], $data);
        }

        $user = User::firstOrCreate(
            ['email' => 'siswa@sekolah.test'],
            [
                'name' => 'Siswa Contoh',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
            ]
        );

        $kategori = Kategori::first();

        $aspirasi = Aspirasi::firstOrCreate(
            [
                'user_id' => $user->id,
                'kategori_id' => $kategori->id,
                'lokasi' => 'Ruang Kelas 10',
            ],
            [
                'ket' => 'Lampu kelas sering mati dan stop kontak rusak.',
                'status' => 'Menunggu',
            ]
        );

        Feedback::firstOrCreate(
            [
                'aspirasi_id' => $aspirasi->id,
                'user_id' => $user->id,
            ],
            [
                'pesan' => 'Terima kasih, aspirasi Anda akan segera kami tindak lanjuti.',
                'status' => 'Tanggapan',
            ]
        );
    }
}
