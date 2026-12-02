<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SuaraUntadSeeder extends Seeder
{
    public function run(): void
    {
        $username = getenv('ADMIN_USERNAME') ?: 'admin';
        $password = getenv('ADMIN_PASSWORD') ?: 'admin123';

        // Read CI4 .env values via service config when getenv misses them.
        $username = env('ADMIN_USERNAME', $username);
        $password = env('ADMIN_PASSWORD', $password);

        $db = db_connect();

        if ($db->table('admins')->where('username', $username)->countAllResults() === 0) {
            $db->table('admins')->insert([
                'username'      => $username,
                'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            ]);
        }

        $now = date('Y-m-d H:i:s');

        $samples = [
            ['Fasilitas', 'AC ruang kelas tidak dingin', 'AC di ruang kelas B.2.1 tidak mengeluarkan udara dingin sejak pekan lalu.', 'Menunggu'],
            ['Layanan',   'Antrian BAAK terlalu lama',    'Pemrosesan KRS di BAAK membutuhkan waktu lebih dari dua jam setiap hari.', 'Diproses'],
            ['Akademik',  'Jadwal ujian bentrok',         'Jadwal ujian dua mata kuliah wajib bentrok pada slot yang sama.', 'Diverifikasi'],
        ];

        $complaints = $db->table('complaints');

        foreach ($samples as $i => $s) {
            $complaints->insert([
                'ticket_code'  => sprintf('PGD-%04d', $i + 1),
                'category'     => $s[0],
                'title'        => $s[1],
                'description'  => $s[2],
                'is_anonymous' => 1,
                'reporter_name' => null,
                'status'       => $s[3],
                'created_at'   => $now,
                'deleted_at'   => null,
            ]);
        }
    }
}
