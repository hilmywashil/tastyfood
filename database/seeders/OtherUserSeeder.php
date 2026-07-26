<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OtherUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Test',
            'email' => 'test@tastyfood.com',
            'password' => bcrypt('w3erty99a')
        ]);

        User::create([
            'name' => 'Test 2',
            'email' => 'test-2@tastyfood.com',
            'password' => bcrypt('w3erty99a')
        ]);
    }
}
