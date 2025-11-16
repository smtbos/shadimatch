<?php

namespace Database\Seeders;

use App\Models\Nakshtra;
use Illuminate\Database\Seeder;

class NakshtraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nakshtras = array(
            "Ashwini",
            "Bharani",
            "Krittika",
            "Rohini",
            "Mrigshira",
            "Ardra",
            "Punarvasu",
            "Pushya",
            "Ashlesha",
            "Magha",
            "Poorv Phalguni",
            "Uttar Phalguni",
            "Hasta",
            "Chitra",
            "Swati",
            "Vishakha",
            "Anuradha",
            "Jyeshtha",
            "Mool",
            "Poorv Ashadh",
            "Uttar Ashadh",
            "Shravan",
            "Dhanishtha",
            "Shatabhisha",
            "Poorv Bhadrapad",
            "Uttar Bhadrapad",
            "Revati",
        );

        foreach ($nakshtras as $nakshtra) {
            Nakshtra::create(['name' => $nakshtra]);
        }
    }
}
