<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\str;

class SiteSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'logo' => 'upload/logo/logo.png',
            'description' => ' Gicompany merupakan sebuah perusahaan yang bergerak dibidang jual beli baju secara online ',
            'phone_one' => '+6285721819759',
            'phone_two' => '+62895411260710',
            'email' => 'regiworkofficial@gmail.com',
            'company_name' => 'Gicompany',
            'company_address' => 'Jl. Babakantiga No. 82 Ciwidey',
        ];
    }
}
