<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(['user_name' => 'admin'], [
            'nama_depan' => 'Admin',
            'nama_belakang' => 'Blog',
            'password' => Hash::make('admin12345'),
            'foto' => 'default.svg',
        ]);
    }
}
