<?php

namespace Database\Seeders;

use App\Models\Nadi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NadiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nadis = ['Adi', 'Madhya', 'Antya'];

        foreach ($nadis as $nadiName) {
            Nadi::create(['name' => $nadiName]);
        }
    }
}
