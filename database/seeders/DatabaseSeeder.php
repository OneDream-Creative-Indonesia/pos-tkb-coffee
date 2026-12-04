<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tokokopibarokah.id'],
            [
                'name' => 'Admin Toko Kopi Barokah',
                'password' => Hash::make('Tokokopibarokah12'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@tokokopibarokah.id'],
            [
                'name' => 'Kasir Toko Kopi Barokah',
                'password' => Hash::make('Tokokopibarokah12'),
                'role' => 'cashier',
            ]
        );

        $this->call(IngredientSeeder::class);
    }
}
