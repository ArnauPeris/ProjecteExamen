<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GrupSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        DB::table('grups')->insert([
            'nom' => 'Grup1',
            'aula' => '025',
            'professor_id' => 2
        ]);

        DB::table('grups')->insert([
            'nom' => 'Grup2',
            'aula' => '026',
            'professor_id' => 3
        ]);

        DB::table('grups')->insert([
            'nom' => 'Grup3',
            'aula' => '101',
            'professor_id' => 1
        ]);
    }
}
