<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        // Owner for demo posts
        $admin = User::where('email', 'admin@example.com')->first()
            ?? User::first();

        if (! $admin) {
            $this->command->warn('No users found. Run DatabaseSeeder first.');
            return;
        }

        // === Categories (NO slug column in your schema) ===
        $categories = collect([
            'Laravel', 'PHP', 'Databases', 'Frontend', 'DevOps',
        ])->map(function ($name) {
            return Category::firstOrCreate(['name' => $name]);
        });

        // === Tags (HAS slug column in your schema) ===
        $tags = collect([
            'tips', 'guide', 'how-to', 'release', 'best-practices', 'security',
        ])->map(function ($name) {
            return Tag::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name)]
            );
        });

        // Posts
        $titles = [
            'Getting started with Laravel Breeze',
            'Role-based dashboards in Laravel',
            'SQLite on Laragon: quick setup',
            'Eloquent tips for cleaner models',
            'Queue & Cache tables explained',
            'Blade components you will reuse',
            'Routing patterns for large apps',
            'Policies vs Gates: when to use what',
            'Seeding useful demo content',
            'Simple image uploads with storage:link',
            'Optimizing composer autoload',
            'Handling 403/404 gracefully',
            'Debug helpers for local dev',
            'Forms & validation best practices',
            'Auth flows you should know',
        ];

        foreach ($titles as $title) {
            $category = $categories->random();

            $post = Post::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title'       => $title,
                    'content'     => "Demo content for **{$title}**.\n\nLorem ipsum...",
                    'category_id' => $category->id,
                    'user_id'     => $admin->id,
                ]
            );

            // Attach 2–3 random tags
            $post->tags()->sync(
                $tags->random(rand(2, 3))->pluck('id')->all()
            );
        }
    }
}