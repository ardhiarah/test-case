<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Support\Facades\Hash;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $authors = User::factory()->count(5)->create([
            'role' => 'author',
        ]);

        $authors->each(function (User $author) {
            $posts = Post::factory()->count(8)->create([
                'user_id' => $author->id,
                'status' => 'published',
                'published_at' => now(),
            ]);
            $posts->each(function (Post $post) use ($author) {
                Comment::factory()->count(6)->create([
                    'post_id' => $post->id,
                    'user_id' => $author->id,
                ]);
            });
        });
    }
}
