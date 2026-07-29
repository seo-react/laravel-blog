<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Usuário Demo',
                'password' => bcrypt('password'),
            ]
        );

        Post::factory()
            ->count(15)
            ->create(['user_id' => $user->id]);

        Post::factory()->count(10)->create();
    }
}
