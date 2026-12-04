<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:Tunai,QRIS',
            'discount_amount' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string|max:200',
        ]);

        try {
            $cashierName = $request->user()?->name ?? 'Kasir';

            $order = DB::transaction(function () use ($validated, $cashierName) {
                $subtotal = 0;
                $totalCost = 0;
                $preparedItems = [];

                foreach ($validated['items'] as $itemData) {
                    /** @var Menu $menu */
                    $menu = Menu::with('ingredients')->lockForUpdate()->findOrFail($itemData['menu_id']);
                    $qty = (int) $itemData['quantity'];

                    if ($menu->track_stock && $menu->stock < $qty) {
                        throw new \RuntimeException("Stok menu '{$menu->name}' tidak mencukupi (tersisa: {$menu->stock} porsi).");
                    }

                    $unitPrice = (float) $menu->price;
                    $unitCost = (float) $menu->cost_price;
                    $lineSubtotal = $unitPrice * $qty;
                    $lineCost = $unitCost * $qty;
                    $lineProfit = $lineSubtotal - $lineCost;

                    $subtotal += $lineSubtotal;
                    $totalCost += $lineCost;

                    $preparedItems[] = [
                        'menu' => $menu,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                        'unit_cost' => $unitCost,
                        'subtotal' => $lineSubtotal,
                        'total_cost' => $lineCost,
                        'profit' => $lineProfit,
                        'notes' => $itemData['notes'] ?? null,
                    ];
                }

                $discountAmount = min((float) ($validated['discount_amount'] ?? 0), $subtotal);
                $totalAmount = round(max(0, $subtotal - $discountAmount), 2);
                $paidAmount = (float) $validated['paid_amount'];

                if ($paidAmount < $totalAmount) {
                    throw new \RuntimeException("Nominal pembayaran kurang dari total tagihan (Rp " . number_format($totalAmount, 0, ',', '.') . ").");
                }

                $changeAmount = max(0, $paidAmount - $totalAmount);
                $grossProfit = $totalAmount - $totalCost;

                $dateCode = now()->format('Ymd');
                $countToday = Order::whereDate('created_at', today())->count() + 1;
                $invoiceNumber = sprintf('INV-%s-%04d', $dateCode, $countToday);

                while (Order::where('invoice_number', $invoiceNumber)->exists()) {
                    $countToday++;
                    $invoiceNumber = sprintf('INV-%s-%04d', $dateCode, $countToday);
                }

                $order = Order::create([
                    'invoice_number' => $invoiceNumber,
                    'customer_name' => 'Take Away',
                    'order_type' => 'Take Away',
                    'table_number' => null,
                    'payment_method' => $validated['payment_method'],
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'tax_amount' => 0,
                    'total_amount' => $totalAmount,
                    'total_cost' => $totalCost,
                    'gross_profit' => $grossProfit,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $changeAmount,
                    'status' => 'completed',
                    'prep_status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                    'cashier_name' => $cashierName,
                ]);

                foreach ($preparedItems as $pItem) {
                    /** @var Menu $menu */
                    $menu = $pItem['menu'];
                    $qty = $pItem['quantity'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'menu_sku' => $menu->sku,
                        'quantity' => $qty,
                        'unit_price' => $pItem['unit_price'],
                        'unit_cost' => $pItem['unit_cost'],
                        'subtotal' => $pItem['subtotal'],
                        'total_cost' => $pItem['total_cost'],
                        'profit' => $pItem['profit'],
                        'notes' => $pItem['notes'],
                    ]);

                    // Kurangi stok menu porsi
                    if ($menu->track_stock) {
                        $beforeMenuStock = $menu->stock;
                        $afterMenuStock = max(0, $beforeMenuStock - $qty);
                        $menu->update(['stock' => $afterMenuStock]);

                        StockMovement::create([
                            'reference_type' => 'menu',
                            'reference_id' => $menu->id,
                            'item_name' => $menu->name,
                            'type' => 'sale',
                            'quantity' => -$qty,
                            'before_stock' => $beforeMenuStock,
                            'after_stock' => $afterMenuStock,
                            'unit_cost' => $menu->cost_price,
                            'notes' => "Penjualan {$order->invoice_number}",
                        ]);
                    }

                    // Kurangi stok bahan baku berdasarkan resep menu
                    if ($menu->auto_deduct_ingredients && $menu->ingredients->isNotEmpty()) {
                        foreach ($menu->ingredients as $ingredient) {
                            $usedPerPortion = (float) $ingredient->pivot->quantity_used;
                            $totalUsed = $usedPerPortion * $qty;

                            if ($totalUsed > 0) {
                                $ingLock = Ingredient::lockForUpdate()->find($ingredient->id);
                                if ($ingLock) {
                                    $beforeIngStock = (float) $ingLock->stock;
                                    $afterIngStock = max(0, $beforeIngStock - $totalUsed);
                                    $ingLock->update(['stock' => $afterIngStock]);

                                    StockMovement::create([
                                        'reference_type' => 'ingredient',
                                        'reference_id' => $ingLock->id,
                                        'item_name' => "{$ingLock->name} ({$ingLock->unit})",
                                        'type' => 'sale',
                                        'quantity' => -$totalUsed,
                                        'before_stock' => $beforeIngStock,
                                        'after_stock' => $afterIngStock,
                                        'unit_cost' => $ingLock->cost_per_unit,
                                        'notes' => "Pemakaian resep {$qty}x {$menu->name} ({$order->invoice_number})",
                                    ]);
                                }
                            }
                        }
                    }
                }

                return $order->load('items');
            });

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan!',
                'order' => $order,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function showOrder(Order $order)
    {
        $order->load('items');
        return response()->json([
            'success' => true,
            'order' => $order,
        ]);
    }

    public function updatePrepStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'prep_status' => 'required|in:pending,done',
        ]);

        $order->update([
            'prep_status' => $validated['prep_status'],
            'prepared_at' => $validated['prep_status'] === 'done' ? now() : null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'order' => $order->fresh('items'),
            ]);
        }

        $msg = $validated['prep_status'] === 'done'
            ? "Pesanan {$order->invoice_number} ditandai sudah dibuat."
            : "Pesanan {$order->invoice_number} dikembalikan ke antrean belum dibuat.";

        return redirect()->route('pos.index', ['tab' => 'queue'])->with('success', $msg);
    }

    public function destroyOrder(Order $order)
    {
        $invoice = $order->invoice_number;

        DB::transaction(function () use ($order) {
            if ($order->status === 'completed') {
                $order->load('items.menu.ingredients');

                foreach ($order->items as $item) {
                    $menu = $item->menu;
                    if (! $menu) {
                        continue;
                    }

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
                            'notes' => "Hapus orderan {$order->invoice_number}",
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
                                    'notes' => "Rollback bahan hapus orderan {$order->invoice_number}",
                                ]);
                            }
                        }
                    }
                }
            }

            $order->delete();
        });

        return redirect()->route('pos.index', ['tab' => 'queue'])
            ->with('success', "Orderan {$invoice} berhasil dihapus dan stok dikembalikan.");
    }
}
