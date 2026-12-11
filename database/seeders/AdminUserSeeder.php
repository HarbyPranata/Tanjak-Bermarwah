<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'username' => 'harby',
            ],
            [
                'name' => 'Administrator Tanjak Bermarwah',
                'email' => 'admin@tanjakbermarwah.local',
                'password' => Hash::make('kelompok5'),
                'is_admin' => true,
            ]
        );
    }
}
