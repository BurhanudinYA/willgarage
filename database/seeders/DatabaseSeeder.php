<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Service;
use App\Models\ServiceAppointment;
use App\Models\ServiceDetail;
use App\Models\Sparepart;
use App\Models\StockLog;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    use WithoutModelEvents;

    public function run(): void {
        $this->call([
            UserSeeder::class,
        ]);

        $now = Carbon::now('Asia/Jakarta');

        // 1. Users (4 Role RBAC)
        $admin = User::updateOrCreate(
            ['email' => 'admin@willgarage.id'],
            [
                'name' => 'M. Wildan',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
                'phone' => '081210000001',
            ]
        );

        $advisor = User::updateOrCreate(
            ['email' => 'advisor@willgarage.id'],
            [
                'name' => 'Rio Haryanto',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_SERVICE_ADVISOR,
                'phone' => '081210000002',
            ]
        );

        $mechanic1 = User::updateOrCreate(
            ['email' => 'bilal@willgarage.id'],
            [
                'name' => 'Bilal Ibrahim',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_MECHANIC,
                'phone' => '081210000003',
            ]
        );

        $mechanic2 = User::updateOrCreate(
            ['email' => 'rusdi@willgarage.id'],
            [
                'name' => 'Rusdi Gunadi',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_MECHANIC,
                'phone' => '081210000004',
            ]
        );

        $mechanic3 = User::updateOrCreate(
            ['email' => 'rahman@willgarage.id'],
            [
                'name' => 'Rahman',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_MECHANIC,
                'phone' => '081210000005',
            ]
        );

        $customer1 = User::updateOrCreate(
            ['email' => 'burhanudin@willgarage.id'],
            [
                'name' => 'Burhanudin Athallah',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '081210000006',
            ]
        );

        $customer2 = User::updateOrCreate(
            ['email' => 'catherina@willgarage.id'],
            [
                'name' => 'Catherina',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '081210000007',
            ]
        );

        $customer3 = User::updateOrCreate(
            ['email' => 'ziko@willgarage.id'],
            [
                'name' => 'Ziko Harnadi',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '081210000008',
            ]
        );

        // 2. Vehicles
        $vehicle1 = Vehicle::updateOrCreate(
            ['license_plate' => 'B 7 A'],
            [
                'user_id' => $customer1->user_id,
                'vehicle_type' => 'Mobil',
                'brand_and_model' => 'Rolls-Royce Phantom',
                'year' => 2023,
            ]
        );

        $vehicle2 = Vehicle::updateOrCreate(
            ['license_plate' => 'B 48 CVK'],
            [
                'user_id' => $customer2->user_id,
                'vehicle_type' => 'Mobil',
                'brand_and_model' => 'BMW M3 Touring',
                'year' => 2024,
            ]
        );

        $vehicle3 = Vehicle::updateOrCreate(
            ['license_plate' => 'B 51 AJA'],
            [
                'user_id' => $customer3->user_id,
                'vehicle_type' => 'Mobil',
                'brand_and_model' => 'Subaru BRZ',
                'year' => 2022,
            ]
        );

        $vehicle4 = Vehicle::updateOrCreate(
            ['license_plate' => 'B 9999 WG'],
            [
                'user_id' => $customer1->user_id,
                'vehicle_type' => 'Mobil',
                'brand_and_model' => 'Porsche 911 GT3',
                'year' => 2023,
            ]
        );

        // 3. Services
        $serviceBerkala = Service::updateOrCreate(
            ['service_name' => 'Servis Berkala 20.000 KM'],
            [
                'category' => 'mobil',
                'price' => 1500000,
                'description' => 'Pengecekan menyeluruh mesin, rem, kaki-kaki, dan kelistrikan.',
            ]
        );

        $serviceRem = Service::updateOrCreate(
            ['service_name' => 'Overhaul Sistem Pengereman & Spooring'],
            [
                'category' => 'mobil',
                'price' => 1200000,
                'description' => 'Pembersihan kaliper, penggantian kampas rem, dan kalibrasi roda.',
            ]
        );

        // 4. Spareparts & StockLog
        $oliSintetik = Sparepart::updateOrCreate(
            ['part_code' => 'SP-OIL-001'],
            [
                'part_name' => 'Oli Mesin Full Synthetic 5W-40 (4L)',
                'stock' => 24,
                'purchase_price' => 750000,
                'selling_price' => 1100000,
            ]
        );

        $kampasRem = Sparepart::updateOrCreate(
            ['part_code' => 'SP-BRK-002'],
            [
                'part_name' => 'Ceramic Brake Pad Set Front',
                'stock' => 12,
                'purchase_price' => 1350000,
                'selling_price' => 1850000,
            ]
        );

        if (StockLog::count() === 0) {
            StockLog::create([
                'sparepart_id' => $oliSintetik->sparepart_id,
                'user_id' => $advisor->user_id,
                'type' => 'in',
                'quantity' => 24,
                'description' => 'Stok awal gudang WillGarage',
            ]);
        }

        // 5. Service Appointments (Sesuai kolom migration: tanpa complaint)
        if (ServiceAppointment::count() === 0) {
            // Pit 1 (Sedang Dikerjakan - Milik Customer 1 & Mechanic 1)
            $app1 = ServiceAppointment::create([
                'vehicle_id' => $vehicle1->vehicle_id,
                'service_advisor_id' => $advisor->user_id,
                'mechanic_id' => $mechanic1->user_id,
                'booking_date' => $now->copy()->setTime(9, 0),
                'status' => 'Sedang Dikerjakan',
            ]);

            ServiceDetail::create([
                'appointment_id' => $app1->appointment_id,
                'service_id' => $serviceBerkala->service_id,
                'sparepart_id' => null,
                'quantity' => 1,
                'subtotal' => 1500000,
            ]);

            ServiceDetail::create([
                'appointment_id' => $app1->appointment_id,
                'service_id' => null,
                'sparepart_id' => $oliSintetik->sparepart_id,
                'quantity' => 2,
                'subtotal' => 2200000,
            ]);

            // Pit 2 (Sedang Dikerjakan - Mechanic 2)
            $app2 = ServiceAppointment::create([
                'vehicle_id' => $vehicle2->vehicle_id,
                'service_advisor_id' => $advisor->user_id,
                'mechanic_id' => $mechanic2->user_id,
                'booking_date' => $now->copy()->setTime(10, 0),
                'status' => 'Sedang Dikerjakan',
            ]);

            ServiceDetail::create([
                'appointment_id' => $app2->appointment_id,
                'service_id' => $serviceRem->service_id,
                'sparepart_id' => $kampasRem->sparepart_id,
                'quantity' => 1,
                'subtotal' => 3050000,
            ]);

            // Pit 3 (Sedang Dikerjakan - Mechanic 3)
            $app3 = ServiceAppointment::create([
                'vehicle_id' => $vehicle3->vehicle_id,
                'service_advisor_id' => $advisor->user_id,
                'mechanic_id' => $mechanic3->user_id,
                'booking_date' => $now->copy()->setTime(11, 0),
                'status' => 'Sedang Dikerjakan',
            ]);

            ServiceDetail::create([
                'appointment_id' => $app3->appointment_id,
                'service_id' => $serviceBerkala->service_id,
                'sparepart_id' => null,
                'quantity' => 1,
                'subtotal' => 1500000,
            ]);

            // Antrean Menunggu (Untuk verifikasi Service Advisor & antrean Mechanic 1)
            $app4 = ServiceAppointment::create([
                'vehicle_id' => $vehicle4->vehicle_id,
                'service_advisor_id' => $advisor->user_id,
                'mechanic_id' => $mechanic1->user_id,
                'booking_date' => $now->copy()->setTime(14, 0),
                'status' => 'Menunggu',
            ]);

            ServiceDetail::create([
                'appointment_id' => $app4->appointment_id,
                'service_id' => $serviceRem->service_id,
                'sparepart_id' => null,
                'quantity' => 1,
                'subtotal' => 1200000,
            ]);

            // 6. Transaksi Selesai & Lunas dalam Minggu Ini
            $weeklySamples = [
                ['daysAgo' => 4, 'total' => 4200000, 'method' => 'Transfer'],
                ['daysAgo' => 3, 'total' => 6800000, 'method' => 'QRIS'],
                ['daysAgo' => 2, 'total' => 2500000, 'method' => 'Cash'],
                ['daysAgo' => 1, 'total' => 5400000, 'method' => 'Transfer'],
                ['daysAgo' => 0, 'total' => 8100000, 'method' => 'QRIS'],
            ];

            foreach ($weeklySamples as $idx =>$sample) {
                $txDate =$now->copy()->subDays($sample['daysAgo']);$completedApp = ServiceAppointment::create([
                    'vehicle_id' => $vehicle1->vehicle_id,
                    'service_advisor_id' => $advisor->user_id,
                    'mechanic_id' => $mechanic1->user_id,
                    'booking_date' => $txDate,
                    'status' => 'Selesai',
                ]);

                $tax =$sample['total'] * 0.11;
                $transaction = new Transaction([
                    'invoice_number' => 'INV-WG-' . $txDate->format('Ymd') . '-00' . ($idx + 1), 'appointment_id' =>$completedApp->appointment_id,
                    'cashier_id' => $advisor->user_id,
                    'total_amount' => $sample['total'],
                    'tax' => $tax,
                    'grand_total' => $sample['total'] +$tax,
                    'payment_method' => $sample['method'],
                    'payment_status' => 'Lunas',
                ]);
                $transaction->created_at =$txDate;
                $transaction->save();
            }
        }
    }
}
