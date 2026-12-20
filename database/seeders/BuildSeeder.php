<?php

namespace Database\Seeders;

use App\Models\Build;
use App\Models\BuildItem;
use App\Models\Component;
use App\Models\User;
use Illuminate\Database\Seeder;

// 2 testovaci sestavy pro Jana
class BuildSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'jan.novak@gapps.zcu.cz')->first();

        $builds = [
            [
                'name' => 'Herní PC do 25 000 Kč',
                'date' => '2026-10-05',
                'parts' => ['Ryzen 5 7600', 'B650M Pro RS', 'Fury 32 GB DDR5', 'Radeon RX 9060 XT 16 GB', '990 EVO 1 TB', 'G12 GC 650 W'],
            ],
            [
                'name' => 'Počítač do školy',
                'date' => '2026-09-28',
                'parts' => ['Core i5-14400', 'B760M DS3H DDR4', 'Vengeance 16 GB DDR4', 'NV3 500 GB', 'System Power 10 450 W'],
            ],
        ];

        foreach ($builds as $data) {
            $build = new Build();
            $build->user_id = $user->id;
            $build->name = $data['name'];
            $build->created_at = $data['date'];
            $build->save();

            // dily sestavy
            foreach ($data['parts'] as $partName) {
                $component = Component::where('name', $partName)->first();

                BuildItem::create([
                    'build_id' => $build->id,
                    'component_id' => $component->id,
                ]);
            }
        }
    }
}
