<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Ramsey\Uuid\Uuid;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(15)->create();

        $users = User::all();

        foreach ($users as $user) {
            Task::create([
                'id' => Uuid::uuid4()->toString(),
                'title' => fake()->title(),
                'content' => fake()->text(500),
                'user_id' => $user->id,
            ]);
        }
    }
}
