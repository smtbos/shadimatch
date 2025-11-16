<?php

namespace Database\Seeders;

use App\Models\Rashi;
use Illuminate\Database\Seeder;

class RashiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rashis = array(
            "Mesh",
            "Vrushbh",
            "Mithun",
            "Kark",
            "Singh",
            "Kanya",
            "Tula",
            "Vrushik",
            "Dhan",
            "Makar",
            "Kumbh",
            "Min",
        );

        foreach ($rashis as $rashi) {
            Rashi::create(['name' => $rashi]);
        }
    }
}
