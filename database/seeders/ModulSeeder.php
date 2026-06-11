<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModulSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        DB::table('moduls')->insert([
            'nom' => 'M7 - Desenvolupament en entorn servidor',
            'hores' => 365,
        ]);

        DB::table('moduls')->insert([
            'nom' => 'M6 - Desenvolupament en entorn client',
            'hores' => 365,
        ]);

        DB::table('moduls')->insert([
            'nom' => "M8 - Desplegament d'aplicacions web",
            'hores' => 365,
        ]);
    }
}
