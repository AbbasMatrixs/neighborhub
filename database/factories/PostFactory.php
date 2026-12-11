<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Post> */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => fn () => User::inRandomOrder()->value('id'),
            'title'   => fake()->sentence(5),
            'body'    => fake()->paragraphs(2, true),
            'type'    => fake()->randomElement(array_keys(Post::TYPES)),
        ];
    }
}
