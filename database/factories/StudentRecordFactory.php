<?php

namespace Database\Factories;

use App\Models\StudentRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentRecordFactory extends Factory
{
    protected $model = StudentRecord::class;

    public function definition()
    {
        return [
            'session'       => '2025',
            'user_id'       => null,   // Filled later in seeder
            'my_class_id'   => 1,
            'section_id'    => 1,
            'my_parent_id'  => null,
            'dorm_id'       => null,
            'dorm_room_no'  => null,
            'adm_no'        => $this->faker->unique()->randomNumber(5, true),
            'year_admitted' => '2025',
            'house'         => null,
            'age'           => rand(10, 20),
            'grad'          => 0,
            'grad_date'     => null,
        ];
    }
}
