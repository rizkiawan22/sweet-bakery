<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'nama_admin' => 'Admin Ovy',
                'email'      => 'ovy@sweetbakery.com',
                'password'   => Hash::make('ovy12345'),
                'no_hp'      => '081234567890',
            ],
            [
                'nama_admin' => 'Admin Claritsa',
                'email'      => 'claritsa@sweetbakery.com',
                'password'   => Hash::make('claritsa12345'),
                'no_hp'      => '081234567891',
            ],
            [
                'nama_admin' => 'Admin Faiz',
                'email'      => 'faiz@sweetbakery.com',
                'password'   => Hash::make('faiz12345'),
                'no_hp'      => '081234567892',
            ],
        ];

        foreach ($admins as $admin) {
            DB::table('admin')->updateOrInsert(
                ['email' => $admin['email']],
                $admin
            );
        }
    }
}