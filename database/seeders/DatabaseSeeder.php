<?php

namespace Database\Seeders;

use App\Models\House;
use App\Models\MeterReading;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name'     => 'System Admin',
            'email'    => 'admin@meter.local',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'phone'    => '+263771000001',
            'is_active'=> true,
            'email_verified_at' => now(),
        ]);

        // Create reader user
        $reader = User::create([
            'name'     => 'Field Reader',
            'email'    => 'reader@meter.local',
            'password' => Hash::make('password'),
            'role'     => 'reader',
            'phone'    => '+263771000002',
            'is_active'=> true,
            'email_verified_at' => now(),
        ]);
        // inside run() after reader creation
User::create([
    'name'     => 'Supervisor',
    'email'    => 'supervisor@meter.local',
    'password' => Hash::make('password'),
    'role'     => 'supervisor',
    'phone'    => '+263771000003',
    'is_active'=> true,
    'email_verified_at' => now(),
]);

// Optionally add one damaged meter report for demo
// \App\Models\DamagedMeter::create([...]);

        // Create 10 demo houses
        $houses = [
            ['account_number' => 'ACC-001', 'customer_name' => 'John Moyo',      'address' => '12 Samora Machel Ave',  'suburb' => 'Harare CBD',   'meter_serial' => 'MTR-001'],
            ['account_number' => 'ACC-002', 'customer_name' => 'Mary Dube',      'address' => '5 Borrowdale Rd',       'suburb' => 'Borrowdale',   'meter_serial' => 'MTR-002'],
            ['account_number' => 'ACC-003', 'customer_name' => 'Peter Ncube',    'address' => '88 Selous Ave',         'suburb' => 'Milton Park',  'meter_serial' => 'MTR-003'],
            ['account_number' => 'ACC-004', 'customer_name' => 'Grace Mutasa',   'address' => '3 Churchill Ave',       'suburb' => 'Avondale',     'meter_serial' => 'MTR-004'],
            ['account_number' => 'ACC-005', 'customer_name' => 'David Chikwanda','address' => '20 Arcturus Rd',        'suburb' => 'Greendale',    'meter_serial' => 'MTR-005'],
            ['account_number' => 'ACC-006', 'customer_name' => 'Faith Sibanda',  'address' => '7 Enterprise Rd',       'suburb' => 'Highlands',    'meter_serial' => 'MTR-006'],
            ['account_number' => 'ACC-007', 'customer_name' => 'Joseph Banda',   'address' => '45 Mazowe St',          'suburb' => 'Harare CBD',   'meter_serial' => 'MTR-007'],
            ['account_number' => 'ACC-008', 'customer_name' => 'Agnes Mwangi',   'address' => '9 Quinnington Rd',      'suburb' => 'Vainona',      'meter_serial' => 'MTR-008'],
            ['account_number' => 'ACC-009', 'customer_name' => 'Charles Zulu',   'address' => '14 King George Rd',     'suburb' => 'Avenues',      'meter_serial' => 'MTR-009'],
            ['account_number' => 'ACC-010', 'customer_name' => 'Rose Chirwa',    'address' => '2 Natal Rd',            'suburb' => 'Belgravia',    'meter_serial' => 'MTR-010'],
        ];

        $months = ['january','february','march','april','may','june',
                   'july','august','september','october','november','december'];

        foreach ($houses as $houseData) {
            $house = House::create(array_merge($houseData, [
                'city'            => 'Harare',
                'rate_per_unit'   => 0.50,
                'standing_charge' => 5.00,
                'status'          => 'active',
            ]));

            // Create readings for the past 6 months
            $baseReading = rand(1000, 5000);
            for ($i = 5; $i >= 0; $i--) {
                $monthIndex   = (int) date('n') - 1 - $i;
                $year         = date('Y');
                if ($monthIndex < 0) { $monthIndex += 12; $year--; }
                $consumed     = rand(50, 300);
                $readingValue = $baseReading + $consumed;
                $amountDue    = ($consumed * $house->rate_per_unit) + $house->standing_charge;

                MeterReading::create([
                    'house_id'        => $house->id,
                    'user_id'         => $reader->id,
                    'reading_value'   => $readingValue,
                    'previous_reading'=> $baseReading,
                    'amount_due'      => $amountDue,
                    'reading_date'    => date('Y-m-d', mktime(0, 0, 0, $monthIndex + 1, rand(1, 25), $year)),
                    'billing_period'  => $months[$monthIndex],
                    'billing_year'    => $year,
                    'status'          => $i > 0 ? ($i > 2 ? 'paid' : 'billed') : 'pending',
                    'unique_hash'     => Str::uuid(),
                    'latitude'        => -17.8252 + (rand(-100, 100) / 10000),
                    'longitude'       => 31.0335 + (rand(-100, 100) / 10000),
                ]);

                $baseReading = $readingValue;
            }
        }
    }
}
