<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

// kategorie, position = poradi na strance
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Procesor', 'Základní deska', 'Paměť RAM', 'Grafická karta', 'Úložiště', 'Zdroj'];

        foreach ($categories as $index => $name) {
            $newRecord = new Category();
            $newRecord->name = $name;
            $newRecord->position = $index + 1;
            $newRecord->save();
        }
    }
}
