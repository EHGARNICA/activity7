<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_key' => $this->faker->unique()->bothify('COURSE-###'),
            'title' => $this->faker->sentence(),
            'course_cover' => null,
            'content' => $this->faker->paragraph(),
            'didactic_material' => null,
            'robotics_kit_id' => 1
        ];
    }
}
