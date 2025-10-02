<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tasks')->insert([
            'id' => Uuid::uuid4()->toString(),
            'title' => fake()->title(),
            'content' => fake()->text(500),
            'user_id' => rand(1, 10)
        ]);
    }
}
