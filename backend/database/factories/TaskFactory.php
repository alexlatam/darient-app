<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Ramsey\Uuid\Uuid;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id' => Uuid::uuid4()->toString(),
            'title' => fake()->title(),
            'content' => fake()->text(500),
        ];
    }
}
