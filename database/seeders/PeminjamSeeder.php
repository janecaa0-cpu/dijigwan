<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PeminjamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'peminjam',
            'email' => 'peminjam@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam'
        ]);

        User::create([
            'nama' => 'anam',
            'email' => 'anam@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam'
        ]);

        User::create([
            'nama' => 'ziah',
            'email' => 'ziah@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam'
        ]);

        User::create([
            'nama' => 'siti',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam'
        ]);

        User::create([
            'nama' => 'dadang',
            'email' => 'dadang@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam'
        ]);

        User::create([
            'nama' => 'ucup',
            'email' => 'ucup@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam'
        ]);

        User::create([
            'nama' => 'lala',
            'email' => 'lala@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam'
        ]);

        User::create([
            'nama' => 'bokuto',
            'email' => 'bokuto@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam'
        ]);

        User::create([
            'nama' => 'lili',
            'email' => 'lili@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam'
        ]);

        User::create([
            'nama' => 'jamal',
            'email' => 'jamal@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam'
        ]);
    }
}