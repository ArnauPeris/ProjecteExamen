<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfessorSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        DB::table('professors')->insert([
            'nom' => 'John',
            'cognoms' => 'Doe',
            'email' => 'john.doe@example.com'
        ]);

        DB::table('professors')->insert([
            'nom' => 'Jane',
            'cognoms' => 'Doe',
            'email' => 'jane.doe@example.com'
        ]);

        DB::table('professors')->insert([
            'nom' => 'Jake',
            'cognoms' => 'Doe',
            'email' => 'jake.doe@example.com'
        ]);
    }
}
