<?php

namespace App\Modules\Cms\Factories;

use App\Modules\Auth\Models\User;
use App\Modules\Cms\Enums\PostStatus;
use App\Modules\Cms\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\Cms\Models\Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $title = fake()->sentence();
        $creator = User::query()->inRandomOrder()->value('id');
        $created_at = now();

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->paragraph(1),
            'content' => fake()->paragraph(),
            'image' => asset('assets/img/placeholder.png'),
            'post_status' => PostStatus::Publish,
            'published_at' => $created_at,
            'created_by' => $creator,
            'created_at' => $created_at,
            'updated_by' => $creator,
            'updated_at' => $created_at,
        ];
    }
}
