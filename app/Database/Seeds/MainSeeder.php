<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // Users
        $this->db->table('users')->insertBatch([
            [
                'name'       => 'Super Admin',
                'email'      => 'admin@gmail.com',
                'phone'      => '08111111111',
                'password'   => password_hash('admin123', PASSWORD_BCRYPT),
                'role'       => 'admin',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'John Customer',
                'email'      => 'customer@gmail.com',
                'phone'      => '08222222222',
                'password'   => password_hash('customer123', PASSWORD_BCRYPT),
                'role'       => 'customer',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);

        // Fields
        $fields = [];
        $fieldNames = ['Lapangan A', 'Lapangan B', 'Lapangan C', 'Lapangan D', 'Lapangan E'];
        $types = ['indoor', 'indoor', 'outdoor', 'indoor', 'outdoor'];
        $prices = [80000, 80000, 60000, 80000, 60000];
        for ($i = 0; $i < 5; $i++) {
            $fields[] = [
                'name'         => $fieldNames[$i],
                'description'  => 'Lapangan futsal ' . ($types[$i] === 'indoor' ? 'indoor' : 'outdoor') . ' dengan rumput sintetis berkualitas',
                'type'         => $types[$i],
                'price_per_hour' => $prices[$i],
                'is_active'    => 1,
                'open_time'    => '08:00:00',
                'close_time'   => '22:00:00',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ];
        }
        $this->db->table('fields')->insertBatch($fields);

        // Settings
        $this->db->table('settings')->insertBatch([
            ['key' => 'app_name',          'value' => 'FutsalGo Booking System', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['key' => 'app_phone',         'value' => '6281234567890', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['key' => 'app_address',       'value' => 'Jl. Raya Futsal No. 1, Kota', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['key' => 'bank_name',         'value' => 'BCA', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['key' => 'bank_account',      'value' => '1234567890', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['key' => 'bank_holder',       'value' => 'FutsalGo Arena', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['key' => 'qris_image',        'value' => 'qris.png', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['key' => 'booking_expired_hours', 'value' => '24', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['key' => 'whatsapp_template', 'value' => 'Halo {nama}, konfirmasi booking #{kode} Lapangan {lapangan} tanggal {tanggal} jam {jam}. Total: Rp {total}. Terima kasih!', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ]);
    }
}
