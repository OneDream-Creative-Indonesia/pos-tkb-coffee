<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tokokopibarokah.id'],
            [
                'name' => 'Admin Toko Kopi Barokah',
                'password' => Hash::make('Tokokopibarokah12'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@tokokopibarokah.id'],
            [
                'name' => 'Kasir Toko Kopi Barokah',
                'password' => Hash::make('Tokokopibarokah12'),
                'role' => 'cashier',
            ]
        );

        // 1. Buat Kategori Menu
        $catKopi = Category::create(['name' => 'Kopi & Espresso', 'slug' => 'kopi-espresso', 'color' => 'amber']);
        $catNonKopi = Category::create(['name' => 'Minuman Non-Kopi', 'slug' => 'minuman-non-kopi', 'color' => 'sky']);
        $catMakanan = Category::create(['name' => 'Makanan Berat', 'slug' => 'makanan-berat', 'color' => 'emerald']);
        $catSnack = Category::create(['name' => 'Camilan & Gorengan', 'slug' => 'camilan-gorengan', 'color' => 'orange']);

        // 2. Buat Stok Bahan Baku & Barang Kemasan
        $bijiKopi = Ingredient::create([
            'sku' => 'BHN-KOPI01',
            'name' => 'Biji Kopi House Blend Arabika-Robusta',
            'category' => 'Bahan Baku',
            'unit' => 'gram',
            'stock' => 4500,
            'min_stock' => 1000,
            'cost_per_unit' => 180, // Rp 180 / gram (Rp 180.000/kg)
            'supplier' => 'Roastery Nusantara',
        ]);

        $susuUht = Ingredient::create([
            'sku' => 'BHN-SUSU01',
            'name' => 'Susu Fresh Milk Full Cream',
            'category' => 'Bahan Baku',
            'unit' => 'ml',
            'stock' => 12000,
            'min_stock' => 3000,
            'cost_per_unit' => 22, // Rp 22 / ml (Rp 22.000/liter)
            'supplier' => 'Distributor Dairy Jaya',
        ]);

        $gulaAren = Ingredient::create([
            'sku' => 'BHN-AREN01',
            'name' => 'Sirup Gula Aren Organik',
            'category' => 'Bahan Baku',
            'unit' => 'ml',
            'stock' => 3200,
            'min_stock' => 800,
            'cost_per_unit' => 35, // Rp 35 / ml
            'supplier' => 'Petani Aren Lebak',
        ]);

        $matchaPowder = Ingredient::create([
            'sku' => 'BHN-MTCH01',
            'name' => 'Bubuk Pure Matcha Uji',
            'category' => 'Bahan Baku',
            'unit' => 'gram',
            'stock' => 650, // Di bawah/dekat min_stock untuk demo alert
            'min_stock' => 500,
            'cost_per_unit' => 320, // Rp 320 / gram
            'supplier' => 'Importir Teh Jepang',
        ]);

        $mieMentah = Ingredient::create([
            'sku' => 'BHN-MIE01',
            'name' => 'Mie Telur Segar',
            'category' => 'Bahan Baku',
            'unit' => 'porsi',
            'stock' => 45,
            'min_stock' => 15,
            'cost_per_unit' => 3500,
            'supplier' => 'Pabrik Mie Sari',
        ]);

        $ayamFillet = Ingredient::create([
            'sku' => 'BHN-AYM01',
            'name' => 'Daging Ayam Fillet Marinasi',
            'category' => 'Bahan Baku',
            'unit' => 'gram',
            'stock' => 5500,
            'min_stock' => 1500,
            'cost_per_unit' => 55, // Rp 55 / gram
            'supplier' => 'RPA Segar Mandiri',
        ]);

        $telurAyam = Ingredient::create([
            'sku' => 'BHN-TLR01',
            'name' => 'Telur Ayam Negeri',
            'category' => 'Bahan Baku',
            'unit' => 'pcs',
            'stock' => 14, // Low stock demo!
            'min_stock' => 20,
            'cost_per_unit' => 1900,
            'supplier' => 'Agen Telur Makmur',
        ]);

        $kentangBeku = Ingredient::create([
            'sku' => 'BHN-KTG01',
            'name' => 'Kentang Shoestring Frozen',
            'category' => 'Bahan Baku',
            'unit' => 'gram',
            'stock' => 6000,
            'min_stock' => 1500,
            'cost_per_unit' => 38,
            'supplier' => 'Frozen Food Mart',
        ]);

        $cupPlastik = Ingredient::create([
            'sku' => 'KMS-CUP16',
            'name' => 'Cup Plastik 16oz + Lid + Sedotan',
            'category' => 'Kemasan & Cup',
            'unit' => 'pcs',
            'stock' => 240,
            'min_stock' => 50,
            'cost_per_unit' => 850,
            'supplier' => 'Toko Kemasan Jaya',
        ]);

        $paperBowl = Ingredient::create([
            'sku' => 'KMS-BOWL01',
            'name' => 'Paper Bowl Food Grade + Tutup',
            'category' => 'Kemasan & Cup',
            'unit' => 'pcs',
            'stock' => 120,
            'min_stock' => 30,
            'cost_per_unit' => 1200,
            'supplier' => 'Toko Kemasan Jaya',
        ]);

        // 3. Buat Menu Kedai beserta Resep & HPP Otomatis
        $esKopiSusu = Menu::create([
            'category_id' => $catKopi->id,
            'sku' => 'KOPI-001',
            'name' => 'Es Kopi Susu Gula Aren',
            'description' => 'Signature espresso double shot dengan susu segar & gula aren asli',
            'price' => 18000,
            'cost_price' => 7680,
            'auto_calc_cost' => true,
            'stock' => 45,
            'min_stock' => 10,
            'track_stock' => true,
            'auto_deduct_ingredients' => true,
            'is_active' => true,
        ]);
        $esKopiSusu->ingredients()->sync([
            $bijiKopi->id => ['quantity_used' => 18],   // 18g x 180 = 3240
            $susuUht->id => ['quantity_used' => 120],   // 120ml x 22 = 2640
            $gulaAren->id => ['quantity_used' => 25],   // 25ml x 35 = 875
            $cupPlastik->id => ['quantity_used' => 1],  // 1 pcs x 850 = 850 -> Total HPP = 7605
        ]);
        $esKopiSusu->recalculateCostIfAuto();

        $americano = Menu::create([
            'category_id' => $catKopi->id,
            'sku' => 'KOPI-002',
            'name' => 'Iced Americano Nusantara',
            'description' => 'Double shot house blend arabika segar',
            'price' => 15000,
            'cost_price' => 4090,
            'auto_calc_cost' => true,
            'stock' => 50,
            'min_stock' => 10,
            'track_stock' => true,
            'auto_deduct_ingredients' => true,
            'is_active' => true,
        ]);
        $americano->ingredients()->sync([
            $bijiKopi->id => ['quantity_used' => 18],
            $cupPlastik->id => ['quantity_used' => 1],
        ]);
        $americano->recalculateCostIfAuto();

        $matchaLatte = Menu::create([
            'category_id' => $catNonKopi->id,
            'sku' => 'NON-001',
            'name' => 'Uji Matcha Creamy Latte',
            'description' => 'Matcha Jepang autentik dengan fresh milk',
            'price' => 22000,
            'cost_price' => 9110,
            'auto_calc_cost' => true,
            'stock' => 28,
            'min_stock' => 8,
            'track_stock' => true,
            'auto_deduct_ingredients' => true,
            'is_active' => true,
        ]);
        $matchaLatte->ingredients()->sync([
            $matchaPowder->id => ['quantity_used' => 15],
            $susuUht->id => ['quantity_used' => 140],
            $cupPlastik->id => ['quantity_used' => 1],
        ]);
        $matchaLatte->recalculateCostIfAuto();

        $coklatAren = Menu::create([
            'category_id' => $catNonKopi->id,
            'sku' => 'NON-002',
            'name' => 'Es Susu Aren Creamy',
            'description' => 'Susu segar dipadukan gula aren organik',
            'price' => 16000,
            'cost_price' => 5400,
            'auto_calc_cost' => true,
            'stock' => 35,
            'min_stock' => 8,
            'track_stock' => true,
            'auto_deduct_ingredients' => true,
            'is_active' => true,
        ]);
        $coklatAren->ingredients()->sync([
            $susuUht->id => ['quantity_used' => 150],
            $gulaAren->id => ['quantity_used' => 30],
            $cupPlastik->id => ['quantity_used' => 1],
        ]);
        $coklatAren->recalculateCostIfAuto();

        $mieTekTek = Menu::create([
            'category_id' => $catMakanan->id,
            'sku' => 'MKN-001',
            'name' => 'Mie Goreng Spesial Kedai',
            'description' => 'Mie goreng bumbu rempah dengan topping ayam & telur mata sapi',
            'price' => 25000,
            'cost_price' => 10900,
            'auto_calc_cost' => true,
            'stock' => 30,
            'min_stock' => 6,
            'track_stock' => true,
            'auto_deduct_ingredients' => true,
            'is_active' => true,
        ]);
        $mieTekTek->ingredients()->sync([
            $mieMentah->id => ['quantity_used' => 1],
            $ayamFillet->id => ['quantity_used' => 80],
            $telurAyam->id => ['quantity_used' => 1],
            $paperBowl->id => ['quantity_used' => 1],
        ]);
        $mieTekTek->recalculateCostIfAuto();

        $riceBowlAyam = Menu::create([
            'category_id' => $catMakanan->id,
            'sku' => 'MKN-002',
            'name' => 'Rice Bowl Ayam Sambal Matah',
            'description' => 'Nasi hangat dengan ayam crispy sambal matah Bali & telur',
            'price' => 26000,
            'cost_price' => 10850,
            'auto_calc_cost' => true,
            'stock' => 22,
            'min_stock' => 6,
            'track_stock' => true,
            'auto_deduct_ingredients' => true,
            'is_active' => true,
        ]);
        $riceBowlAyam->ingredients()->sync([
            $ayamFillet->id => ['quantity_used' => 140],
            $telurAyam->id => ['quantity_used' => 1],
            $paperBowl->id => ['quantity_used' => 1],
        ]);
        $riceBowlAyam->recalculateCostIfAuto();

        $frenchFries = Menu::create([
            'category_id' => $catSnack->id,
            'sku' => 'SNK-001',
            'name' => 'French Fries Crispy Cajun',
            'description' => 'Kentang goreng renyah tabur bumbu cajun & saus keju',
            'price' => 16000,
            'cost_price' => 6900,
            'auto_calc_cost' => true,
            'stock' => 4, // Low stock demo!
            'min_stock' => 5,
            'track_stock' => true,
            'auto_deduct_ingredients' => true,
            'is_active' => true,
        ]);
        $frenchFries->ingredients()->sync([
            $kentangBeku->id => ['quantity_used' => 150],
            $paperBowl->id => ['quantity_used' => 1],
        ]);
        $frenchFries->recalculateCostIfAuto();

        $pisangBakar = Menu::create([
            'category_id' => $catSnack->id,
            'sku' => 'SNK-002',
            'name' => 'Roti & Pisang Bakar Coklat Keju',
            'description' => 'Camilan manis hangat teman ngopi',
            'price' => 15000,
            'cost_price' => 6500,
            'auto_calc_cost' => false,
            'stock' => 20,
            'min_stock' => 5,
            'track_stock' => true,
            'auto_deduct_ingredients' => false,
            'is_active' => true,
        ]);

        // 4. Buat Contoh Transaksi Hari Ini & Kemarin untuk Rekapitulasi Harian
        $sampleOrders = [
            [
                'invoice_number' => 'INV-' . now()->subDay()->format('Ymd') . '-0001',
                'customer_name' => 'Take Away',
                'order_type' => 'Take Away',
                'table_number' => null,
                'payment_method' => 'QRIS',
                'discount_amount' => 0,
                'created_at' => now()->subDay()->setTime(14, 20),
                'items' => [
                    ['menu' => $esKopiSusu, 'qty' => 3],
                    ['menu' => $mieTekTek, 'qty' => 2],
                ],
            ],
            [
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-0001',
                'customer_name' => 'Take Away',
                'order_type' => 'Take Away',
                'table_number' => null,
                'payment_method' => 'Tunai',
                'discount_amount' => 0,
                'created_at' => now()->setTime(9, 30),
                'items' => [
                    ['menu' => $esKopiSusu, 'qty' => 2],
                    ['menu' => $frenchFries, 'qty' => 1],
                ],
            ],
            [
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-0002',
                'customer_name' => 'Take Away',
                'order_type' => 'Take Away',
                'table_number' => null,
                'payment_method' => 'QRIS',
                'discount_amount' => 2000,
                'created_at' => now()->setTime(12, 15),
                'items' => [
                    ['menu' => $riceBowlAyam, 'qty' => 2],
                    ['menu' => $matchaLatte, 'qty' => 2],
                ],
            ],
            [
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-0003',
                'customer_name' => 'Take Away',
                'order_type' => 'Take Away',
                'table_number' => null,
                'payment_method' => 'Tunai',
                'discount_amount' => 0,
                'created_at' => now()->setTime(15, 45),
                'items' => [
                    ['menu' => $esKopiSusu, 'qty' => 4],
                    ['menu' => $americano, 'qty' => 2],
                    ['menu' => $mieTekTek, 'qty' => 2],
                    ['menu' => $pisangBakar, 'qty' => 2],
                ],
            ],
        ];

        foreach ($sampleOrders as $sOrder) {
            $subtotal = 0;
            $totalCost = 0;
            foreach ($sOrder['items'] as $row) {
                $m = $row['menu'];
                $q = $row['qty'];
                $subtotal += $m->price * $q;
                $totalCost += $m->cost_price * $q;
            }
            $disc = $sOrder['discount_amount'];
            $totalAmt = $subtotal - $disc;
            $grossProf = $totalAmt - $totalCost;

            $ord = Order::create([
                'invoice_number' => $sOrder['invoice_number'],
                'customer_name' => $sOrder['customer_name'],
                'order_type' => $sOrder['order_type'],
                'table_number' => $sOrder['table_number'],
                'payment_method' => $sOrder['payment_method'],
                'subtotal' => $subtotal,
                'discount_amount' => $disc,
                'tax_amount' => 0,
                'total_amount' => $totalAmt,
                'total_cost' => $totalCost,
                'gross_profit' => $grossProf,
                'paid_amount' => $totalAmt,
                'change_amount' => 0,
                'status' => 'completed',
                'cashier_name' => 'Kasir Utama',
                'created_at' => $sOrder['created_at'],
                'updated_at' => $sOrder['created_at'],
            ]);

            foreach ($sOrder['items'] as $row) {
                $m = $row['menu'];
                $q = $row['qty'];
                OrderItem::create([
                    'order_id' => $ord->id,
                    'menu_id' => $m->id,
                    'menu_name' => $m->name,
                    'menu_sku' => $m->sku,
                    'quantity' => $q,
                    'unit_price' => $m->price,
                    'unit_cost' => $m->cost_price,
                    'subtotal' => $m->price * $q,
                    'total_cost' => $m->cost_price * $q,
                    'profit' => ($m->price - $m->cost_price) * $q,
                    'created_at' => $sOrder['created_at'],
                    'updated_at' => $sOrder['created_at'],
                ]);
            }
        }

        // 5. Buat Contoh Pengeluaran Operasional Harian & Mutasi Stok
        Expense::create([
            'expense_date' => today(),
            'title' => 'Pembelian Es Batu Kristal 3 Karung & Air Galon',
            'category' => 'Operasional',
            'amount' => 45000,
            'notes' => 'Suplai harian pagi',
        ]);

        Expense::create([
            'expense_date' => today(),
            'title' => 'Isi Ulang Gas LPG 12kg Dapur',
            'category' => 'Operasional',
            'amount' => 35000,
            'notes' => 'Alokasi biaya gas harian',
        ]);

        StockMovement::create([
            'reference_type' => 'ingredient',
            'reference_id' => $bijiKopi->id,
            'item_name' => "{$bijiKopi->name} ({$bijiKopi->unit})",
            'type' => 'in',
            'quantity' => 5000,
            'before_stock' => 0,
            'after_stock' => 4500,
            'unit_cost' => $bijiKopi->cost_per_unit,
            'notes' => 'Stok awal gudang kedai',
        ]);
    }
}
