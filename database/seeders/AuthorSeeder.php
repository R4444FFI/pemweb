<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        \App\Models\Author::create(['name' => 'Andrea Hirata', 'email' => 'andrea@example.com']);
        \App\Models\Author::create(['name' => 'Nabil Pasha', 'email' => 'nabil@example.com']);
    }
}
