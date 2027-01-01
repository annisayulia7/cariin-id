<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    use App\Models\User;
use Illuminate\Support\Facades\Hash;

public function run(): void
{
    User::create([
        'name'     => 'Petugas Pos Satpam',
        'email'    => 'satpam@udinus.ac.id',
        'password' => Hash::make('password123'),
        'role'     => 'admin',
        'nim'      => null,
    ]);
}
}
