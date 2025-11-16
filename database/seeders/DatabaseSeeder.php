<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Smit',
            'email' => 'smtbos@gmail.com',
            'password' => bcrypt('Smit@007'),
        ]);

        $this->call([
            RashiSeeder::class,
            NakshtraSeeder::class,
            GunSeeder::class,
            NadiSeeder::class,
            StatusSeeder::class,
        ]);
    }
}
