<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>env('CLIENT_NAME',"Admin"),
            'email'=>env('CLIENT_ACCOUNT'),
            'password'=>bcrypt(env('CLIENT_PASSWRD','password')),
        ]);
    }
}
