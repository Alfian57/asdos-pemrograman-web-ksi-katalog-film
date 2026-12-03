<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Gading',
            'email' => 'gading@gmail.com',
            'password' => 'password',
        ]);

        $user->userProfile()->create([
            'bio' => 'Ini adalah bio',
            'country' => 'Indonesia',
            'birth_date' => '2004-09-10',
        ]);
    }
}
