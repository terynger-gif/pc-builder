<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Component;
use Illuminate\Database\Seeder;

// testovaci dily, 3 na kategorii, ceny vymyslene
class ComponentSeeder extends Seeder
{
    public function run(): void
    {
        $components = [
            'Procesor' => [
                ['manufacturer' => 'AMD', 'name' => 'Ryzen 5 7600', 'price' => 4990, 'socket' => 'AM5', 'watts' => 65],
                ['manufacturer' => 'AMD', 'name' => 'Ryzen 7 7800X3D', 'price' => 10990, 'socket' => 'AM5', 'watts' => 120],
                ['manufacturer' => 'Intel', 'name' => 'Core i5-14400', 'price' => 4790, 'socket' => 'LGA1700', 'watts' => 65],
            ],
            'Základní deska' => [
                ['manufacturer' => 'ASRock', 'name' => 'B650M Pro RS', 'price' => 3290, 'socket' => 'AM5', 'memory_type' => 'DDR5'],
                ['manufacturer' => 'MSI', 'name' => 'PRO B760M-A', 'price' => 3490, 'socket' => 'LGA1700', 'memory_type' => 'DDR5'],
                ['manufacturer' => 'Gigabyte', 'name' => 'B760M DS3H DDR4', 'price' => 2490, 'socket' => 'LGA1700', 'memory_type' => 'DDR4'],
            ],
            'Paměť RAM' => [
                ['manufacturer' => 'Kingston', 'name' => 'Fury 32 GB DDR5', 'price' => 2490, 'memory_type' => 'DDR5'],
                ['manufacturer' => 'G.Skill', 'name' => 'Ripjaws 32 GB DDR5', 'price' => 2790, 'memory_type' => 'DDR5'],
                ['manufacturer' => 'Corsair', 'name' => 'Vengeance 16 GB DDR4', 'price' => 990, 'memory_type' => 'DDR4'],
            ],
            'Grafická karta' => [
                ['manufacturer' => 'NVIDIA', 'name' => 'GeForce RTX 5060 8 GB', 'price' => 8490, 'watts' => 145],
                ['manufacturer' => 'AMD', 'name' => 'Radeon RX 9060 XT 16 GB', 'price' => 9290, 'watts' => 160],
                ['manufacturer' => 'NVIDIA', 'name' => 'GeForce RTX 5070 12 GB', 'price' => 15490, 'watts' => 250],
            ],
            'Úložiště' => [
                ['manufacturer' => 'Samsung', 'name' => '990 EVO 1 TB', 'price' => 1890, 'watts' => 5],
                ['manufacturer' => 'Kingston', 'name' => 'NV3 500 GB', 'price' => 890, 'watts' => 5],
                ['manufacturer' => 'WD', 'name' => 'Blue SN580 2 TB', 'price' => 2990, 'watts' => 5],
            ],
            'Zdroj' => [
                ['manufacturer' => 'Seasonic', 'name' => 'G12 GC 650 W', 'price' => 1990, 'watts' => 650],
                ['manufacturer' => 'be quiet!', 'name' => 'System Power 10 450 W', 'price' => 1290, 'watts' => 450],
                ['manufacturer' => 'Corsair', 'name' => 'RM850e 850 W', 'price' => 2990, 'watts' => 850],
            ],
        ];

        foreach ($components as $categoryName => $items) {
            // id kategorie podle nazvu
            $category = Category::where('name', $categoryName)->first();

            foreach ($items as $item) {
                $item['category_id'] = $category->id;
                Component::create($item);
            }
        }
    }
}
