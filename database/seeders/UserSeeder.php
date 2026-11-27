<?php

namespace Database\Seeders;

use Crypto\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash as FacadeHash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'fatahiilah',
            'email' => 'admin@fatahiilah.com',
            'password' => FacadeHash::make('passwordadmin123'),
        ]);
    }
}
