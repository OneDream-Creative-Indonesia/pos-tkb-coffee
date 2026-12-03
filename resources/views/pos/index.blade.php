@extends('layouts.app')

@section('title', 'Kasir POS - Kedai Nusantara')

@section('content')
<div class="mx-auto max-w-[1600px] px-4 py-5 sm:px-6">
    <!-- Top Quick Stats Bar for Cashier -->
    <div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-3 no-print">
        <div class="flex items-center justify-between rounded-2xl border border-slate-800/80 bg-slate-900/70 px-4 py-3.5">
            <div>
                <p class="text-xs font-medium text-slate-400">Penjualan Hari Ini ({{ now()->format('d M Y') }})</p>
                <p class="mt-0.5 text-xl font-extrabold text-emerald-400" id="stat-today-revenue">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400 ring-1 ring-emerald-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-2xl border border-slate-800/80 bg-slate-900/70 px-4 py-3.5">
            <div>
                <p class="text-xs font-medium text-slate-400">Transaksi Selesai Hari Ini</p>
                <p class="mt-0.5 text-xl font-extrabold text-white"><span id="stat-today-count">{{ $todayCount }}</span> <span class="text-xs font-normal text-slate-400">Struk</span></p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500/10 text-amber-400 ring-1 ring-amber-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-2xl border border-slate-800/80 bg-slate-900/70 px-4 py-3.5">
            <div>
                <p class="text-xs font-medium text-slate-400">Menu Aktif Siap Jual</p>
                <p class="mt-0.5 text-xl font-extrabold text-sky-400">{{ $menus->count() }} <span class="text-xs font-normal text-slate-400">Varian Menu</span></p>
            </div>
            <button type="button" onclick="toggleHistoryModal(true)" class="rounded-xl border border-slate-700 bg-slate-800/90 px-3 py-2 text-xs font-bold text-slate-200 hover:border-amber-500/50 hover:text-amber-400 transition">
                Riwayat Struk Hari Ini
            </button>
        </div>
    </div>

    <!-- Main POS Layout: Left Menu Catalog (7 cols) & Right Cart/Checkout (5 cols) -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 no-print">
        <!-- LEFT: Menu Filter & Grid -->
        <div class="lg:col-span-7 xl:col-span-8 flex flex-col gap-4">
            <!-- Search & Category Filter -->
            <div class="rounded-2xl border border-slate-800/80 bg-slate-900/70 p-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="relative flex-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" id="menu-search" oninput="filterMenus()" placeholder="Cari nama menu atau kode SKU (contoh: Kopi Susu, Mie Goreng)..."
                               class="w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 pl-10 pr-4 text-sm text-white placeholder-slate-500 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                    </div>
                </div>

                <!-- Category Pills -->
                <div class="mt-3 flex items-center gap-2 overflow-x-auto pb-1">
                    <button type="button" onclick="selectCategory('all')" id="cat-btn-all"
                            class="cat-pill shrink-0 rounded-xl bg-amber-500 px-3.5 py-1.5 text-xs font-bold text-slate-950 transition">
                        Semua Menu ({{ $menus->count() }})
                    </button>
                    @foreach($categories as $cat)
                        <button type="button" onclick="selectCategory('{{ $cat->id }}')" id="cat-btn-{{ $cat->id }}"
                                class="cat-pill shrink-0 rounded-xl border border-slate-800 bg-slate-950/80 px-3.5 py-1.5 text-xs font-semibold text-slate-300 hover:border-slate-700 hover:text-white transition">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Menu Cards Grid -->
            <div class="grid grid-cols-2 gap-3.5 sm:grid-cols-3 xl:grid-cols-4" id="menu-grid">
                @foreach($menus as $menu)
                    @php
                        $isOut = $menu->track_stock && $menu->stock <= 0;
                        $isLow = $menu->track_stock && $menu->stock > 0 && $menu->stock <= $menu->min_stock;
                    @endphp
                    <div class="menu-card group relative flex flex-col justify-between rounded-2xl border {{ $isOut ? 'border-rose-900/40 bg-slate-900/30 opacity-60' : 'border-slate-800/90 bg-slate-900/80 hover:border-amber-500/60 hover:bg-slate-900 cursor-pointer' }} p-3.5 transition-all duration-150 shadow-sm"
                         data-id="{{ $menu->id }}"
                         data-name="{{ strtolower($menu->name) }}"
                         data-sku="{{ strtolower($menu->sku) }}"
                         data-category="{{ $menu->category_id }}"
                         @if(!$isOut)
                             onclick="addToCart({
                                 id: {{ $menu->id }},
                                 name: {{ Js::from($menu->name) }},
                                 sku: {{ Js::from($menu->sku) }},
                                 price: {{ (float) $menu->price }},
                                 stock: {{ (int) $menu->stock }},
                                 track_stock: {{ $menu->track_stock ? 'true' : 'false' }}
                             })"
                         @endif
                    >
                        <div>
                            <!-- Top badge row -->
                            <div class="flex items-center justify-between gap-1 mb-2.5">
                                <span class="rounded-md bg-slate-800 px-2 py-0.5 text-[10px] font-semibold text-slate-300 truncate">
                                    {{ $menu->category?->name ?? 'Menu' }}
                                </span>
                                @if($menu->track_stock)
                                    <span id="menu-stock-badge-{{ $menu->id }}"
                                          class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $isOut ? 'bg-rose-500/20 text-rose-400 ring-1 ring-rose-500/30' : ($isLow ? 'bg-amber-500/20 text-amber-300 ring-1 ring-amber-500/30' : 'bg-emerald-500/15 text-emerald-400') }}">
                                        {{ $isOut ? 'Habis' : 'Stok: ' . $menu->stock }}
                                    </span>
                                @else
                                    <span class="rounded-full bg-sky-500/15 px-2 py-0.5 text-[10px] font-bold text-sky-400">
                                        Unl.
                                    </span>
                                @endif
                            </div>

                            <!-- Visual Icon / Avatar -->
                            <div class="mb-3 flex h-24 w-full items-center justify-center rounded-xl bg-gradient-to-br from-slate-800/90 to-slate-950 border border-slate-800/80 overflow-hidden group-hover:border-amber-500/30 transition">
                                @if($menu->image_url)
                                    <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex flex-col items-center text-center px-2">
                                        <span class="text-2xl font-extrabold text-amber-400/90">{{ strtoupper(substr($menu->name, 0, 2)) }}</span>
                                        <span class="mt-0.5 text-[10px] font-mono text-slate-500">{{ $menu->sku }}</span>
                                    </div>
                                @endif
                            </div>

                            <h3 class="text-sm font-bold text-white group-hover:text-amber-400 transition line-clamp-1">{{ $menu->name }}</h3>
                            @if($menu->description)
                                <p class="mt-0.5 text-[11px] text-slate-400 line-clamp-1">{{ $menu->description }}</p>
                            @endif
                        </div>

                        <div class="mt-3 flex items-center justify-between border-t border-slate-800/80 pt-2.5">
                            <div>
                                <p class="text-[10px] text-slate-500">Harga</p>
                                <p class="text-sm font-extrabold text-amber-400">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg {{ $isOut ? 'bg-slate-800 text-slate-600' : 'bg-amber-500/15 text-amber-400 group-hover:bg-amber-500 group-hover:text-slate-950' }} transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- RIGHT: Cart & Payment Checkout Panel -->
        <div class="lg:col-span-5 xl:col-span-4">
            <div class="sticky top-20 flex flex-col rounded-2xl border border-slate-800 bg-slate-900/90 shadow-2xl">
                <!-- Cart Header -->
                <div class="flex items-center justify-between border-b border-slate-800 px-5 py-4">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-500/15 text-amber-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-white">Keranjang Pesanan</h2>
                            <p class="text-[11px] text-slate-400"><span id="cart-total-qty">0</span> item dipilih</p>
                        </div>
                    </div>

                    <button type="button" onclick="clearCart()" class="rounded-lg border border-rose-500/30 bg-rose-500/10 px-2.5 py-1 text-xs font-semibold text-rose-300 hover:bg-rose-500/20 transition">
                        Reset
                    </button>
                </div>

                <!-- Customer & Order Type Info -->
                <div class="grid grid-cols-2 gap-2.5 border-b border-slate-800/80 bg-slate-950/40 px-5 py-3">
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Nama Pelanggan</label>
                        <input type="text" id="customer-name" value="Pelanggan Umum" placeholder="Nama pelanggan..."
                               class="mt-1 w-full rounded-lg border border-slate-800 bg-slate-900 px-2.5 py-1.5 text-xs text-white focus:border-amber-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Tipe / Meja</label>
                        <div class="mt-1 flex gap-1.5">
                            <select id="order-type" class="w-full rounded-lg border border-slate-800 bg-slate-900 px-2 py-1.5 text-xs text-white focus:border-amber-500 focus:outline-none">
                                <option value="Dine In">Dine In</option>
                                <option value="Take Away">Take Away</option>
                                <option value="Delivery">Delivery</option>
                            </select>
                            <input type="text" id="table-number" placeholder="Meja"
                                   class="w-16 rounded-lg border border-slate-800 bg-slate-900 px-2 py-1.5 text-xs text-white focus:border-amber-500 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- Cart Item List -->
                <div id="cart-items-container" class="max-h-[300px] min-h-[180px] overflow-y-auto divide-y divide-slate-800/60 px-5 py-2">
                    <div id="cart-empty-state" class="flex flex-col items-center justify-center py-10 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <p class="mt-2 text-xs font-semibold text-slate-400">Belum ada menu dipilih</p>
                        <p class="text-[11px] text-slate-500">Klik kartu menu di sebelah kiri untuk menambahkan pesanan</p>
                    </div>
                </div>

                <!-- Calculation & Payment Section -->
                <div class="border-t border-slate-800 bg-slate-950/60 p-5 space-y-3 rounded-b-2xl">
                    <!-- Discount & Tax Row -->
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase text-slate-400">Potongan Diskon (Rp)</label>
                            <input type="number" id="discount-amount" value="0" min="0" step="500" oninput="renderCart()"
                                   class="mt-1 w-full rounded-lg border border-slate-800 bg-slate-900 px-2.5 py-1.5 text-xs text-white focus:border-amber-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase text-slate-400">Pajak / PB1 (%)</label>
                            <input type="number" id="tax-percent" value="0" min="0" max="100" step="1" oninput="renderCart()"
                                   class="mt-1 w-full rounded-lg border border-slate-800 bg-slate-900 px-2.5 py-1.5 text-xs text-white focus:border-amber-500 focus:outline-none">
                        </div>
                    </div>

                    <!-- Summary Totals -->
                    <div class="space-y-1.5 rounded-xl border border-slate-800/90 bg-slate-900/90 p-3 text-xs">
                        <div class="flex justify-between text-slate-400">
                            <span>Subtotal</span>
                            <span id="summary-subtotal" class="font-semibold text-slate-200">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Diskon</span>
                            <span id="summary-discount" class="font-semibold text-rose-400">- Rp 0</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Pajak</span>
                            <span id="summary-tax" class="font-semibold text-slate-200">Rp 0</span>
                        </div>
                        <div class="flex justify-between border-t border-slate-800 pt-2 text-sm font-extrabold text-white">
                            <span>Total Tagihan</span>
                            <span id="summary-total" class="text-base text-amber-400">Rp 0</span>
                        </div>
                    </div>

                    <!-- Payment Method Tabs -->
                    <div>
                        <label class="block text-[10px] font-semibold uppercase text-slate-400 mb-1.5">Metode Pembayaran</label>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" onclick="setPaymentMethod('Tunai')" id="pay-btn-Tunai"
                                    class="pay-method-btn rounded-xl border border-amber-500 bg-amber-500/20 py-2 text-xs font-bold text-amber-300 transition">
                                Tunai
                            </button>
                            <button type="button" onclick="setPaymentMethod('QRIS')" id="pay-btn-QRIS"
                                    class="pay-method-btn rounded-xl border border-slate-800 bg-slate-900 py-2 text-xs font-semibold text-slate-400 hover:text-white transition">
                                QRIS
                            </button>
                            <button type="button" onclick="setPaymentMethod('Debit/Transfer')" id="pay-btn-Debit/Transfer"
                                    class="pay-method-btn rounded-xl border border-slate-800 bg-slate-900 py-2 text-xs font-semibold text-slate-400 hover:text-white transition">
                                Transfer
                            </button>
                        </div>
                    </div>

                    <!-- Paid Amount & Quick Cash Buttons -->
                    <div>
                        <div class="flex items-center justify-between">
                            <label class="block text-[10px] font-semibold uppercase text-slate-400">Nominal Diterima (Rp)</label>
                            <button type="button" onclick="setExactCash()" class="text-[11px] font-bold text-amber-400 hover:underline">Uang Pas</button>
                        </div>
                        <input type="number" id="paid-amount" value="0" min="0" step="1000" oninput="updateChangeDisplay()"
                               class="mt-1 w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm font-extrabold text-emerald-400 focus:border-amber-500 focus:outline-none">

                        <div class="mt-2 grid grid-cols-4 gap-1.5">
                            <button type="button" onclick="setQuickCash(10000)" class="rounded-lg border border-slate-800 bg-slate-900 py-1 text-[11px] font-semibold text-slate-300 hover:border-slate-700 hover:text-white">10rb</button>
                            <button type="button" onclick="setQuickCash(20000)" class="rounded-lg border border-slate-800 bg-slate-900 py-1 text-[11px] font-semibold text-slate-300 hover:border-slate-700 hover:text-white">20rb</button>
                            <button type="button" onclick="setQuickCash(50000)" class="rounded-lg border border-slate-800 bg-slate-900 py-1 text-[11px] font-semibold text-slate-300 hover:border-slate-700 hover:text-white">50rb</button>
                            <button type="button" onclick="setQuickCash(100000)" class="rounded-lg border border-slate-800 bg-slate-900 py-1 text-[11px] font-semibold text-slate-300 hover:border-slate-700 hover:text-white">100rb</button>
                        </div>
                    </div>

                    <!-- Change Display -->
                    <div class="flex items-center justify-between rounded-xl border border-slate-800 bg-slate-900/60 px-3.5 py-2.5">
                        <span class="text-xs font-medium text-slate-400">Kembalian</span>
                        <span id="summary-change" class="text-sm font-extrabold text-emerald-400">Rp 0</span>
                    </div>

                    <!-- Submit Order Button -->
                    <button type="button" id="btn-submit-checkout" onclick="submitCheckout()"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 py-3.5 text-sm font-extrabold text-slate-950 shadow-lg shadow-amber-500/20 hover:from-amber-400 hover:to-orange-400 active:scale-[0.99] transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Proses Bayar & Cetak Struk</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL STRUK PEMBAYARAN (RECEIPT MODAL) -->
<div id="receipt-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">
    <div class="relative w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-2xl">
        <!-- Printable Receipt Box -->
        <div id="printable-area" class="rounded-xl bg-white p-5 text-slate-900 shadow-inner font-mono text-xs">
            <div class="text-center border-b border-dashed border-slate-300 pb-3">
                <h3 class="text-base font-extrabold tracking-tight text-slate-950">KEDAI NUSANTARA</h3>
                <p class="text-[11px] text-slate-600">Jl. Kuliner Nusantara No. 88, Indonesia</p>
                <p class="text-[11px] text-slate-500" id="rcp-datetime">-</p>
            </div>

            <div class="py-2.5 border-b border-dashed border-slate-300 space-y-1 text-[11px]">
                <div class="flex justify-between">
                    <span>No. Struk:</span>
                    <span class="font-bold" id="rcp-invoice">-</span>
                </div>
                <div class="flex justify-between">
                    <span>Pelanggan:</span>
                    <span id="rcp-customer">-</span>
                </div>
                <div class="flex justify-between">
                    <span>Tipe / Meja:</span>
                    <span id="rcp-type">-</span>
                </div>
                <div class="flex justify-between">
                    <span>Metode Bayar:</span>
                    <span class="font-bold" id="rcp-payment">-</span>
                </div>
            </div>

            <!-- Items list -->
            <div id="rcp-items" class="py-2.5 border-b border-dashed border-slate-300 space-y-2 text-[11px]"></div>

            <!-- Totals -->
            <div class="pt-2.5 space-y-1 text-[11px]">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span id="rcp-subtotal">Rp 0</span>
                </div>
                <div class="flex justify-between" id="rcp-discount-row">
                    <span>Diskon</span>
                    <span id="rcp-discount">- Rp 0</span>
                </div>
                <div class="flex justify-between" id="rcp-tax-row">
                    <span>Pajak</span>
                    <span id="rcp-tax">Rp 0</span>
                </div>
                <div class="flex justify-between text-sm font-extrabold border-t border-slate-300 pt-1.5">
                    <span>TOTAL</span>
                    <span id="rcp-total">Rp 0</span>
                </div>
                <div class="flex justify-between pt-1">
                    <span>Bayar</span>
                    <span id="rcp-paid">Rp 0</span>
                </div>
                <div class="flex justify-between font-bold">
                    <span>Kembali</span>
                    <span id="rcp-change">Rp 0</span>
                </div>
            </div>

            <div class="mt-4 border-t border-dashed border-slate-300 pt-3 text-center text-[10px] text-slate-500">
                <p>Terima kasih telah berkunjung!</p>
                <p>Selamat menikmati hidangan kami.</p>
            </div>
        </div>

        <!-- Modal Action Buttons -->
        <div class="mt-5 flex gap-3 no-print">
            <button type="button" onclick="window.print()"
                    class="flex-1 rounded-xl bg-amber-500 py-2.5 text-xs font-extrabold text-slate-950 hover:bg-amber-400 transition">
                Cetak Struk
            </button>
            <button type="button" onclick="closeReceiptModal()"
                    class="flex-1 rounded-xl border border-slate-700 bg-slate-800 py-2.5 text-xs font-bold text-white hover:bg-slate-700 transition">
                Transaksi Baru
            </button>
        </div>
    </div>
</div>

<!-- MODAL RIWAYAT TRANSAKSI HARI INI -->
<div id="history-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm no-print">
    <div class="w-full max-w-2xl rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <div>
                <h3 class="text-base font-extrabold text-white">Riwayat Struk Transaksi Hari Ini</h3>
                <p class="text-xs text-slate-400">15 transaksi terakhir pada {{ now()->format('d M Y') }}</p>
            </div>
            <button type="button" onclick="toggleHistoryModal(false)" class="text-slate-400 hover:text-white text-xl">&times;</button>
        </div>

        <div class="mt-4 max-h-[420px] overflow-y-auto divide-y divide-slate-800/80">
            @forelse($todayOrders as $ord)
                <div class="flex items-center justify-between py-3 text-xs">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-bold text-amber-400">{{ $ord->invoice_number }}</span>
                            <span class="rounded bg-slate-800 px-2 py-0.5 text-[10px] text-slate-300">{{ $ord->order_type }}</span>
                            <span class="rounded bg-emerald-500/15 px-2 py-0.5 text-[10px] font-semibold text-emerald-400">{{ $ord->payment_method }}</span>
                        </div>
                        <p class="mt-1 text-slate-300 font-medium">{{ $ord->customer_name }} &bull; {{ $ord->created_at->format('H:i') }}</p>
                        <p class="text-[11px] text-slate-500">
                            {{ $ord->items->map(fn($i) => $i->quantity . 'x ' . $i->menu_name)->implode(', ') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-extrabold text-white">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</p>
                        <button type="button" onclick="viewPastReceipt({{ $ord->id }})" class="mt-1 text-[11px] font-bold text-amber-400 hover:underline">
                            Lihat Struk
                        </button>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-xs text-slate-500">Belum ada transaksi hari ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let cart = [];
    let selectedCategory = 'all';
    let paymentMethod = 'Tunai';
    let lastChangedSuccess = false;

    function formatRupiah(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function selectCategory(catId) {
        selectedCategory = String(catId);
        document.querySelectorAll('.cat-pill').forEach(btn => {
            btn.className = 'cat-pill shrink-0 rounded-xl border border-slate-800 bg-slate-950/80 px-3.5 py-1.5 text-xs font-semibold text-slate-300 hover:border-slate-700 hover:text-white transition';
        });
        const activeBtn = document.getElementById('cat-btn-' + selectedCategory);
        if (activeBtn) {
            activeBtn.className = 'cat-pill shrink-0 rounded-xl bg-amber-500 px-3.5 py-1.5 text-xs font-bold text-slate-950 transition';
        }
        filterMenus();
    }

    function filterMenus() {
        const query = (document.getElementById('menu-search').value || '').toLowerCase().trim();
        document.querySelectorAll('.menu-card').forEach(card => {
            const name = card.dataset.name || '';
            const sku = card.dataset.sku || '';
            const cat = String(card.dataset.category || '');

            const matchCat = (selectedCategory === 'all') || (cat === selectedCategory);
            const matchSearch = !query || name.includes(query) || sku.includes(query);

            card.style.display = (matchCat && matchSearch) ? 'flex' : 'none';
        });
    }

    function addToCart(menu) {
        const existing = cart.find(item => item.id === menu.id);
        if (existing) {
            if (menu.track_stock && existing.quantity + 1 > menu.stock) {
                alert(`Stok "${menu.name}" hanya tersisa ${menu.stock} porsi.`);
                return;
            }
            existing.quantity += 1;
        } else {
            if (menu.track_stock && menu.stock < 1) {
                alert(`Stok "${menu.name}" sudah habis.`);
                return;
            }
            cart.push({
                id: menu.id,
                name: menu.name,
                sku: menu.sku,
                price: Number(menu.price),
                stock: Number(menu.stock),
                track_stock: Boolean(menu.track_stock),
                quantity: 1,
                notes: ''
            });
        }
        renderCart(true);
    }

    function updateCartQty(menuId, delta) {
        const idx = cart.findIndex(i => i.id === menuId);
        if (idx === -1) return;

        const item = cart[idx];
        const newQty = item.quantity + delta;

        if (newQty <= 0) {
            cart.splice(idx, 1);
        } else {
            if (item.track_stock && newQty > item.stock) {
                alert(`Stok "${item.name}" hanya tersisa ${item.stock} porsi.`);
                return;
            }
            item.quantity = newQty;
        }
        renderCart(true);
    }

    function updateItemNote(menuId, val) {
        const item = cart.find(i => i.id === menuId);
        if (item) item.notes = val;
    }

    function clearCart() {
        cart = [];
        document.getElementById('discount-amount').value = 0;
        document.getElementById('paid-amount').value = 0;
        renderCart(true);
    }

    function calculateTotals() {
        const subtotal = cart.reduce((acc, item) => acc + (item.price * item.quantity), 0);
        const rawDiscount = Number(document.getElementById('discount-amount').value || 0);
        const discount = Math.min(Math.max(0, rawDiscount), subtotal);
        const afterDiscount = Math.max(0, subtotal - discount);
        const taxPercent = Math.max(0, Number(document.getElementById('tax-percent').value || 0));
        const tax = Math.round(afterDiscount * (taxPercent / 100));
        const total = afterDiscount + tax;
        return { subtotal, discount, tax, total };
    }

    function renderCart(autoSyncPaid = false) {
        const container = document.getElementById('cart-items-container');
        const totalQty = cart.reduce((acc, item) => acc + item.quantity, 0);
        document.getElementById('cart-total-qty').textContent = totalQty;

        if (cart.length === 0) {
            container.innerHTML = `
                <div class="flex flex-col items-center justify-center py-10 text-center">
                    <p class="text-xs font-semibold text-slate-400">Belum ada menu dipilih</p>
                    <p class="text-[11px] text-slate-500">Klik kartu menu di sebelah kiri untuk menambahkan pesanan</p>
                </div>
            `;
        } else {
            container.innerHTML = cart.map(item => `
                <div class="py-2.5 flex flex-col gap-1.5">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-xs font-bold text-white">${item.name}</p>
                            <p class="text-[11px] text-amber-400 font-semibold">${formatRupiah(item.price)} &times; ${item.quantity} = ${formatRupiah(item.price * item.quantity)}</p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="updateCartQty(${item.id}, -1)"
                                    class="flex h-6 w-6 items-center justify-center rounded-md border border-slate-700 bg-slate-800 text-xs font-bold text-white hover:bg-slate-700">-</button>
                            <span class="w-6 text-center text-xs font-extrabold text-white">${item.quantity}</span>
                            <button type="button" onclick="updateCartQty(${item.id}, 1)"
                                    class="flex h-6 w-6 items-center justify-center rounded-md border border-amber-500/40 bg-amber-500/20 text-xs font-bold text-amber-300 hover:bg-amber-500 hover:text-slate-950">+</button>
                        </div>
                    </div>
                    <input type="text" placeholder="Catatan item (opsional: less sugar, pedas...)" value="${item.notes.replace(/"/g, '&quot;')}"
                           oninput="updateItemNote(${item.id}, this.value)"
                           class="w-full rounded-md border border-slate-800/90 bg-slate-950/70 px-2 py-1 text-[11px] text-slate-300 placeholder-slate-600 focus:border-amber-500 focus:outline-none">
                </div>
            `).join('');
        }

        const { subtotal, discount, tax, total } = calculateTotals();
        document.getElementById('summary-subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('summary-discount').textContent = '- ' + formatRupiah(discount);
        document.getElementById('summary-tax').textContent = formatRupiah(tax);
        document.getElementById('summary-total').textContent = formatRupiah(total);

        if (autoSyncPaid || paymentMethod !== 'Tunai') {
            document.getElementById('paid-amount').value = total;
        }
        updateChangeDisplay();
    }

    function setPaymentMethod(method) {
        paymentMethod = method;
        document.querySelectorAll('.pay-method-btn').forEach(btn => {
            btn.className = 'pay-method-btn rounded-xl border border-slate-800 bg-slate-900 py-2 text-xs font-semibold text-slate-400 hover:text-white transition';
        });
        const active = document.getElementById('pay-btn-' + method);
        if (active) {
            active.className = 'pay-method-btn rounded-xl border border-amber-500 bg-amber-500/20 py-2 text-xs font-bold text-amber-300 transition';
        }
        if (method !== 'Tunai') {
            setExactCash();
        }
    }

    function setExactCash() {
        const { total } = calculateTotals();
        document.getElementById('paid-amount').value = total;
        updateChangeDisplay();
    }

    function setQuickCash(amount) {
        document.getElementById('paid-amount').value = amount;
        updateChangeDisplay();
    }

    function updateChangeDisplay() {
        const { total } = calculateTotals();
        const paid = Number(document.getElementById('paid-amount').value || 0);
        const diff = paid - total;
        const el = document.getElementById('summary-change');

        if (diff >= 0) {
            el.textContent = formatRupiah(diff);
            el.className = 'text-sm font-extrabold text-emerald-400';
        } else {
            el.textContent = 'Kurang ' + formatRupiah(Math.abs(diff));
            el.className = 'text-sm font-extrabold text-rose-400';
        }
    }

    async function submitCheckout() {
        if (cart.length === 0) {
            alert('Pilih minimal 1 menu terlebih dahulu!');
            return;
        }

        const { total } = calculateTotals();
        const paidAmount = Number(document.getElementById('paid-amount').value || 0);
        if (paidAmount < total) {
            alert('Nominal pembayaran kurang dari total tagihan!');
            return;
        }

        const btn = document.getElementById('btn-submit-checkout');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span>Memproses Transaksi...</span>';

        try {
            const payload = {
                customer_name: document.getElementById('customer-name').value || 'Pelanggan Umum',
                order_type: document.getElementById('order-type').value,
                table_number: document.getElementById('table-number').value,
                payment_method: paymentMethod,
                discount_amount: Number(document.getElementById('discount-amount').value || 0),
                tax_percent: Number(document.getElementById('tax-percent').value || 0),
                paid_amount: paidAmount,
                items: cart.map(i => ({
                    menu_id: i.id,
                    quantity: i.quantity,
                    notes: i.notes
                }))
            };

            const res = await fetch('{{ route("pos.checkout") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal menyimpan transaksi.');
            }

            lastChangedSuccess = true;
            populateAndShowReceipt(data.order);
            clearCart();
        } catch (err) {
            alert(err.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    }

    function populateAndShowReceipt(order) {
        document.getElementById('rcp-invoice').textContent = order.invoice_number;
        document.getElementById('rcp-datetime').textContent = new Date(order.created_at).toLocaleString('id-ID');
        document.getElementById('rcp-customer').textContent = order.customer_name;
        document.getElementById('rcp-type').textContent = order.order_type + (order.table_number ? ' (Meja ' + order.table_number + ')' : '');
        document.getElementById('rcp-payment').textContent = order.payment_method;

        const itemsHtml = (order.items || []).map(item => `
            <div>
                <div class="flex justify-between font-bold">
                    <span>${item.menu_name}</span>
                    <span>${formatRupiah(item.subtotal)}</span>
                </div>
                <div class="text-[10px] text-slate-600">${item.quantity} x ${formatRupiah(item.unit_price)} ${item.notes ? '(' + item.notes + ')' : ''}</div>
            </div>
        `).join('');
        document.getElementById('rcp-items').innerHTML = itemsHtml;

        document.getElementById('rcp-subtotal').textContent = formatRupiah(order.subtotal);
        document.getElementById('rcp-discount').textContent = '- ' + formatRupiah(order.discount_amount);
        document.getElementById('rcp-tax').textContent = formatRupiah(order.tax_amount);
        document.getElementById('rcp-total').textContent = formatRupiah(order.total_amount);
        document.getElementById('rcp-paid').textContent = formatRupiah(order.paid_amount);
        document.getElementById('rcp-change').textContent = formatRupiah(order.change_amount);

        const modal = document.getElementById('receipt-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeReceiptModal() {
        const modal = document.getElementById('receipt-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        if (lastChangedSuccess) {
            window.location.reload();
        }
    }

    function toggleHistoryModal(show) {
        const modal = document.getElementById('history-modal');
        if (show) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        } else {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    async function viewPastReceipt(orderId) {
        try {
            const res = await fetch(`/kasir/orders/${orderId}`);
            const data = await res.json();
            if (data.success) {
                toggleHistoryModal(false);
                lastChangedSuccess = false;
                populateAndShowReceipt(data.order);
            }
        } catch (e) {
            alert('Gagal memuat struk.');
        }
    }
</script>
@endpush
