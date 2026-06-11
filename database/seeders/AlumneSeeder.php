<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AlumneSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        DB::table('alumnes')->insert([
            'nom' => 'Michael',
            'cognoms' => 'Doe',
            'dni' => '11111111A',
            'data_naixement' => Carbon::create(2006, 1, 1),
            'telefon' => '111223344',
        ]);

        DB::table('alumnes')->insert([
            'nom' => 'Lorena',
            'cognoms' => 'Ipsum',
            'dni' => '11111111B',
            'data_naixement' => Carbon::create(2002, 2, 2),
            'telefon' => '111223345',
        ]);

        DB::table('alumnes')->insert([
            'nom' => 'Bart',
            'cognoms' => 'Simpson',
            'dni' => '11111111C',
            'data_naixement' => Carbon::create(2003, 03, 03),
            'telefon' => '111223355',
        ]);
    }
}
