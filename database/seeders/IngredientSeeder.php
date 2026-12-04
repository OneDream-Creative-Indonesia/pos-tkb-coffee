<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'sku' => 'BHN-AREN-01',
                'name' => 'Gula Aren Cair (Mahorahora)',
                'category' => 'Bahan Baku',
                'unit' => 'ml',
                'stock' => 3000,
                'min_stock' => 500,
                'cost_per_unit' => round(180000 / 3000, 2), // Rp 60 / ml
                'supplier' => 'Kemasan Beli: 3 Liter',
            ],
            [
                'sku' => 'BHN-CRM-01',
                'name' => 'Creamer (Maxcream)',
                'category' => 'Bahan Baku',
                'unit' => 'gram',
                'stock' => 1000,
                'min_stock' => 200,
                'cost_per_unit' => round(100000 / 1000, 2), // Rp 100 / gram
                'supplier' => 'Kemasan Beli: 2 pcs (1 kg)',
            ],
            [
                'sku' => 'BHN-BTS-01',
                'name' => 'Trieste Butterscotch Syrup',
                'category' => 'Bahan Baku',
                'unit' => 'ml',
                'stock' => 1000,
                'min_stock' => 200,
                'cost_per_unit' => round(150000 / 1000, 2), // Rp 150 / ml
                'supplier' => 'Kemasan Beli: 1 Liter',
            ],
            [
                'sku' => 'BHN-MTC-01',
                'name' => 'Bubuk Matcha (Verlin Matcha)',
                'category' => 'Bahan Baku',
                'unit' => 'gram',
                'stock' => 3000,
                'min_stock' => 500,
                'cost_per_unit' => round(250000 / 3000, 2), // Rp 83.33 / gram
                'supplier' => 'Kemasan Beli: 3 kg',
            ],
            [
                'sku' => 'BHN-TEH-01',
                'name' => 'Teh Tong Tji (Black Tea Bubuk)',
                'category' => 'Bahan Baku',
                'unit' => 'gram',
                'stock' => 3200,
                'min_stock' => 500,
                'cost_per_unit' => round(181000 / 3200, 2), // Rp 56.56 / gram
                'supplier' => 'Kemasan Beli: 3,2 kg',
            ],
            [
                'sku' => 'BHN-CKL-01',
                'name' => 'Bubuk Coklat (Javaland)',
                'category' => 'Bahan Baku',
                'unit' => 'gram',
                'stock' => 2000,
                'min_stock' => 400,
                'cost_per_unit' => round(160000 / 2000, 2), // Rp 80 / gram
                'supplier' => 'Kemasan Beli: 2 kg',
            ],
            [
                'sku' => 'KMS-CUP-16',
                'name' => 'Cup 16 oz',
                'category' => 'Kemasan & Cup',
                'unit' => 'pcs',
                'stock' => 1000,
                'min_stock' => 150,
                'cost_per_unit' => round(1000000 / 1000, 2), // Rp 1.000 / pcs
                'supplier' => 'Kemasan Beli: 1000 pcs',
            ],
            [
                'sku' => 'KMS-CUP-22',
                'name' => 'Cup 22 oz',
                'category' => 'Kemasan & Cup',
                'unit' => 'pcs',
                'stock' => 500,
                'min_stock' => 100,
                'cost_per_unit' => round(358000 / 500, 2), // Rp 716 / pcs
                'supplier' => 'Kemasan Beli: 500 pcs',
            ],
        ];

        foreach ($items as $item) {
            Ingredient::updateOrCreate(
                ['sku' => $item['sku']],
                $item
            );
        }
    }
}
