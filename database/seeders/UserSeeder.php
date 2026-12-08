<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Aman dijalankan berulang berdasarkan primary key 'id'
        DB::table('roles')->upsert(
            [
                [
                    'id' => 1,
                    'name' => 'admin',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'id' => 2,
                    'name' => 'petugas',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'id' => 3,
                    'name' => 'member',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ],
            ['id'],
            ['name', 'updated_at']
        );

        // Aman dijalankan berulang berdasarkan kolom unik 'email'
        DB::table('users')->upsert(
            [
                [
                    'role_id' => 1,
                    'name' => 'Administrator',
                    'email' => 'admin@example.com',
                    'password' => Hash::make('12345678'),
                    'status' => 'aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'role_id' => 1,
                    'name' => 'Galang si Admin',
                    'email' => 'admin@com',
                    'password' => Hash::make('12345678'),
                    'status' => 'aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'role_id' => 2,
                    'name' => 'Galang si petugas',
                    'email' => 'petugas@com',
                    'password' => Hash::make('12345678'),
                    'status' => 'aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'role_id' => 2,
                    'name' => 'Petugas Perpustakaan',
                    'email' => 'petugas@example.com',
                    'password' => Hash::make('password123'),
                    'status' => 'aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'role_id' => 3,
                    'name' => 'Anggota Perpustakaan',
                    'email' => 'member@example.com',
                    'password' => Hash::make('password123'),
                    'status' => 'aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ],
            ['email'],
            ['role_id', 'name', 'password', 'status', 'updated_at']
        );
    }
}