<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// testovaci ucet: jan.novak@gapps.zcu.cz / heslo123
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $newRecord = new User();
        $newRecord->name = 'Jan Novák';
        $newRecord->email = 'jan.novak@gapps.zcu.cz';
        $newRecord->password = 'heslo123'; // zahashuje se v modelu (cast)
        $newRecord->save();
    }
}
