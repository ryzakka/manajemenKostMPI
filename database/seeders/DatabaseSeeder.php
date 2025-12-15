<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\Contract;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin (Pemilik Kost)
        User::create([
            'name' => 'Juragan Kost',
            'email' => 'admin@kost.com',
            'password' => Hash::make('password'), // passwordnya: password
            'role' => 'admin',
        ]);

        // 2. Buat Akun Penghuni Contoh
        $userTenant = User::create([
            'name' => 'Dhimas Penghuni',
            'email' => 'dhimas@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'tenant',
        ]);

        // 3. Buat Data Kamar (10 Kamar)
        // Kamar A1 - A5 (Lantai 1)
        for ($i = 1; $i <= 5; $i++) {
            Room::create([
                'room_number' => 'A' . $i,
                'floor' => 1,
                'type' => 'Standard',
                'price' => 800000,
                'status' => 'available',
                'description' => 'Kamar standar, kasur busa, kipas angin.',
            ]);
        }
        
        // Kamar B1 (VIP)
        $vipRoom = Room::create([
            'room_number' => 'B1',
            'floor' => 2,
            'type' => 'VIP',
            'price' => 1500000,
            'status' => 'occupied', // Kita set terisi
            'description' => 'AC, KM Dalam, Springbed.',
        ]);

        // 4. Buat Data Profil Penghuni (Link ke User Dhimas)
        $tenant = Tenant::create([
            'user_id' => $userTenant->id,
            'name' => 'Dhimas Penghuni',
            'nik' => '3301234567890001',
            'phone' => '081234567890',
            'emergency_contact' => 'Budi (081298765432)',
            'status' => 'active',
        ]);

        // 5. Buat Kontrak (Dhimas menempati kamar B1)
        Contract::create([
            'tenant_id' => $tenant->id,
            'room_id' => $vipRoom->id,
            'start_date' => now()->subMonth(), // Masuk bulan lalu
            'end_date' => now()->addMonths(11), // Kontrak setahun
            'price_per_month' => 1500000,
            'status' => 'active',
        ]);
    }
}
