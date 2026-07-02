<?php

namespace Database\Seeders;

use App\Models\Ward;
use Illuminate\Database\Seeder;

class WardSeeder extends Seeder
{
    public function run(): void
    {
        $wards = [
            ['name' => 'Ward 1',  'code' => 'W1'],
            ['name' => 'Ward 3',  'code' => 'W3'],
            ['name' => 'Ward 5',  'code' => 'W5'],
            ['name' => 'Ward 7',  'code' => 'W7'],
            ['name' => 'Ward 9',  'code' => 'W9'],
            ['name' => 'Ward 12', 'code' => 'W12'],
        ];

        foreach ($wards as $ward) {
            Ward::firstOrCreate(
                ['code' => $ward['code']],
                ['name' => $ward['name']]
            );
        }
    }
}