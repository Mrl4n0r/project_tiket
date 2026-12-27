<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SmartpassSeeder extends Seeder
{
    private function generateUuidV4(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Bersihkan tabel agar seeder aman dijalankan ulang
        $this->db->disableForeignKeyChecks();
        $this->db->table('tickets')->truncate();
        $this->db->table('orders')->truncate();
        $this->db->table('api_tokens')->truncate();
        $this->db->table('events')->truncate();
        $this->db->table('users')->truncate();
        $this->db->enableForeignKeyChecks();

        // 1. 7 User Demo (1 admin, 4 customer, 2 officer)
        $adminPass = password_hash('admin123', PASSWORD_BCRYPT);
        $demoPass  = password_hash('password123', PASSWORD_BCRYPT);

        $users = [
            ['name' => 'Admin SmartPass', 'email' => 'admin@smartpass.id', 'password' => $adminPass, 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Budi Santoso', 'email' => 'customer@smartpass.id', 'password' => $demoPass, 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Petugas Pintu 1', 'email' => 'officer@smartpass.id', 'password' => $demoPass, 'role' => 'officer', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Siti Rahma', 'email' => 'siti@smartpass.id', 'password' => $demoPass, 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Andi Wijaya', 'email' => 'andi@smartpass.id', 'password' => $demoPass, 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Rina Kusuma', 'email' => 'rina@smartpass.id', 'password' => $demoPass, 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Petugas Pintu 2', 'email' => 'officer2@smartpass.id', 'password' => $demoPass, 'role' => 'officer', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('users')->insertBatch($users);

        // 2. 8 Event Demo
        $events = [
            [
                'title'           => 'Banjarmasin Music Fest 2026',
                'description'     => 'Festival musik tahunan dengan penampilan band indie dan pop nasional.',
                'event_date'      => date('Y-m-d H:i:s', strtotime('+14 days 19:00')),
                'location'        => 'Siring Menara Pandang, Banjarmasin',
                'price'           => 150000,
                'quota'           => 500,
                'quota_remaining' => 494,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'title'           => 'UNISKA Tech Summit 2026',
                'description'     => 'Konferensi teknologi mobile, AI, dan cloud computing untuk mahasiswa & developer.',
                'event_date'      => date('Y-m-d H:i:s', strtotime('+21 days 09:00')),
                'location'        => 'Auditorium UNISKA MAB, Banjarmasin',
                'price'           => 75000,
                'quota'           => 300,
                'quota_remaining' => 296,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'title'           => 'Pameran Seni Rupa Borneo',
                'description'     => 'Pameran lukisan, instalasi modern, dan karya kreatif seniman Kalimantan.',
                'event_date'      => date('Y-m-d H:i:s', strtotime('+10 days 10:00')),
                'location'        => 'Taman Budaya Kalimantan Selatan',
                'price'           => 50000,
                'quota'           => 200,
                'quota_remaining' => 196,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'title'           => 'Borneo Coffee & Culinary Expo',
                'description'     => 'Expo kopi nusantara, kompetisi latte art, dan bazar kuliner lokal.',
                'event_date'      => date('Y-m-d H:i:s', strtotime('+30 days 11:00')),
                'location'        => 'Duta Mall Atrium, Banjarmasin',
                'price'           => 35000,
                'quota'           => 400,
                'quota_remaining' => 398,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'title'           => 'Workshop Flutter & GetX Intensive',
                'description'     => 'Pelatihan membangun aplikasi mobile production-ready selama satu hari penuh.',
                'event_date'      => date('Y-m-d H:i:s', strtotime('+7 days 08:30')),
                'location'        => 'Lab Pemrograman FTI UNISKA',
                'price'           => 100000,
                'quota'           => 80,
                'quota_remaining' => 78,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'title'           => 'Stand-Up Comedy Night Banjarmasin',
                'description'     => 'Malam komedi spesial bersama komika nasional dan komunitas lokal.',
                'event_date'      => date('Y-m-d H:i:s', strtotime('+18 days 19:30')),
                'location'        => 'Gedung Sultan Suriansyah',
                'price'           => 120000,
                'quota'           => 250,
                'quota_remaining' => 250,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'title'           => 'Wisata Susur Sungai Lok Baintan',
                'description'     => 'Paket wisata budaya pasar terapung lengkap dengan sarapan tradisional.',
                'event_date'      => date('Y-m-d H:i:s', strtotime('+5 days 06:00')),
                'location'        => 'Dermaga Siring Tendean',
                'price'           => 85000,
                'quota'           => 100,
                'quota_remaining' => 100,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'title'           => 'E-Sports Championship Kalimantan',
                'description'     => 'Turnamen final regional Mobile Legends & Valorant tingkat kampus.',
                'event_date'      => date('Y-m-d H:i:s', strtotime('+25 days 13:00')),
                'location'        => 'GOR Hasanuddin HM, Banjarmasin',
                'price'           => 45000,
                'quota'           => 600,
                'quota_remaining' => 600,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];
        $this->db->table('events')->insertBatch($events);

        // 3. 8 Order Demo & 16 Tiket Demo
        // User ID: 2=customer@smartpass.id, 3=officer@smartpass.id, 4=siti, 5=andi, 6=rina
        $orderConfigs = [
            ['user_id' => 2, 'event_id' => 1, 'quantity' => 2, 'price' => 150000, 'status' => 'paid',    'used_count' => 1],
            ['user_id' => 2, 'event_id' => 2, 'quantity' => 2, 'price' => 75000,  'status' => 'paid',    'used_count' => 0],
            ['user_id' => 2, 'event_id' => 3, 'quantity' => 2, 'price' => 50000,  'status' => 'paid',    'used_count' => 0],
            ['user_id' => 2, 'event_id' => 4, 'quantity' => 2, 'price' => 35000,  'status' => 'pending', 'used_count' => 0],
            ['user_id' => 4, 'event_id' => 1, 'quantity' => 2, 'price' => 150000, 'status' => 'paid',    'used_count' => 0],
            ['user_id' => 5, 'event_id' => 1, 'quantity' => 2, 'price' => 150000, 'status' => 'paid',    'used_count' => 1],
            ['user_id' => 6, 'event_id' => 2, 'quantity' => 2, 'price' => 75000,  'status' => 'paid',    'used_count' => 0],
            ['user_id' => 4, 'event_id' => 5, 'quantity' => 4, 'price' => 100000, 'status' => 'paid',    'used_count' => 0],
        ];
        // Total tiket dari order berstatus paid = 2 + 2 + 2 + 2 + 2 + 2 + 4 = 16 tiket

        foreach ($orderConfigs as $cfg) {
            $isPaid = $cfg['status'] === 'paid';
            $this->db->table('orders')->insert([
                'user_id'       => $cfg['user_id'],
                'event_id'      => $cfg['event_id'],
                'quantity'      => $cfg['quantity'],
                'total_amount'  => $cfg['quantity'] * $cfg['price'],
                'status'        => $cfg['status'],
                'payment_proof' => $isPaid ? 'uploads/proofs/demo_proof.jpg' : null,
                'paid_at'       => $isPaid ? $now : null,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
            $orderId = $this->db->insertID();

            if ($isPaid) {
                for ($i = 0; $i < $cfg['quantity']; $i++) {
                    $isUsed = $i < $cfg['used_count'];
                    $this->db->table('tickets')->insert([
                        'order_id'      => $orderId,
                        'event_id'      => $cfg['event_id'],
                        'user_id'       => $cfg['user_id'],
                        'ticket_code'   => $this->generateUuidV4(),
                        'status'        => $isUsed ? 'used' : 'paid',
                        'used_at'       => $isUsed ? $now : null,
                        'checked_in_by' => $isUsed ? 3 : null,
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ]);
                }
            }
        }
    }
}
