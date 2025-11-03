<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WinesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wines = [
            [
                "name" => "",
                "description" => "",
                "country" => "",
                "producer" => "",
                "alcohol_volume" => "",
                "aging" => "",
                "viticulture" => "",
                "drinkable_until" => "",
                "grape_varieties" => "",
                "pairings" => "",
                "serving_temp" => "",
                "color" => "",
                "year" => "",
                "price" => "",
            ],
        ];
    }
}
