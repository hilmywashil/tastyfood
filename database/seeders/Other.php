<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Other extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Test 3',
            'email' => 'test-3@tastyfood.com',
            'password' => bcrypt('abdulhadii12')
        ]);
    }
}
