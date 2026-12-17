<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
          'name' => 'Admin',
          'email' => 'admin@example.com',
          'password' => bcrypt('password'),
]);

foreach (range(1, 5) as $i) {
    Post::create([
        'title' => "Parauga ieraksts $i",
        'description' => 'Šis ir parauga apraksts.',
        'image_path' => "https://picsum.photos/seed/$i/600/400",
    ]);
}
    }
}
