<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Conținutul FEPO: pagini, meniuri, fotografii, setări. Nu suprascrie o instalare existentă. */
    public function run(): void
    {
        $this->call(FepoSeeder::class);
    }
}
