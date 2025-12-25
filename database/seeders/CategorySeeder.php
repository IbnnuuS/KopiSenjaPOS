<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create(['name' => 'Coffee']);
        Category::create(['name' => 'Non-Coffee']);
        Category::create(['name' => 'Snack']);
        Category::create(['name' => 'Food']);
    }
}
