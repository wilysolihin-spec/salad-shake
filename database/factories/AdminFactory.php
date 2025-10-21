<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\str;

class AdminFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nama' => 'Admin',
            'email' => 'admin@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('admin12345'),
            'remember_token' => Str::random(10),
            'brand' => 1,
            'category' => 1,
            'product' => 1,
            'slider' => 1,
            'coupon' => 1,
            'shipping' => 1,
            'orders' => 1,
            'cancel' => 1,
            'return' => 1,
            'review' => 1,
            'stock' => 1,
            'alluser' => 1,
            'adminrole' => 1,
            'reports' => 1,
            'setting' => 1,
            'phone' => 1,
            'type' => 1,
        ];
    }
}
