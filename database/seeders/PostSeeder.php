<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $category = Category::first();

        Post::create([
            'title' => 'Welcome to the Blog',
            'slug' => Str::slug('Welcome to the Blog'),
            'content' => 'This is your first blog post, seeded automatically!',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
    }
}