<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\Category;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coffee = Category::where('name', 'Coffee')->first();
        $nonCoffee = Category::where('name', 'Non-Coffee')->first();

        // --- 1. Define Pricing Logic (R, M, L) ---

        // Pattern A: 9.1K -> 13.6K (+4500) -> 16.4K (+7300)
        $vars_9100_A = [
            ['name' => 'Regular', 'price_delta' => 0],
            ['name' => 'Medium', 'price_delta' => 4500],
            ['name' => 'Large', 'price_delta' => 7300],
        ];

        // Pattern B: 10.9K -> 15.0K (+4100) -> 18.6K (+7700)
        $vars_10900_B = [
            ['name' => 'Regular', 'price_delta' => 0],
            ['name' => 'Medium', 'price_delta' => 4100],
            ['name' => 'Large', 'price_delta' => 7700],
        ];

        // Pattern C: 10.0K -> 14.5K (+4500) -> 18.2K (+8200)
        $vars_10000_C = [
            ['name' => 'Regular', 'price_delta' => 0],
            ['name' => 'Medium', 'price_delta' => 4500],
            ['name' => 'Large', 'price_delta' => 8200],
        ];

        // Pattern D: 11.8K -> 16.4K (+4600) -> 20.0K (+8200)
        $vars_11800_D = [
            ['name' => 'Regular', 'price_delta' => 0],
            ['name' => 'Medium', 'price_delta' => 4600],
            ['name' => 'Large', 'price_delta' => 8200],
        ];

        // Pattern E: 8.2K -> 11.8K (+3600) -> 14.1K (+5900)
        $vars_8200_E = [
            ['name' => 'Regular', 'price_delta' => 0],
            ['name' => 'Medium', 'price_delta' => 3600],
            ['name' => 'Large', 'price_delta' => 5900],
        ];

        // Pattern F: 9.1K -> 13.2K (+4100) -> 15.9K (+6800)
        $vars_9100_F = [
            ['name' => 'Regular', 'price_delta' => 0],
            ['name' => 'Medium', 'price_delta' => 4100],
            ['name' => 'Large', 'price_delta' => 6800],
        ];

        // Pattern G: 10.0K -> 14.1K (+4100) -> 16.8K (+6800)
        $vars_10000_G = [
            ['name' => 'Regular', 'price_delta' => 0],
            ['name' => 'Medium', 'price_delta' => 4100],
            ['name' => 'Large', 'price_delta' => 6800],
        ];

        // Pattern H: 10.0K -> 15.0K (+5000) -> 18.6K (+8600) (Thai Tea Mixes)
        $vars_10000_H = [
            ['name' => 'Regular', 'price_delta' => 0],
            ['name' => 'Medium', 'price_delta' => 5000],
            ['name' => 'Large', 'price_delta' => 8600],
        ];

        // --- 2. Seed Items Grouped by Category & Pattern ---

        // GROUP 1: Heavy Bases (Avocado, Cokelat, Red Velvet, Taro, Cookies)
        // Base Variants: Jasmine/Black Tea (Pattern A - 9.1K), Others (Pattern B - 10.9K)
        $heavyBases = [
            'Es Avocado Choco',
            'Es Cokelat',
            'Es Red Velvet',
            'Es Taro',
            'Es Cookies \'n Cream'
        ];

        foreach ($heavyBases as $base) {
            // Suffix Group 1 (9.1K)
            $suffixesA = ['+ Es Jasmine Tea', '+ Es Black Tea'];
            foreach ($suffixesA as $suf) {
                Menu::create(['category_id' => $nonCoffee->id, 'name' => "$base $suf", 'base_price' => 9100])
                    ->variants()->createMany($vars_9100_A);
            }
            // Suffix Group 2 (10.9K)
            $suffixesB = ['+ Es Green Tea', '+ Es Thai Tea', '+ Es Cold Brew Coffee', '+ Es Lemon Tea'];
            foreach ($suffixesB as $suf) {
                Menu::create(['category_id' => $nonCoffee->id, 'name' => "$base $suf", 'base_price' => 10900])
                    ->variants()->createMany($vars_10900_B);
            }
        }

        // GROUP 2: Kopi Susu D'Cream
        // Suffix Group 1 (10.0K) - Jasmine/Black
        $kopiSusu = 'Es Kopi Susu D\'Cream';
        foreach (['+ Es Jasmine Tea', '+ Es Black Tea'] as $suf) {
            Menu::create(['category_id' => $coffee->id, 'name' => "$kopiSusu $suf", 'base_price' => 10000])
                ->variants()->createMany($vars_10000_C);
        }
        // Suffix Group 2 (11.8K) - Others
        foreach (['+ Es Green Tea', '+ Es Thai Tea', '+ Es Cold Brew Coffee', '+ Es Lemon Tea'] as $suf) {
            Menu::create(['category_id' => $coffee->id, 'name' => "$kopiSusu $suf", 'base_price' => 11800])
                ->variants()->createMany($vars_11800_D);
        }

        // GROUP 3: Light Bases (Cold Brew, Lemon Tea, Green Tea, Thai Tea)
        // Pricing is specific, need individual handling blocks or smart mapping

        $lightBases = [
            ['name' => 'Es Cold Brew Coffee', 'cat' => $coffee],
            ['name' => 'Es Lemon Tea', 'cat' => $nonCoffee],
            ['name' => 'Es Green Tea', 'cat' => $nonCoffee],
            ['name' => 'Es Thai Tea', 'cat' => $nonCoffee]
        ];

        foreach ($lightBases as $lb) {
            // 1. + Jasmine/Black (All 8.2K Pattern E)
            foreach (['+ Es Jasmine Tea', '+ Es Black Tea'] as $suf) {
                Menu::create(['category_id' => $lb['cat']->id, 'name' => "{$lb['name']} $suf", 'base_price' => 8200])
                    ->variants()->createMany($vars_8200_E);
            }

            // 2. + Green Tea / Thai / Cold Brew / Lemon (Complex Mix)
            // Simplified approximation based on image columns:

            // Cold Brew / Lemon / Green Tea mixing with Green Tea, etc usually 9.1K F
            // But Thai Tea mixing is higher.

            // Let's explicitly define important ones from the image to be accurate.
            $others = [];
            if ($lb['name'] == 'Es Thai Tea') {
                // Thai Tea mixes are expensive (10.0K)
                $others = [
                    ['suf' => '+ Es Green Tea', 'price' => 10000, 'vars' => $vars_10000_G], // 10.0, 14.1, 18.6
                    ['suf' => '+ Es Thai Tea', 'price' => 10500, 'vars' => [['name' => 'R', 'price_delta' => 0], ['name' => 'M', 'price_delta' => 4500], ['name' => 'L', 'price_delta' => 8100]]], // 10.5, 15.0, 18.6 - close enough to custom
                    ['suf' => '+ Es Cold Brew Coffee', 'price' => 10000, 'vars' => $vars_10000_G],
                    ['suf' => '+ Es Lemon Tea', 'price' => 10000, 'vars' => $vars_10000_G],
                ];
            } else {
                // Cold Brew, Lemon, Green Tea mixes (mostly 9.1K F or 10.0K G)
                // Scan: Cold Brew + Green = 9.1K (F). Cold Brew + Thai = 10.0K (G). Cold Brew + Cold Brew = 9.1K (F).

                // Common Logic:
                // + Green Tea: 9.1K F
                // + Thai Tea: 10.0K G
                // + Cold Brew: 9.1K F
                // + Lemon Tea: 9.1K F

                $others = [
                    ['suf' => '+ Es Green Tea', 'price' => 9100, 'vars' => $vars_9100_F],
                    ['suf' => '+ Es Thai Tea', 'price' => 10000, 'vars' => $vars_10000_G],
                    ['suf' => '+ Es Cold Brew Coffee', 'price' => 9100, 'vars' => $vars_9100_F],
                    ['suf' => '+ Es Lemon Tea', 'price' => 9100, 'vars' => $vars_9100_F],
                ];
            }

            foreach ($others as $ot) {
                // Avoid self-pairing with same name if redundant? Image lists "Es Green Tea + Es Green Tea". It exists.
                Menu::create(['category_id' => $lb['cat']->id, 'name' => "{$lb['name']} {$ot['suf']}", 'base_price' => $ot['price']])
                    ->variants()->createMany($ot['vars']);
            }
        }

        // --- FOOD Items (Geprek Series) ---
        $food = Category::where('name', 'Food')->first();
        if ($food) {
            // Define Sambal Variants (Same price for all sambals)
            $sambalVariants = [
                ['name' => 'Sambal Bawang', 'price_delta' => 0],
                ['name' => 'Sambal Konslet', 'price_delta' => 0],
                ['name' => 'Sambal Domba', 'price_delta' => 0],
                ['name' => 'Sambal Matah', 'price_delta' => 0],
            ];

            // 1. Ayam Geprek (Geprek Series) - 13.627
            $menu1 = Menu::create([
                'category_id' => $food->id,
                'name' => 'Ayam Geprek',
                'base_price' => 13627
            ]);
            $menu1->variants()->createMany($sambalVariants);

            // 2. Paket Geprek (Ayam + Nasi + Es Teh) - 18.173
            $menu2 = Menu::create([
                'category_id' => $food->id,
                'name' => 'Paket Geprek',
                'base_price' => 18173
            ]);
            $menu2->variants()->createMany($sambalVariants);

            // 3. Geprek Komplit (Ayam + Nasi + Tahu + Kol + Timun) - 14.536
            $menu3 = Menu::create([
                'category_id' => $food->id,
                'name' => 'Geprek Komplit',
                'base_price' => 14536
            ]);
            $menu3->variants()->createMany($sambalVariants);

            // 4. Paket Geprek Komplit (Ayam + Nasi + Es Teh + Tahu + Kol + Timun) - 19.082
            $menu4 = Menu::create([
                'category_id' => $food->id,
                'name' => 'Paket Geprek Komplit',
                'base_price' => 19082
            ]);
            $menu4->variants()->createMany($sambalVariants);
        }

        // --- SNACK Items ---
        $snack = Category::where('name', 'Snack')->first();
        if ($snack) {
            $pedasVariants = [
                ['name' => 'Pedas', 'price_delta' => 0],
                ['name' => 'Tidak Pedas', 'price_delta' => 0],
            ];

            // 1. Chicken Skin (8.6K)
            $skinItems = ['Chicken Skin Balado', 'Chicken Skin BBQ'];
            foreach ($skinItems as $name) {
                $m = Menu::create(['category_id' => $snack->id, 'name' => $name, 'base_price' => 8600]);
                $m->variants()->createMany($pedasVariants);
            }

            // 2. French Fries (10K)
            // Balado & BBQ have variants
            $friesVar = ['French Fries Balado', 'French Fries BBQ'];
            foreach ($friesVar as $name) {
                $m = Menu::create(['category_id' => $snack->id, 'name' => $name, 'base_price' => 10000]);
                $m->variants()->createMany($pedasVariants);
            }
            // Ori has no variants
            Menu::create(['category_id' => $snack->id, 'name' => 'French Fries Ori', 'base_price' => 10000]);

            // 3. Cireng (11.8K)
            $cirengVar = ['Cireng Balado', 'Cireng BBQ'];
            foreach ($cirengVar as $name) {
                $m = Menu::create(['category_id' => $snack->id, 'name' => $name, 'base_price' => 11800]);
                $m->variants()->createMany($pedasVariants);
            }
            // Cireng Bumbu Rujak 
            Menu::create(['category_id' => $snack->id, 'name' => 'Cireng Bumbu Rujak', 'base_price' => 11800]);
        }
    }
}
