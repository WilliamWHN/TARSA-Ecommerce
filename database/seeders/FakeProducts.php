<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use Faker\Factory as Faker;

class FakeProducts extends Seeder
{

    public function run(){
        $faker = Faker::create();

        foreach (range(1,100) as $index) {
            DB::table('products')->insert([
                'category_id' => rand(1,10),
                'name' => $faker->word(),
                'description' => $faker->text(),
                'stock' => rand(1,100),
                'price' => rand(1000, 10000)
            ]);
        }

    }
}
