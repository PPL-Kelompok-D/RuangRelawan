<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        $dataKomunitas = [
            [
                'nama_community' => 'Peduli Sesama Indonesia',
                'deskripsi' => 'Komunitas sosial yang berfokus pada kegiatan kemanusiaan, bantuan masyarakat, dan aksi kepedulian sosial.',
                'alamat' => 'Jl. Kebon Sirih No. 15',
                'kota' => 'Jakarta Pusat',
                'kontak' => '081234567801',
            ],
            [
                'nama_community' => 'Green Earth Community',
                'deskripsi' => 'Komunitas lingkungan yang aktif mengadakan penanaman pohon, bersih lingkungan, dan edukasi pengelolaan sampah.',
                'alamat' => 'Jl. Rawamangun Muka No. 10',
                'kota' => 'Jakarta Timur',
                'kontak' => '081234567802',
            ],
            [
                'nama_community' => 'Rumah Belajar Nusantara',
                'deskripsi' => 'Komunitas pendidikan yang menyediakan kegiatan belajar dan pendampingan untuk anak-anak.',
                'alamat' => 'Jl. Cipinang Besar Selatan No. 20',
                'kota' => 'Jakarta Timur',
                'kontak' => '081234567803',
            ],
            [
                'nama_community' => 'Sahabat Peduli Anak',
                'deskripsi' => 'Komunitas yang bergerak dalam kegiatan sosial, pendampingan anak, dan pemberdayaan keluarga.',
                'alamat' => 'Jl. Kemang Raya No. 25',
                'kota' => 'Jakarta Selatan',
                'kontak' => '081234567804',
            ],
            [
                'nama_community' => 'Komunitas Sehat Bersama',
                'deskripsi' => 'Komunitas yang mengadakan kegiatan kesehatan masyarakat, edukasi hidup sehat, dan pemeriksaan kesehatan gratis.',
                'alamat' => 'Jl. Danau Sunter Utara No. 12',
                'kota' => 'Jakarta Utara',
                'kontak' => '081234567805',
            ],
        ];

        $users = DB::table('users')
            ->where('role', 'community')
            ->orderBy('id')
            ->get(['id']);

        if ($users->isEmpty()) {
            throw new \RuntimeException(
                'Belum ada akun dengan role community. Buat akun komunitas terlebih dahulu.'
            );
        }

        foreach ($users as $index => $user) {
            $data = $dataKomunitas[$index % count($dataKomunitas)];

            DB::table('communities')->updateOrInsert(
                ['user_id' => $user->id],
                array_merge($data, [
                    'status_verifikasi' => 'verified',
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
