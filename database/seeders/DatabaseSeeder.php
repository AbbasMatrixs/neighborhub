<?php

namespace Database\Seeders;

use App\Models\Alert;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Item;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Fills the database with demo data. Run: php artisan migrate:fresh --seed */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // forceCreate because 'role' is intentionally not mass-assignable.
        User::forceCreate([
            'name' => 'Admin', 'email' => 'admin@neighborhub.test', 'password' => 'password',
            'role' => 'admin', 'area' => 'Gulshan-e-Iqbal', 'phone' => '03001234567',
        ]);
        User::forceCreate([
            'name' => 'Hassan Abbas', 'email' => 'user@neighborhub.test', 'password' => 'password',
            'role' => 'user', 'area' => 'Gulistan-e-Johar', 'phone' => '03111234567',
        ]);
        User::forceCreate([
            'name' => 'Ayesha Khan', 'email' => 'ayesha@neighborhub.test', 'password' => 'password',
            'role' => 'user', 'area' => 'DHA', 'phone' => '03211234567',
        ]);

        foreach (['Tools', 'Books', 'Camping', 'Sports', 'Kitchen', 'Electronics'] as $name) {
            Category::create(['name' => $name]);
        }

        Item::factory(20)->create();
        Alert::factory(15)->create();
        Post::factory(15)->create();

        // A few comments and "Same here" votes so the pages look alive.
        $users = User::pluck('id');
        Post::all()->each(function (Post $post) use ($users) {
            for ($i = 0, $n = rand(0, 3); $i < $n; $i++) {
                Comment::forceCreate([
                    'post_id' => $post->id,
                    'user_id' => $users->random(),
                    'body'    => fake()->sentence(8),
                ]);
            }
        });
        Alert::all()->each(fn (Alert $a) => $a->confirmations()->sync($users->random(rand(0, $users->count()))->all()));
    }
}
