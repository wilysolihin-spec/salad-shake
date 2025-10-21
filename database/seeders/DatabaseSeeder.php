<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Admin::create([
            'nama' => 'Owner',
            'email' => 'owner@gmail.com',
            'password' => Hash::make('password123'),
            'product' => 1
        ]);

        \App\Models\Admin::factory()->create();
        \App\Models\SiteSetting::factory()->create();
        \App\Models\Seo::factory()->create();
    }
}
