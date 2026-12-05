<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\MenuImageService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function __construct(
        private readonly MenuImageService $menuImageService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user && $user->role === 'admin';

        $dateInput = $isAdmin ? $request->query('date', today()->format('Y-m-d')) : today()->format('Y-m-d');
        try {
            $selectedDate = Carbon::parse($dateInput);
        } catch (\Throwable $e) {
            $selectedDate = today();
        }
        $dateString = $selectedDate->format('Y-m-d');

        // Data Master
        $categories = Category::withCount('menus')->orderBy('name')->get();
        $menus = Menu::with(['category', 'ingredients'])->orderBy('category_id')->orderBy('name')->get();
        $ingredients = $isAdmin ? Ingredient::with('menus')->orderBy('category')->orderBy('name')->get() : collect();
        $users = $isAdmin ? User::orderBy('role')->orderBy('name')->get() : collect();

        // Rekapitulasi Harian untuk $selectedDate
        $dailyOrders = Order::with('items')
            ->whereDate('created_at', $selectedDate)
            ->where('status', 'completed')
            ->latest()
            ->get();

        $dailyExpenses = $isAdmin
            ? Expense::whereDate('expense_date', $selectedDate)->latest()->get()
            : collect();

        $grossSales = (float) $dailyOrders->sum('subtotal');
        $totalDiscount = (float) $dailyOrders->sum('discount_amount');
        $netRevenue = (float) $dailyOrders->sum('total_amount');
        $totalCogs = (float) $dailyOrders->sum('total_cost');
        $grossProfit = (float) $dailyOrders->sum('gross_profit');
        $totalOperationalExpenses = (float) $dailyExpenses->sum('amount');
        $netProfit = $grossProfit - $totalOperationalExpenses;

        $orderCount = $dailyOrders->count();
        $itemsSoldCount = (int) OrderItem::whereHas('order', function ($q) use ($selectedDate) {
            $q->whereDate('created_at', $selectedDate)->where('status', 'completed');
        })->sum('quantity');

        // Top Menu Terlaris pada tanggal terpilih
        $topMenusDaily = $isAdmin
            ? OrderItem::select(
                'menu_name',
                'menu_sku',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(subtotal) as total_sales'),
                DB::raw('SUM(total_cost) as total_hpp'),
                DB::raw('SUM(profit) as total_profit')
            )
                ->whereHas('order', function ($q) use ($selectedDate) {
                    $q->whereDate('created_at', $selectedDate)->where('status', 'completed');
                })
                ->groupBy('menu_name', 'menu_sku')
                ->orderByDesc('total_qty')
                ->get()
            : collect();

        // Peringatan Stok Menipis (Admin only)
        $lowStockMenus = $isAdmin ? $menus->filter(fn (Menu $m) => $m->track_stock && $m->stock <= $m->min_stock) : collect();
        $lowStockIngredients = $isAdmin ? $ingredients->filter(fn (Ingredient $ing) => $ing->stock <= $ing->min_stock) : collect();

        // Nilai Aset Stok Bahan & Barang Saat Ini
        $totalInventoryValue = $isAdmin ? $ingredients->sum(fn (Ingredient $i) => $i->stock * $i->cost_per_unit) : 0;

        // Statistik Kemarin untuk perbandingan % vs yesterday
        $yesterdayDate = $selectedDate->copy()->subDay();
        $yesterdayOrders = Order::whereDate('created_at', $yesterdayDate)->where('status', 'completed');
        $yesterdayRevenue = (float) $yesterdayOrders->sum('total_amount');
        $yesterdayOrderCount = $yesterdayOrders->count();

        $revenueDiffPct = $yesterdayRevenue > 0
            ? round((($netRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 1)
            : ($netRevenue > 0 ? 100 : 0);
        $orderDiffCount = $orderCount - $yesterdayOrderCount;

        // =====================================================================
        // DASHBOARD BULANAN ADMIN (Total Pendapatan 1 Bulan, Total Lain & Top Menu)
        // =====================================================================
        $monthInput = $request->query('month', $selectedDate->format('Y-m'));
        try {
            $selectedMonth = Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
        } catch (\Throwable $e) {
            $selectedMonth = today()->startOfMonth();
        }
        $monthString = $selectedMonth->format('Y-m');
        $monthStart = $selectedMonth->copy()->startOfMonth();
        $monthEnd = $selectedMonth->copy()->endOfMonth();

        $monthlyGrossSales = 0;
        $monthlyDiscount = 0;
        $monthlyRevenue = 0;
        $monthlyCogs = 0;
        $monthlyGrossProfit = 0;
        $monthlyExpenses = 0;
        $monthlyNetProfit = 0;
        $monthlyOrdersCount = 0;
        $monthlyItemsSold = 0;
        $monthlyAvgOrder = 0;
        $monthlyRevenueDiffPct = 0;
        $monthlyTunai = 0;
        $monthlyQris = 0;
        $topMenusMonthly = collect();
        $trend7Days = [];

        if ($isAdmin) {
            $monthOrdersQuery = Order::whereBetween('created_at', [$monthStart, $monthEnd])
                ->where('status', 'completed');

            $monthlyGrossSales = (float) (clone $monthOrdersQuery)->sum('subtotal');
            $monthlyDiscount = (float) (clone $monthOrdersQuery)->sum('discount_amount');
            $monthlyRevenue = (float) (clone $monthOrdersQuery)->sum('total_amount');
            $monthlyCogs = (float) (clone $monthOrdersQuery)->sum('total_cost');
            $monthlyGrossProfit = (float) (clone $monthOrdersQuery)->sum('gross_profit');
            $monthlyOrdersCount = (clone $monthOrdersQuery)->count();
            $monthlyTunai = (float) (clone $monthOrdersQuery)->where('payment_method', 'Tunai')->sum('total_amount');
            $monthlyQris = (float) (clone $monthOrdersQuery)->where('payment_method', 'QRIS')->sum('total_amount');

            $monthlyItemsSold = (int) OrderItem::whereHas('order', function ($q) use ($monthStart, $monthEnd) {
                $q->whereBetween('created_at', [$monthStart, $monthEnd])->where('status', 'completed');
            })->sum('quantity');

            $monthlyExpenses = (float) Expense::whereBetween('expense_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
                ->sum('amount');

            $monthlyNetProfit = $monthlyGrossProfit - $monthlyExpenses;
            $monthlyAvgOrder = $monthlyOrdersCount > 0 ? round($monthlyRevenue / $monthlyOrdersCount) : 0;

            // Perbandingan pendapatan dengan bulan sebelumnya
            $prevMonthStart = $selectedMonth->copy()->subMonth()->startOfMonth();
            $prevMonthEnd = $selectedMonth->copy()->subMonth()->endOfMonth();
            $prevMonthRevenue = (float) Order::whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])
                ->where('status', 'completed')
                ->sum('total_amount');

            $monthlyRevenueDiffPct = $prevMonthRevenue > 0
                ? round((($monthlyRevenue - $prevMonthRevenue) / $prevMonthRevenue) * 100, 1)
                : ($monthlyRevenue > 0 ? 100 : 0);

            // Top Menu Terlaris dalam 1 Bulan
            $topMenusMonthly = OrderItem::select(
                'menu_id',
                'menu_name',
                'menu_sku',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(subtotal) as total_sales'),
                DB::raw('SUM(total_cost) as total_hpp'),
                DB::raw('SUM(profit) as total_profit')
            )
                ->whereHas('order', function ($q) use ($monthStart, $monthEnd) {
                    $q->whereBetween('created_at', [$monthStart, $monthEnd])->where('status', 'completed');
                })
                ->groupBy('menu_id', 'menu_name', 'menu_sku')
                ->orderByDesc('total_qty')
                ->take(8)
                ->get();

            // Grafik Tren 7 Hari Terakhir (berakhir pada $selectedDate)
            for ($i = 6; $i >= 0; $i--) {
                $d = $selectedDate->copy()->subDays($i);
                $dRev = (float) Order::whereDate('created_at', $d)->where('status', 'completed')->sum('total_amount');
                $dCnt = Order::whereDate('created_at', $d)->where('status', 'completed')->count();
                $trend7Days[] = [
                    'date' => $d->format('Y-m-d'),
                    'label' => $d->translatedFormat('d M'),
                    'revenue' => $dRev,
                    'orders_count' => $dCnt,
                ];
            }
        }

        // Saat ganti hari, tutup otomatis antrean pending hari-hari sebelumnya (rekapitulasi tetap tersimpan)
        Order::whereDate('created_at', '<', today())
            ->where('prep_status', 'pending')
            ->update(['prep_status' => 'done', 'prepared_at' => now()]);

        // List Orderan / Antrean Hari Ini saja (otomatis kosong/reset setiap ganti hari jam 00:00)
        $todayQueueBase = Order::with('items')
            ->whereDate('created_at', today())
            ->where('status', 'completed')
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->values();

        // Beri nomor antrean tetap harian (#01, #02, ...)
        $todayQueueBase->each(function (Order $o, int $idx) {
            $o->queue_number = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
        });

        $pendingQueueOrders = $todayQueueBase
            ->filter(fn (Order $o) => ($o->prep_status ?? 'pending') !== 'done')
            ->values();

        $doneQueueOrders = $todayQueueBase
            ->filter(fn (Order $o) => ($o->prep_status ?? 'pending') === 'done')
            ->sortByDesc(fn (Order $o) => $o->prepared_at ?? $o->created_at)
            ->values();

        // Kasir hanya bisa membuka tab 'pos' dan 'queue'; Admin default ke 'dashboard'
        $defaultTab = $isAdmin ? 'dashboard' : 'pos';
        $requestedTab = $request->query('tab', $defaultTab);
        $allowedAdminTabs = ['dashboard', 'pos', 'queue', 'menus', 'inventory', 'costing', 'recap', 'expenses', 'users'];
        $allowedCashierTabs = ['pos', 'queue'];
        if ($isAdmin) {
            $activeTab = in_array($requestedTab, $allowedAdminTabs, true) ? $requestedTab : 'dashboard';
        } else {
            $activeTab = in_array($requestedTab, $allowedCashierTabs, true) ? $requestedTab : 'pos';
        }

        return view('admin.index', compact(
            'isAdmin',
            'selectedDate',
            'dateString',
            'selectedMonth',
            'monthString',
            'categories',
            'menus',
            'ingredients',
            'users',
            'dailyOrders',
            'dailyExpenses',
            'grossSales',
            'totalDiscount',
            'netRevenue',
            'totalCogs',
            'grossProfit',
            'totalOperationalExpenses',
            'netProfit',
            'orderCount',
            'itemsSoldCount',
            'topMenusDaily',
            'lowStockMenus',
            'lowStockIngredients',
            'totalInventoryValue',
            'revenueDiffPct',
            'orderDiffCount',
            'monthlyGrossSales',
            'monthlyDiscount',
            'monthlyRevenue',
            'monthlyCogs',
            'monthlyGrossProfit',
            'monthlyExpenses',
            'monthlyNetProfit',
            'monthlyOrdersCount',
            'monthlyItemsSold',
            'monthlyAvgOrder',
            'monthlyRevenueDiffPct',
            'monthlyTunai',
            'monthlyQris',
            'topMenusMonthly',
            'trend7Days',
            'pendingQueueOrders',
            'doneQueueOrders',
            'activeTab'
        ));
    }

    // =========================================================================
    // 1. ATUR MENU (Upload Foto Acak & Kompresi, Harga Jual, HPP, Stok Menu)
    // =========================================================================

    public function storeMenu(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'sku' => 'nullable|string|max:50|unique:menus,sku',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string|max:400',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:10240',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'auto_calc_cost' => 'nullable|boolean',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'track_stock' => 'nullable|boolean',
            'auto_deduct_ingredients' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $sku = ! empty($validated['sku'])
            ? strtoupper($validated['sku'])
            : 'MNU-' . strtoupper(Str::random(5));

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->menuImageService->storeCompressed($request->file('image'));
        }

        $menu = Menu::create([
            'name' => $validated['name'],
            'sku' => $sku,
            'category_id' => $validated['category_id'] ?? null,
            'description' => $validated['description'] ?? null,
            'image_url' => $imagePath,
            'price' => (float) $validated['price'],
            'cost_price' => (float) ($validated['cost_price'] ?? 0),
            'auto_calc_cost' => $request->boolean('auto_calc_cost'),
            'stock' => (int) $validated['stock'],
            'min_stock' => (int) ($validated['min_stock'] ?? 5),
            'track_stock' => $request->has('track_stock') ? $request->boolean('track_stock') : true,
            'auto_deduct_ingredients' => $request->has('auto_deduct_ingredients') ? $request->boolean('auto_deduct_ingredients') : true,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        if ($menu->stock > 0) {
            StockMovement::create([
                'reference_type' => 'menu',
                'reference_id' => $menu->id,
                'item_name' => $menu->name,
                'type' => 'in',
                'quantity' => $menu->stock,
                'before_stock' => 0,
                'after_stock' => $menu->stock,
                'unit_cost' => $menu->cost_price,
                'notes' => 'Stok awal pembuatan menu baru',
            ]);
        }

        return redirect()->route('admin.index', ['tab' => 'menus'])
            ->with('success', "Menu '{$menu->name}' berhasil ditambahkan.");
    }

    public function quickUpdateMenuStockPrice(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:10240',
        ]);

        $oldStock = $menu->stock;
        $newStock = (int) $validated['stock'];

        $updateData = [
            'price' => (float) $validated['price'],
            'cost_price' => (float) $validated['cost_price'],
            'stock' => $newStock,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $menu->is_active,
        ];

        if ($request->hasFile('image')) {
            $this->menuImageService->delete($menu->image_url);
            $updateData['image_url'] = $this->menuImageService->storeCompressed($request->file('image'));
        }

        $menu->update($updateData);

        if ($oldStock !== $newStock) {
            StockMovement::create([
                'reference_type' => 'menu',
                'reference_id' => $menu->id,
                'item_name' => $menu->name,
                'type' => 'adjustment',
                'quantity' => $newStock - $oldStock,
                'before_stock' => $oldStock,
                'after_stock' => $newStock,
                'unit_cost' => $menu->cost_price,
                'notes' => 'Penyesuaian cepat stok/harga menu',
            ]);
        }

        return redirect()->route('admin.index', ['tab' => 'menus'])
            ->with('success', "Data '{$menu->name}' berhasil diperbarui.");
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'sku' => 'required|string|max:50|unique:menus,sku,' . $menu->id,
            'price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:10240',
            'remove_image' => 'nullable|boolean',
            'track_stock' => 'nullable|boolean',
            'auto_deduct_ingredients' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $oldStock = $menu->stock;
        $newStock = (int) $validated['stock'];

        $updateData = [
            'name' => $validated['name'],
            'sku' => strtoupper($validated['sku']),
            'price' => (float) $validated['price'],
            'cost_price' => (float) $validated['cost_price'],
            'stock' => $newStock,
            'min_stock' => (int) ($validated['min_stock'] ?? $menu->min_stock),
            'track_stock' => $request->boolean('track_stock'),
            'auto_deduct_ingredients' => $request->boolean('auto_deduct_ingredients'),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            $this->menuImageService->delete($menu->image_url);
            $updateData['image_url'] = $this->menuImageService->storeCompressed($request->file('image'));
        } elseif ($request->boolean('remove_image')) {
            $this->menuImageService->delete($menu->image_url);
            $updateData['image_url'] = null;
        }

        $menu->update($updateData);

        if ($oldStock !== $newStock) {
            StockMovement::create([
                'reference_type' => 'menu',
                'reference_id' => $menu->id,
                'item_name' => $menu->name,
                'type' => 'adjustment',
                'quantity' => $newStock - $oldStock,
                'before_stock' => $oldStock,
                'after_stock' => $newStock,
                'unit_cost' => $menu->cost_price,
                'notes' => 'Update menu oleh Admin',
            ]);
        }

        return redirect()->route('admin.index', ['tab' => 'menus'])
            ->with('success', "Menu '{$menu->name}' berhasil diperbarui.");
    }

    public function updateMenuRecipe(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'auto_calc_cost' => 'nullable|boolean',
            'manual_cost_price' => 'nullable|numeric|min:0',
            'recipe' => 'nullable|array',
            'recipe.*.ingredient_id' => 'nullable|exists:ingredients,id',
            'recipe.*.quantity_used' => 'nullable|numeric|min:0',
        ]);

        $syncData = [];
        if (! empty($validated['recipe'])) {
            foreach ($validated['recipe'] as $row) {
                if (! empty($row['ingredient_id']) && isset($row['quantity_used']) && (float) $row['quantity_used'] > 0) {
                    $syncData[$row['ingredient_id']] = [
                        'quantity_used' => (float) $row['quantity_used'],
                    ];
                }
            }
        }

        $menu->ingredients()->sync($syncData);
        $autoCalc = $request->boolean('auto_calc_cost');
        $menu->load('ingredients');

        $costPrice = $autoCalc
            ? $menu->calculateRecipeCost()
            : (float) ($validated['manual_cost_price'] ?? $menu->cost_price);

        $menu->update([
            'auto_calc_cost' => $autoCalc,
            'cost_price' => $costPrice,
        ]);

        return redirect()->route('admin.index', ['tab' => 'costing'])
            ->with('success', "Resep & HPP untuk '{$menu->name}' berhasil diperbarui (Modal: Rp " . number_format($costPrice, 0, ',', '.') . ").");
    }

    public function deleteMenu(Menu $menu)
    {
        $name = $menu->name;
        $this->menuImageService->delete($menu->image_url);
        $menu->delete();

        return redirect()->route('admin.index', ['tab' => 'menus'])
            ->with('success', "Menu '{$name}' berhasil dihapus.");
    }

    // =========================================================================
    // 2. STOK BAHAN DAN BARANG (Ingredients & Supplies Inventory)
    // =========================================================================

    public function storeIngredient(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'sku' => 'nullable|string|max:50|unique:ingredients,sku',
            'category' => 'required|string|max:60',
            'unit' => 'required|string|max:30',
            'stock' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
            'cost_per_unit' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:120',
        ]);

        $sku = ! empty($validated['sku'])
            ? strtoupper($validated['sku'])
            : 'BHN-' . strtoupper(Str::random(5));

        $ingredient = Ingredient::create([
            'name' => $validated['name'],
            'sku' => $sku,
            'category' => $validated['category'],
            'unit' => $validated['unit'],
            'stock' => (float) $validated['stock'],
            'min_stock' => (float) $validated['min_stock'],
            'cost_per_unit' => (float) $validated['cost_per_unit'],
            'supplier' => $validated['supplier'] ?? null,
        ]);

        if ($ingredient->stock > 0) {
            StockMovement::create([
                'reference_type' => 'ingredient',
                'reference_id' => $ingredient->id,
                'item_name' => "{$ingredient->name} ({$ingredient->unit})",
                'type' => 'in',
                'quantity' => $ingredient->stock,
                'before_stock' => 0,
                'after_stock' => $ingredient->stock,
                'unit_cost' => $ingredient->cost_per_unit,
                'notes' => 'Stok awal bahan/barang baru',
            ]);
        }

        return redirect()->route('admin.index', ['tab' => 'inventory'])
            ->with('success', "Bahan/Barang '{$ingredient->name}' berhasil ditambahkan.");
    }

    public function adjustIngredientStock(Request $request, Ingredient $ingredient)
    {
        $validated = $request->validate([
            'action_type' => 'required|in:in,out,set',
            'quantity' => 'required|numeric|min:0.01',
            'new_cost_per_unit' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:250',
        ]);

        $beforeStock = (float) $ingredient->stock;
        $qty = (float) $validated['quantity'];
        $action = $validated['action_type'];

        if ($action === 'in') {
            $afterStock = $beforeStock + $qty;
            $delta = $qty;
            $moveType = 'in';
        } elseif ($action === 'out') {
            $afterStock = max(0, $beforeStock - $qty);
            $delta = -($beforeStock - $afterStock);
            $moveType = 'out';
        } else {
            $afterStock = $qty;
            $delta = $afterStock - $beforeStock;
            $moveType = 'adjustment';
        }

        $unitCost = isset($validated['new_cost_per_unit']) && $validated['new_cost_per_unit'] !== null
            ? (float) $validated['new_cost_per_unit']
            : (float) $ingredient->cost_per_unit;

        $ingredient->update([
            'stock' => $afterStock,
            'cost_per_unit' => $unitCost,
        ]);

        StockMovement::create([
            'reference_type' => 'ingredient',
            'reference_id' => $ingredient->id,
            'item_name' => "{$ingredient->name} ({$ingredient->unit})",
            'type' => $moveType,
            'quantity' => $delta,
            'before_stock' => $beforeStock,
            'after_stock' => $afterStock,
            'unit_cost' => $unitCost,
            'notes' => $validated['notes'] ?? ($action === 'in' ? 'Restock bahan/barang masuk' : 'Pengurangan/Opname bahan'),
        ]);

        foreach ($ingredient->menus as $menu) {
            $menu->recalculateCostIfAuto();
        }

        return redirect()->route('admin.index', ['tab' => 'inventory'])
            ->with('success', "Stok '{$ingredient->name}' berhasil diperbarui menjadi {$afterStock} {$ingredient->unit}.");
    }

    public function deleteIngredient(Ingredient $ingredient)
    {
        $name = $ingredient->name;
        $menus = $ingredient->menus;
        $ingredient->delete();

        foreach ($menus as $menu) {
            $menu->recalculateCostIfAuto();
        }

        return redirect()->route('admin.index', ['tab' => 'inventory'])
            ->with('success', "Bahan/Barang '{$name}' berhasil dihapus.");
    }

    // =========================================================================
    // 3. PENGELUARAN HARIAN, REKAPITULASI & EXPORT
    // =========================================================================

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'expense_date' => 'required|date',
            'title' => 'required|string|max:150',
            'category' => 'required|string|max:60',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:400',
        ]);

        Expense::create($validated);

        return redirect()->route('admin.index', [
            'tab' => 'expenses',
            'date' => $validated['expense_date'],
        ])->with('success', "Pengeluaran '{$validated['title']}' berhasil dicatat.");
    }

    public function deleteExpense(Expense $expense)
    {
        $date = $expense->expense_date->format('Y-m-d');
        $title = $expense->title;
        $expense->delete();

        return redirect()->route('admin.index', [
            'tab' => 'expenses',
            'date' => $date,
        ])->with('success', "Pengeluaran '{$title}' berhasil dihapus.");
    }

    public function cancelOrder(Order $order)
    {
        if ($order->status === 'cancelled') {
            return redirect()->back()->with('error', 'Pesanan ini sudah dibatalkan sebelumnya.');
        }

        DB::transaction(function () use ($order) {
            $order->load('items.menu.ingredients');

            foreach ($order->items as $item) {
                $menu = $item->menu;
                if ($menu) {
                    if ($menu->track_stock) {
                        $before = $menu->stock;
                        $after = $before + $item->quantity;
                        $menu->update(['stock' => $after]);

                        StockMovement::create([
                            'reference_type' => 'menu',
                            'reference_id' => $menu->id,
                            'item_name' => $menu->name,
                            'type' => 'in',
                            'quantity' => $item->quantity,
                            'before_stock' => $before,
                            'after_stock' => $after,
                            'unit_cost' => $menu->cost_price,
                            'notes' => "Pengembalian stok batal transaksi {$order->invoice_number}",
                        ]);
                    }

                    if ($menu->auto_deduct_ingredients && $menu->ingredients->isNotEmpty()) {
                        foreach ($menu->ingredients as $ing) {
                            $restoreQty = (float) $ing->pivot->quantity_used * $item->quantity;
                            if ($restoreQty > 0) {
                                $beforeIng = (float) $ing->stock;
                                $afterIng = $beforeIng + $restoreQty;
                                $ing->update(['stock' => $afterIng]);

                                StockMovement::create([
                                    'reference_type' => 'ingredient',
                                    'reference_id' => $ing->id,
                                    'item_name' => "{$ing->name} ({$ing->unit})",
                                    'type' => 'in',
                                    'quantity' => $restoreQty,
                                    'before_stock' => $beforeIng,
                                    'after_stock' => $afterIng,
                                    'unit_cost' => $ing->cost_per_unit,
                                    'notes' => "Rollback bahan batal transaksi {$order->invoice_number}",
                                ]);
                            }
                        }
                    }
                }
            }

            $order->update(['status' => 'cancelled']);
        });

        return redirect()->back()->with('success', "Transaksi {$order->invoice_number} dibatalkan & stok telah dikembalikan.");
    }

    public function exportDailyCsv(Request $request)
    {
        $dateInput = $request->query('date', today()->format('Y-m-d'));
        $selectedDate = Carbon::parse($dateInput);
        $orders = Order::with('items')
            ->whereDate('created_at', $selectedDate)
            ->where('status', 'completed')
            ->orderBy('created_at')
            ->get();

        $filename = 'Rekap-Harian-Kedai-' . $selectedDate->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($orders, $selectedDate) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['REKAPITULASI HARIAN POS KEDAI - TANGGAL: ' . $selectedDate->format('d/m/Y')]);
            fputcsv($file, []);
            fputcsv($file, [
                'No Invoice',
                'Waktu',
                'Kasir',
                'Metode Bayar',
                'Detail Item',
                'Subtotal (Rp)',
                'Diskon (Rp)',
                'Total Bayar (Rp)',
                'Total Harga Modal / HPP (Rp)',
                'Laba Kotor (Rp)',
            ]);

            foreach ($orders as $o) {
                $itemSummary = $o->items->map(fn ($i) => "{$i->quantity}x {$i->menu_name}")->implode(', ');
                fputcsv($file, [
                    $o->invoice_number,
                    $o->created_at->format('H:i:s'),
                    $o->cashier_name,
                    $o->payment_method,
                    $itemSummary,
                    $o->subtotal,
                    $o->discount_amount,
                    $o->total_amount,
                    $o->total_cost,
                    $o->gross_profit,
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, [
                'TOTAL',
                '',
                '',
                '',
                $orders->count() . ' Transaksi',
                $orders->sum('subtotal'),
                $orders->sum('discount_amount'),
                $orders->sum('total_amount'),
                $orders->sum('total_cost'),
                $orders->sum('gross_profit'),
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // =========================================================================
    // 4. KELOLA USER (ADMIN & KASIR)
    // =========================================================================

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,cashier',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('admin.index', ['tab' => 'users'])
            ->with('success', "Akun '{$validated['name']}' (" . ($validated['role'] === 'admin' ? 'Admin' : 'Kasir') . ") berhasil dibuat.");
    }

    public function deleteUser(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return redirect()->route('admin.index', ['tab' => 'users'])
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.index', ['tab' => 'users'])
            ->with('success', "Akun '{$name}' berhasil dihapus.");
    }
}
