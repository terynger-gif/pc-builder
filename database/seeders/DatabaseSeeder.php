<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// poradi je dulezite kvuli FK
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ComponentSeeder::class,
            UserSeeder::class,
            BuildSeeder::class,
        ]);
    }
}
