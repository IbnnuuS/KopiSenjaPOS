<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Addon;

class AddonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Addon::create(['name' => 'Extra Shot', 'price' => 5000]);
        Addon::create(['name' => 'Caramel Syrup', 'price' => 4000]);
        Addon::create(['name' => 'Hazelnut Syrup', 'price' => 4000]);
    }
}
