<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(3)->create()->each(function ($user) {
            Project::factory(rand(2, 4))->create(['user_id' => $user->id]);
        });
    }
}
