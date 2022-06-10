<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use Faker\Factory as Faker;

class FakeCategories extends Seeder
{

    public function run(){
        $faker = Faker::create();

        foreach (range(1,10) as $index) {
            DB::table('categories')->insert([
                'title' => $faker->word(),
                'description' => $faker->text()
            ]);
        }

    }
}
