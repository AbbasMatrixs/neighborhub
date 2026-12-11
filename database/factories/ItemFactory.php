<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Item> */
class ItemFactory extends Factory
{
    public function definition(): array
    {
        $things = ['Power drill', 'Aluminium ladder', 'Camping tent', 'Cricket kit', 'Pressure cooker',
                   'Hedge trimmer', 'Novel collection', 'Badminton set', 'Projector', 'Toolbox',
                   'Sleeping bag', 'Air fryer', 'Football', 'Extension board', 'Hand mixer'];

        return [
            'user_id'      => fn () => User::inRandomOrder()->value('id'),
            'category_id'  => fn () => Category::inRandomOrder()->value('id'),
            'title'        => fake()->randomElement($things),
            'description'  => fake()->sentence(14) . ' Available for a few days at a time. Please return it clean.',
            'condition'    => fake()->randomElement(['new', 'good', 'fair']),
            'area'         => fake()->randomElement(config('neighborhub.areas')),
            'is_available' => true,
        ];
    }
}
