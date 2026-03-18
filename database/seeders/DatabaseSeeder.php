<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use App\Models\Author;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Database\Seeder;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 10 authors
        User::factory()->create([
            'name' => 'Hồ Thành Danh',
            'email' => 'hothanhdanh@example.com',
            'password' => bcrypt('password'),
        ]);
    Book::factory(20)
    ->has(Author::factory()->count(3))
    ->has(Category::factory()->count(2))
    ->create();
    }
}
