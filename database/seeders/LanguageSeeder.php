<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('languages')->insert([

            ['language_name' => 'english'],
            ['language_name' => 'malayalam'],
            ['language_name' => 'tamil'],
            ['language_name' => 'spanish'],

        ]);
    }
}
