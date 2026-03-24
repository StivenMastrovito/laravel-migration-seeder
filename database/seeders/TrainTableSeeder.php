<?php

namespace Database\Seeders;

use Faker\Generator as faker;
use App\Models\Train;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TrainTableSeeder extends Seeder
{

    public function run(Faker $faker): void
    {
        for($i = 0; $i < 10; $i++){
            $newTrain = new Train();

            $newTrain->company = $faker->company();
            $newTrain->start_station = $faker->city();
            $newTrain->end_station = $faker->city();
            $newTrain->start_date = $faker->date() . " " .  $faker->time();
            $newTrain->end_date = $faker->date() . " " . $faker->time();
            $newTrain->train_code = $faker->numberBetween(1000, 9999);
            $newTrain->total_carriages = $faker->numberBetween(10, 80);
            $newTrain->on_time = $faker->boolean();
            $newTrain->deleted = $faker->boolean();

            $newTrain->save();
        }
    }
}
