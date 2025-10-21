<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\str;

class SeoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'meta_title' => 'regi ecommerce',
            'meta_author' => 'Regi Official',
            'meta_keyword' => 'ecommerce, regi, regi official store',
            'meta_description' => 'jusl beli secara online',
            'google_analytics' => 'window.dataLayer = window.dataLayer || [];
                                    function gtag(){dataLayer.push(arguments);}',
        ];
    }
}
