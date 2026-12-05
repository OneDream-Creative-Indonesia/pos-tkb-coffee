@extends('layouts.app')

@section('title', 'TKB Coffee & Drink - POS System')

@push('styles')
<style>
    /* Mini / Collapsed Icon-Only Sidebar Rail */
    #app-sidebar {
        transition: width 200ms ease, padding 200ms ease;
    }
    #app-sidebar.sidebar-collapsed {
        width: 72px !important;
        padding-left: 10px !important;
        padding-right: 10px !important;
    }
    #app-sidebar.sidebar-collapsed .sb-label,
    #app-sidebar.sidebar-collapsed .sb-logo-full,
    #app-sidebar.sidebar-collapsed .sb-warehouse-box {
        display: none !important;
    }
    #app-sidebar.sidebar-collapsed .sb-header-row {
        justify-content: center !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    #app-sidebar.sidebar-collapsed .admin-tab-btn {
        justify-content: center !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        position: relative;
    }
    #app-sidebar.sidebar-collapsed .sb-nav-badge {
        position: absolute;
        top: 4px;
        right: 6px;
        padding: 1px 5px !important;
        font-size: 9px !important;
        line-height: 1.2 !important;
    }
    #app-sidebar.sidebar-collapsed .sb-chevron-icon {
        transform: rotate(180deg);
    }
</style>
@endpush

@section('content')
@php
    $defaultFoodImages = [
        'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1576107232684-1279f3908594?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1555949258-eb67b1ef0ceb?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=400&q=80',
    ];
    $lowAlertTotal = $lowStockMenus->count() + $lowStockIngredients->count();
    $currentUser = auth()->user();
    $initials = strtoupper(substr($currentUser->name ?? 'U', 0, 2));
@endphp

<div class="flex min-h-screen bg-[#F5F8FF] text-slate-800 no-print">
    <!-- =================================================================== -->
    <!-- LEFT SIDEBAR (RestoDash Style)                                      -->
    <!-- =================================================================== -->
    <aside id="app-sidebar" class="sticky top-0 h-screen shrink-0 flex w-56 sm:w-64 flex-col justify-between border-r border-slate-200/80 bg-white px-4 py-5 overflow-y-auto">
        <div>
            <!-- Brand Header + Collapse Chevron -->
            <div class="sb-header-row flex items-center justify-between px-2 mb-6">
                <img src="{{ asset('images/logo-tkb.png') }}" alt="TKB Coffee & Drink" class="sb-logo-full h-11 w-auto object-contain">
                <button type="button" onclick="toggleSidebar()" title="Sembunyikan / Perluas Sidebar"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="sb-chevron-icon h-5 w-5 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-1.5">
                @if($isAdmin)
                    <button type="button" onclick="switchTab('dashboard')" id="tab-btn-dashboard" title="Dashboard"
                            class="admin-tab-btn w-full flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            <span class="sb-label">Dashboard</span>
                        </div>
                    </button>
                @endif

                <button type="button" onclick="switchTab('pos')" id="tab-btn-pos" title="Kasir"
                        class="admin-tab-btn w-full flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition">
                    <div class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="sb-label">Kasir</span>
                    </div>
                </button>

                <button type="button" onclick="switchTab('queue')" id="tab-btn-queue" title="List Orderan"
                        class="admin-tab-btn w-full flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition">
                    <div class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span class="sb-label">List Orderan</span>
                    </div>
                    @if($pendingQueueOrders->count() > 0)
                        <span class="sb-nav-badge rounded-full bg-amber-500 px-2 py-0.5 text-[11px] font-extrabold text-white">{{ $pendingQueueOrders->count() }}</span>
                    @else
                        <span class="sb-label rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">0</span>
                    @endif
                </button>

                @if($isAdmin)
                    <button type="button" onclick="switchTab('menus')" id="tab-btn-menus" title="Atur Menu & Harga"
                            class="admin-tab-btn w-full flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span class="sb-label">Atur Menu & Harga</span>
                        </div>
                        <span class="sb-label rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-600">{{ $menus->count() }}</span>
                    </button>

                    <button type="button" onclick="switchTab('inventory')" id="tab-btn-inventory" title="Stok Bahan & Barang"
                            class="admin-tab-btn w-full flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span class="sb-label">Stok Bahan & Barang</span>
                        </div>
                        @if($lowStockIngredients->count() > 0)
                            <span class="sb-nav-badge rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-extrabold text-white">{{ $lowStockIngredients->count() }}</span>
                        @else
                            <span class="sb-label rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-600">{{ $ingredients->count() }}</span>
                        @endif
                    </button>

                    <button type="button" onclick="switchTab('costing')" id="tab-btn-costing" title="Harga Modal (HPP)"
                            class="admin-tab-btn w-full flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span class="sb-label">Harga Modal (HPP)</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchTab('recap')" id="tab-btn-recap" title="Rekapitulasi Harian"
                            class="admin-tab-btn w-full flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span class="sb-label">Rekapitulasi Harian</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchTab('expenses')" id="tab-btn-expenses" title="Biaya Operasional"
                            class="admin-tab-btn w-full flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="sb-label">Biaya Operasional</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchTab('users')" id="tab-btn-users" title="Kelola User"
                            class="admin-tab-btn w-full flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span class="sb-label">Kelola User</span>
                        </div>
                        <span class="sb-label rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-600">{{ $users->count() }}</span>
                    </button>
                @endif
            </nav>
        </div>

        <!-- Bottom Sidebar Info & Logout -->
        <div class="space-y-3">
            @if($isAdmin)
                <div class="sb-warehouse-box rounded-2xl bg-[#EEF3FF] p-4 text-center border border-[#DCE6FF]">
                    <p class="text-xs font-extrabold text-slate-900">Ringkasan Gudang</p>
                    <p class="mt-0.5 text-[11px] text-slate-500">Nilai Stok Bahan:</p>
                    <p class="text-sm font-extrabold text-[#2657E9]">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</p>
                    <a href="{{ route('admin.recap.export', ['date' => $dateString]) }}"
                       class="mt-3 block w-full rounded-xl bg-[#2657E9] py-2 text-xs font-bold text-white shadow-sm hover:bg-[#1D46C4] transition">
                        Export Rekap CSV
                    </a>
                </div>
            @endif

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar ({{ $isAdmin ? 'Admin' : 'Kasir' }})"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 py-2.5 text-xs font-bold text-rose-600 hover:bg-rose-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span class="sb-label">Keluar ({{ $isAdmin ? 'Admin' : 'Kasir' }})</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- =================================================================== -->
    <!-- MAIN CONTENT AREA                                                   -->
    <!-- =================================================================== -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header Bar (Tanpa Pencarian Produk/Menu) -->
        <header class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200/80 bg-white px-6 py-3.5">
            <div class="flex items-center gap-3">
                <div>
                    <h2 id="header-page-title" class="text-base font-extrabold text-slate-900">Kasir</h2>
                    <p class="text-[11px] text-slate-400">{{ $selectedDate->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>

            <!-- Right Header Controls -->
            <div class="flex items-center gap-4">
                <!-- Logo Toko Kopi Barokah (tampil di halaman Kasir sesuai Figma) -->
                <div id="header-kasir-logo" class="{{ $isAdmin && $activeTab !== 'pos' ? 'hidden' : 'flex' }} items-center">
                    <img src="{{ asset('images/logo-toko-kopi-barokah.png') }}" alt="Toko Kopi Barokah" class="h-9 w-auto object-contain">
                </div>

                @if($isAdmin)
                    <div id="header-admin-controls" class="{{ $activeTab === 'pos' ? 'hidden' : 'flex' }} items-center gap-4">
                        <form action="{{ route('pos.index') }}" method="GET" class="hidden sm:flex items-center gap-2">
                            <input type="hidden" name="tab" id="date-form-tab" value="{{ $activeTab }}">
                            <input type="date" name="date" value="{{ $dateString }}" onchange="this.form.submit()"
                                   class="rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-1.5 text-xs font-semibold text-slate-700 focus:border-[#2657E9] focus:outline-none">
                        </form>

                        <!-- Notification Bell (Low Stock Indicator - Admin Only) -->
                        <button type="button" onclick="switchTab('inventory')" class="relative rounded-xl border border-slate-200/80 bg-[#F7F9FF] p-2 text-slate-600 hover:bg-slate-100 transition" title="Peringatan Stok">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @if($lowAlertTotal > 0)
                                <span class="absolute -right-1 -top-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-extrabold text-white">
                                    {{ $lowAlertTotal }}
                                </span>
                            @endif
                        </button>

                        <!-- User Profile -->
                        <div class="flex items-center gap-2.5">
                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-tr from-[#2657E9] to-blue-400 text-xs font-extrabold text-white shadow-sm">
                                {{ $initials }}
                            </div>
                            <div class="hidden sm:block">
                                <p class="text-xs font-extrabold text-slate-800 leading-tight">{{ $currentUser->name }}</p>
                                <p class="text-[11px] text-slate-400">Administrator</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </header>

        <!-- Flash Notifications -->
        @if(session('success') || session('error') || $errors->any())
            <div class="px-6 pt-4">
                @if(session('success'))
                    <div class="flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800 shadow-sm">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold text-base">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mt-2 flex items-center justify-between rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800 shadow-sm">
                        <span>{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-bold text-base">&times;</button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mt-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                        <ul class="list-disc pl-4">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <!-- Content Wrapper -->
        <div class="p-4 lg:p-5 space-y-4">
            <!-- =============================================================== -->
            <!-- TOP KPI CARDS (Di Kasir hanya 2 kartu; di tab Admin 4 kartu)    -->
            <!-- =============================================================== -->
            <div id="kpi-grid" class="grid grid-cols-1 gap-3 sm:grid-cols-2 {{ $isAdmin && $activeTab !== 'pos' ? 'xl:grid-cols-4' : 'xl:grid-cols-2' }}">
                <!-- Card 1: Penjualan Hari Ini -->
                <div class="flex items-center gap-3.5 rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-sm">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EEF3FF] text-[#2657E9]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400">Penjualan Hari Ini</p>
                        <div class="mt-0.5 flex items-baseline gap-2">
                            <span class="text-lg font-extrabold text-slate-900">Rp {{ number_format($netRevenue, 0, ',', '.') }}</span>
                            <span class="text-[11px] font-bold {{ $revenueDiffPct >= 0 ? 'text-emerald-500' : 'text-rose-500' }}">
                                {{ $revenueDiffPct >= 0 ? '▲' : '▼' }} {{ abs($revenueDiffPct) }}%
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-400">vs kemarin ({{ $itemsSoldCount }} porsi terjual)</p>
                    </div>
                </div>

                <!-- Card 2: Total Pesanan -->
                <div class="flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EEF3FF] text-[#2657E9]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400">Total Pesanan</p>
                        <div class="mt-0.5 flex items-baseline gap-2">
                            <span class="text-lg font-extrabold text-slate-900">{{ $orderCount }}</span>
                        </div>
                        <p class="text-[11px] font-semibold {{ $orderDiffCount >= 0 ? 'text-emerald-500' : 'text-rose-500' }}">
                            {{ $orderDiffCount >= 0 ? '▲ +' . $orderDiffCount : '▼ ' . $orderDiffCount }} dari kemarin
                        </p>
                    </div>
                </div>

                @if($isAdmin)
                    <!-- Card 3: Harga Modal / HPP (Hanya tampil di tab Admin, disembunyikan di Kasir) -->
                    <div class="admin-only-kpi {{ $activeTab === 'pos' ? 'hidden' : 'flex' }} items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EEF3FF] text-[#2657E9]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400">Total Modal (HPP)</p>
                            <div class="mt-0.5 flex items-baseline gap-2">
                                <span class="text-lg font-extrabold text-slate-900">Rp {{ number_format($totalCogs, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-[11px] text-emerald-600 font-semibold">▲ {{ $menus->count() }} menu & {{ $ingredients->count() }} bahan aktif</p>
                        </div>
                    </div>

                    <!-- Card 4: Laba Bersih (Hanya tampil di tab Admin, disembunyikan di Kasir) -->
                    <div class="admin-only-kpi {{ $activeTab === 'pos' ? 'hidden' : 'flex' }} items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400">Laba Bersih Hari Ini</p>
                            <div class="mt-0.5 flex items-baseline gap-2">
                                <span class="text-lg font-extrabold {{ $netProfit >= 0 ? 'text-slate-900' : 'text-rose-600' }}">
                                    Rp {{ number_format($netProfit, 0, ',', '.') }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-400">Laba Kotor: Rp {{ number_format($grossProfit, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- =============================================================== -->
            <!-- TAB 0: DASHBOARD ADMIN (PENDAPATAN 1 BULAN, TOTAL & TOP MENU)   -->
            <!-- =============================================================== -->
            @if($isAdmin)
                <div id="tab-panel-dashboard" class="admin-tab-panel hidden space-y-6">
                    <!-- Filter Bulan Banner -->
                    <div class="flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Ringkasan Performa Bulanan &mdash; {{ $selectedMonth->translatedFormat('F Y') }}</h3>
                            <p class="text-xs text-slate-400">Pantau total pendapatan 1 bulan, total transaksi, HPP, biaya operasional, laba bersih, dan top menu terlaris.</p>
                        </div>
                        <form action="{{ route('admin.index') }}" method="GET" class="flex items-center gap-2">
                            <input type="hidden" name="tab" value="dashboard">
                            <input type="hidden" name="date" value="{{ $dateString }}">
                            <label class="text-xs font-bold text-slate-500">Pilih Bulan:</label>
                            <input type="month" name="month" value="{{ $monthString }}" onchange="this.form.submit()"
                                   class="rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-xs font-bold text-slate-800 focus:border-[#2657E9] focus:outline-none">
                        </form>
                    </div>

                    <!-- 4 Kartu KPI 1 Bulan Penuh -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-slate-400">Total Pendapatan (1 Bulan)</span>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $monthlyRevenueDiffPct >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                    {{ $monthlyRevenueDiffPct >= 0 ? '▲' : '▼' }} {{ abs($monthlyRevenueDiffPct) }}% vs bln lalu
                                </span>
                            </div>
                            <p class="mt-2 text-2xl font-extrabold text-[#2657E9]">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                            <p class="mt-1 text-[11px] text-slate-400">Rata-rata/order: <strong class="text-slate-600">Rp {{ number_format($monthlyAvgOrder, 0, ',', '.') }}</strong></p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                            <span class="text-xs font-semibold text-slate-400">Total Pesanan & Porsi (1 Bulan)</span>
                            <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($monthlyOrdersCount, 0, ',', '.') }} <span class="text-sm font-semibold text-slate-400">Order</span></p>
                            <p class="mt-1 text-[11px] text-slate-500"><strong class="text-emerald-600">{{ number_format($monthlyItemsSold, 0, ',', '.') }} porsi</strong> menu terjual bulan ini</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                            <span class="text-xs font-semibold text-slate-400">Total Modal HPP & Biaya (1 Bulan)</span>
                            <p class="mt-2 text-2xl font-extrabold text-slate-900">Rp {{ number_format($monthlyCogs + $monthlyExpenses, 0, ',', '.') }}</p>
                            <p class="mt-1 text-[11px] text-slate-400">HPP: Rp {{ number_format($monthlyCogs, 0, ',', '.') }} &bull; Biaya: Rp {{ number_format($monthlyExpenses, 0, ',', '.') }}</p>
                        </div>

                        <div class="rounded-2xl border border-[#B8CEFF] bg-[#EEF3FF] p-5 shadow-sm">
                            <span class="text-xs font-bold text-[#2657E9]">Total Laba Bersih (1 Bulan)</span>
                            <p class="mt-2 text-2xl font-extrabold {{ $monthlyNetProfit >= 0 ? 'text-[#2657E9]' : 'text-rose-600' }}">
                                Rp {{ number_format($monthlyNetProfit, 0, ',', '.') }}
                            </p>
                            <p class="mt-1 text-[11px] text-slate-600">
                                Laba Kotor: <strong>Rp {{ number_format($monthlyGrossProfit, 0, ',', '.') }}</strong>
                                ({{ $monthlyRevenue > 0 ? round(($monthlyNetProfit / $monthlyRevenue) * 100, 1) : 0 }}% net margin)
                            </p>
                        </div>
                    </div>

                    <!-- Grid Utama Dashboard: Kiri (Tren 7 Hari + Rincian Keuangan 1 Bulan) & Kanan (Top Menu + Alert Stok) -->
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                        <!-- KIRI (7 cols) -->
                        <div class="lg:col-span-7 space-y-6">
                            <!-- Grafik Batang Tren Pendapatan 7 Hari Terakhir -->
                            @php
                                $maxDayRev = max(1, collect($trend7Days)->max('revenue'));
                            @endphp
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h4 class="text-sm font-extrabold text-slate-900">Tren Pendapatan 7 Hari Terakhir</h4>
                                        <p class="text-[11px] text-slate-400">Perbandingan omzet harian hingga {{ $selectedDate->translatedFormat('d M Y') }}</p>
                                    </div>
                                    <span class="rounded-lg bg-[#EEF3FF] px-2.5 py-1 text-[11px] font-bold text-[#2657E9]">7 Hari</span>
                                </div>

                                <div class="grid grid-cols-7 gap-2 items-end h-44 pt-4">
                                    @foreach($trend7Days as $day)
                                        @php
                                            $pct = $day['revenue'] > 0 ? max(10, round(($day['revenue'] / $maxDayRev) * 100)) : 4;
                                            $isTodayBar = $day['date'] === $dateString;
                                        @endphp
                                        <div class="flex flex-col items-center justify-end h-full gap-1.5">
                                            <span class="text-[10px] font-bold {{ $isTodayBar ? 'text-[#2657E9]' : 'text-slate-400' }}">
                                                {{ $day['revenue'] > 0 ? number_format($day['revenue'] / 1000, 0) . 'k' : '0' }}
                                            </span>
                                            <div class="w-full max-w-[38px] rounded-t-xl transition-all {{ $isTodayBar ? 'bg-[#2657E9] shadow-md shadow-[#2657E9]/25' : 'bg-[#DCE6FF] hover:bg-[#2657E9]/70' }}"
                                                 style="height: {{ $pct }}%"
                                                 title="{{ $day['label'] }}: Rp {{ number_format($day['revenue'], 0, ',', '.') }} ({{ $day['orders_count'] }} order)">
                                            </div>
                                            <span class="text-[10px] font-semibold {{ $isTodayBar ? 'text-slate-900 font-extrabold' : 'text-slate-400' }}">{{ $day['label'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Rincian Keuangan & Metode Pembayaran 1 Bulan -->
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                                <h4 class="text-sm font-extrabold text-slate-900 mb-3">Rincian Total Keuangan Bulan {{ $selectedMonth->translatedFormat('F Y') }}</h4>
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 text-xs">
                                    <div class="rounded-xl border border-slate-200/80 bg-[#F7F9FF] p-4 space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-slate-500">Penjualan Kotor</span>
                                            <span class="font-bold text-slate-800">Rp {{ number_format($monthlyGrossSales, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-slate-500">Total Diskon</span>
                                            <span class="font-bold text-rose-600">- Rp {{ number_format($monthlyDiscount, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-slate-500">Total Modal (HPP)</span>
                                            <span class="font-bold text-slate-700">- Rp {{ number_format($monthlyCogs, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-slate-500">Biaya Operasional</span>
                                            <span class="font-bold text-rose-600">- Rp {{ number_format($monthlyExpenses, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between border-t border-slate-200 pt-2 text-sm font-extrabold text-[#2657E9]">
                                            <span>Laba Bersih 1 Bulan</span>
                                            <span>Rp {{ number_format($monthlyNetProfit, 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                    <div class="rounded-xl border border-slate-200/80 bg-[#F7F9FF] p-4 flex flex-col justify-between space-y-3">
                                        <div class="space-y-2.5">
                                            <p class="font-bold uppercase text-[10px] text-slate-400">Komposisi Pembayaran Bulan Ini</p>
                                            @php
                                                $tunaiPct = $monthlyRevenue > 0 ? round(($monthlyTunai / $monthlyRevenue) * 100) : 0;
                                                $qrisPct = $monthlyRevenue > 0 ? round(($monthlyQris / $monthlyRevenue) * 100) : 0;
                                            @endphp
                                            <div>
                                                <div class="flex justify-between mb-1">
                                                    <span class="font-bold text-slate-700">Tunai ({{ $tunaiPct }}%)</span>
                                                    <span class="font-extrabold text-emerald-600">Rp {{ number_format($monthlyTunai, 0, ',', '.') }}</span>
                                                </div>
                                                <div class="h-2 w-full rounded-full bg-slate-200 overflow-hidden">
                                                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ $tunaiPct }}%"></div>
                                                </div>
                                            </div>

                                            <div>
                                                <div class="flex justify-between mb-1">
                                                    <span class="font-bold text-slate-700">QRIS ({{ $qrisPct }}%)</span>
                                                    <span class="font-extrabold text-[#2657E9]">Rp {{ number_format($monthlyQris, 0, ',', '.') }}</span>
                                                </div>
                                                <div class="h-2 w-full rounded-full bg-slate-200 overflow-hidden">
                                                    <div class="h-full rounded-full bg-[#2657E9]" style="width: {{ $qrisPct }}%"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex justify-between border-t border-slate-200 pt-2 text-[11px] text-slate-500">
                                            <span>Total Nilai Aset Gudang</span>
                                            <strong class="text-slate-800">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- KANAN (5 cols): TOP MENU TERLARIS + STOK MENIPIS -->
                        <div class="lg:col-span-5 space-y-6">
                            <!-- Top Menu Terlaris 1 Bulan -->
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h4 class="text-sm font-extrabold text-slate-900">Top Menu Terlaris</h4>
                                        <p class="text-[11px] text-slate-400">Peringkat menu paling laris bulan {{ $selectedMonth->translatedFormat('F Y') }}</p>
                                    </div>
                                    <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-600">Top {{ $topMenusMonthly->count() }}</span>
                                </div>

                                @php
                                    $maxTopQty = max(1, (int) ($topMenusMonthly->first()->total_qty ?? 1));
                                @endphp
                                <div class="space-y-3.5">
                                    @forelse($topMenusMonthly as $rank => $tm)
                                        @php
                                            $barW = round(($tm->total_qty / $maxTopQty) * 100);
                                        @endphp
                                        <div class="space-y-1.5">
                                            <div class="flex items-center justify-between text-xs">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg text-[11px] font-extrabold {{ $rank === 0 ? 'bg-[#2657E9] text-white' : ($rank === 1 ? 'bg-[#DCE6FF] text-[#2657E9]' : 'bg-slate-100 text-slate-600') }}">
                                                        #{{ $rank + 1 }}
                                                    </span>
                                                    <div class="min-w-0">
                                                        <p class="font-bold text-slate-800 truncate">{{ $tm->menu_name }}</p>
                                                        <p class="text-[10px] text-slate-400">Omzet: Rp {{ number_format($tm->total_sales, 0, ',', '.') }} &bull; Laba: <span class="text-emerald-600 font-semibold">Rp {{ number_format($tm->total_profit, 0, ',', '.') }}</span></p>
                                                    </div>
                                                </div>
                                                <span class="shrink-0 rounded-full bg-[#EEF3FF] px-2.5 py-0.5 text-xs font-extrabold text-[#2657E9]">
                                                    {{ $tm->total_qty }}x
                                                </span>
                                            </div>
                                            <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                                <div class="h-full rounded-full {{ $rank === 0 ? 'bg-[#2657E9]' : 'bg-[#2657E9]/60' }}" style="width: {{ $barW }}%"></div>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="py-8 text-center text-xs text-slate-400">Belum ada penjualan menu pada bulan ini.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Peringatan Stok Menipis -->
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="text-sm font-extrabold text-slate-900">Peringatan Stok Menipis</h4>
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $lowAlertTotal > 0 ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                                        {{ $lowAlertTotal > 0 ? $lowAlertTotal . ' Perlu Restock' : 'Aman' }}
                                    </span>
                                </div>
                                <div class="space-y-2 text-xs max-h-[180px] overflow-y-auto">
                                    @if($lowStockMenus->isEmpty() && $lowStockIngredients->isEmpty())
                                        <p class="rounded-xl bg-emerald-50 p-3 text-emerald-700 font-medium">Semua stok menu & bahan berada di batas aman.</p>
                                    @endif
                                    @foreach($lowStockMenus as $lm)
                                        <div class="flex items-center justify-between rounded-xl border border-rose-200 bg-rose-50 px-3 py-2">
                                            <span class="font-bold text-slate-800">{{ $lm->name }} <span class="text-[10px] text-rose-500">(Menu)</span></span>
                                            <span class="font-extrabold text-rose-600">Sisa {{ $lm->stock }} porsi</span>
                                        </div>
                                    @endforeach
                                    @foreach($lowStockIngredients as $li)
                                        <div class="flex items-center justify-between rounded-xl border border-amber-200 bg-amber-50 px-3 py-2">
                                            <span class="font-bold text-slate-800">{{ $li->name }} <span class="text-[10px] text-amber-600">(Bahan)</span></span>
                                            <span class="font-extrabold text-amber-700">Sisa {{ number_format($li->stock, 0, ',', '.') }} {{ $li->unit }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- =============================================================== -->
            <!-- TAB 1: KASIR (FULL TAKE AWAY, TANPA FILTER & TANPA CARI)        -->
            <!-- =============================================================== -->
            <div id="tab-panel-pos" class="admin-tab-panel">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12 lg:gap-5 items-start">
                    <!-- LEFT: Product Grid -->
                    <div class="md:col-span-7 lg:col-span-8 rounded-2xl border border-slate-200/80 bg-white p-4 lg:p-5 shadow-sm">
                        <div class="mb-3">
                            <h2 class="text-base font-extrabold text-slate-900">Daftar Menu</h2>
                        </div>

                        <div class="grid grid-cols-2 gap-4 lg:grid-cols-3" id="pos-menu-grid">
                            @foreach($menus->where('is_active', true)->values() as $idx => $menu)
                                @php
                                    $isOut = $menu->track_stock && $menu->stock <= 0;
                                    $imgSrc = $menu->photo_url ?: $defaultFoodImages[$idx % count($defaultFoodImages)];
                                @endphp
                                <div class="pos-menu-card group flex flex-col justify-between rounded-2xl border {{ $isOut ? 'border-rose-200 bg-slate-50 opacity-60' : 'border-slate-200/80 bg-white hover:border-[#2657E9] hover:shadow-md cursor-pointer' }} p-4 transition-all"
                                     @if(!$isOut)
                                         onclick="addToCart({
                                             id: {{ $menu->id }},
                                             name: {{ Js::from($menu->name) }},
                                             sku: {{ Js::from($menu->sku) }},
                                             price: {{ (float) $menu->price }},
                                             stock: {{ (int) $menu->stock }},
                                             track_stock: {{ $menu->track_stock ? 'true' : 'false' }},
                                             image: {{ Js::from($imgSrc) }}
                                         })"
                                     @endif
                                >
                                    <div>
                                        <div class="relative mb-3 flex h-40 w-full items-center justify-center overflow-hidden rounded-xl bg-[#F7F9FF]">
                                            <img src="{{ $imgSrc }}" alt="{{ $menu->name }}" class="h-36 w-36 rounded-full object-cover shadow-sm group-hover:scale-105 transition-transform duration-200">
                                            @if($menu->track_stock)
                                                <span class="absolute right-2.5 top-2.5 rounded-full px-2.5 py-0.5 text-xs font-bold {{ $isOut ? 'bg-rose-100 text-rose-600' : ($menu->stock <= $menu->min_stock ? 'bg-amber-100 text-amber-700' : 'bg-white/95 text-slate-700 shadow-sm') }}">
                                                    {{ $isOut ? 'Habis' : $menu->stock . ' porsi' }}
                                                </span>
                                            @endif
                                        </div>

                                        <h3 class="text-sm md:text-base font-extrabold text-slate-800 line-clamp-2 leading-snug group-hover:text-[#2657E9] transition">
                                            {{ $menu->name }}
                                        </h3>
                                    </div>

                                    <div class="mt-3 flex items-center justify-between">
                                        <span class="text-base md:text-lg font-extrabold text-[#2657E9]">
                                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                                        </span>
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#EEF3FF] text-lg font-extrabold text-[#2657E9] group-hover:bg-[#2657E9] group-hover:text-white transition">
                                            +
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- RIGHT: Current Order Panel (Fixed height on tablet/desktop so Subtotal & Charge never need page scroll) -->
                    <div class="md:col-span-5 lg:col-span-4 md:sticky md:top-[76px]">
                        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm flex flex-col md:h-[calc(100vh-185px)] md:max-h-[calc(100vh-92px)] overflow-hidden">
                            <!-- Header (Fixed Top) -->
                            <div class="shrink-0 flex items-center justify-between border-b border-slate-100 pb-2.5">
                                <h2 class="text-sm lg:text-base font-extrabold text-slate-900">Current Order</h2>
                                <button type="button" onclick="clearCart()" title="Kosongkan Pesanan"
                                        class="rounded-lg p-1.5 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Order Items Container (Internal Scroll Only) -->
                            <div id="cart-items-container" class="flex-1 min-h-0 overflow-y-auto divide-y divide-slate-100 pr-1 my-2">
                                <div class="flex flex-col items-center justify-center h-full py-6 text-center text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-300 mb-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    <p class="text-xs font-semibold text-slate-500">Keranjang masih kosong</p>
                                    <p class="text-[11px] text-slate-400">Klik menu di samping untuk menambah</p>
                                </div>
                            </div>

                            <!-- Fixed Bottom Checkout Area (Tanpa Subtotal & Tanpa Uang Diterima) -->
                            <div class="shrink-0 border-t border-slate-200/80 pt-3 space-y-2.5">
                                <input type="text" id="order-notes" placeholder="+ Tambah catatan pesanan (opsional)..."
                                       class="w-full rounded-xl border border-transparent bg-[#F7F9FF] px-3 py-2 text-xs text-slate-600 placeholder-slate-400 focus:border-slate-200 focus:bg-white focus:outline-none">

                                <div class="space-y-1.5 text-xs">
                                    <div class="flex items-center justify-between text-slate-500">
                                        <span>Diskon (Rp)</span>
                                        <input type="number" id="discount-amount" value="0" min="0" step="500" oninput="renderCart()"
                                               class="w-24 rounded-lg border border-slate-200 bg-[#F7F9FF] px-2 py-1 text-right text-xs font-bold text-emerald-600 focus:border-[#2657E9] focus:outline-none">
                                    </div>
                                    <div class="flex justify-between border-t border-slate-100 pt-2 text-base font-extrabold text-slate-900">
                                        <span>Total</span>
                                        <span id="summary-total" class="text-lg text-slate-900">Rp 0</span>
                                    </div>
                                </div>

                                <!-- Payment Method: Tunai & QRIS saja -->
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" onclick="setPaymentMethod('Tunai')" id="pay-btn-Tunai"
                                            class="pay-method-btn rounded-xl border border-[#2657E9] bg-[#EEF3FF] py-2 text-xs font-bold text-[#2657E9] transition">
                                        Tunai
                                    </button>
                                    <button type="button" onclick="setPaymentMethod('QRIS')" id="pay-btn-QRIS"
                                            class="pay-method-btn rounded-xl border border-slate-200 bg-white py-2 text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                                        QRIS
                                    </button>
                                </div>

                                <!-- Primary Charge Button -->
                                <button type="button" id="btn-submit-checkout" onclick="submitCheckout()"
                                        class="flex w-full items-center justify-between rounded-xl bg-[#2657E9] px-5 py-3.5 text-sm font-extrabold text-white shadow-md shadow-[#2657E9]/25 hover:bg-[#1D46C4] active:scale-[0.99] transition">
                                    <span id="charge-btn-label">Charge Rp 0</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =============================================================== -->
            <!-- TAB 1B: LIST ORDERAN / ANTREAN PEMBUATAN (KASIR & ADMIN)        -->
            <!-- =============================================================== -->
            <div id="tab-panel-queue" class="admin-tab-panel hidden space-y-5">
                <!-- Ringkasan Status Antrean -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex items-center justify-between rounded-2xl border border-amber-200 bg-amber-50/70 p-4 shadow-sm">
                        <div>
                            <p class="text-xs font-bold text-amber-700">Belum Dibuat</p>
                            <p class="mt-1 text-2xl font-extrabold text-amber-900">{{ $pendingQueueOrders->count() }} <span class="text-sm font-semibold text-amber-700">Orderan</span></p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500 text-white shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 shadow-sm">
                        <div>
                            <p class="text-xs font-bold text-emerald-700">Sudah Dibuat Hari Ini</p>
                            <p class="mt-1 text-2xl font-extrabold text-emerald-900">{{ $doneQueueOrders->count() }} <span class="text-sm font-semibold text-emerald-700">Orderan</span></p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- 2 Kolom: Kiri (Belum Dibuat - FIFO) & Kanan (Sudah Dibuat) -->
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 items-start">
                    <!-- KIRI: ANTREAN BELUM DIBUAT -->
                    <div class="lg:col-span-7 space-y-3.5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-extrabold text-slate-900">Antrean Belum Dibuat</h3>
                        </div>

                        @forelse($pendingQueueOrders as $ord)
                            @php $isFirst = $loop->first; @endphp
                            <div class="rounded-2xl border {{ $isFirst ? 'border-[#2657E9] bg-white ring-2 ring-[#2657E9]/15' : 'border-slate-200/80 bg-white' }} p-4 shadow-sm transition">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-10 w-10 items-center justify-center rounded-xl text-sm font-extrabold {{ $isFirst ? 'bg-[#2657E9] text-white' : 'bg-[#EEF3FF] text-[#2657E9]' }}">
                                            #{{ $ord->queue_number }}
                                        </span>
                                        <div>
                                            <span class="font-mono text-xs font-extrabold text-slate-900">{{ $ord->invoice_number }}</span>
                                            <p class="mt-0.5 text-[11px] text-slate-400">
                                                Masuk jam <strong class="text-slate-700">{{ $ord->created_at->format('H:i') }} WIB</strong> &bull; {{ $ord->payment_method }} &bull; Rp {{ number_format($ord->total_amount, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <button type="button" onclick="viewPastReceipt({{ $ord->id }})"
                                                class="rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-1.5 text-xs font-bold text-[#2657E9] hover:bg-[#EEF3FF] transition">
                                            Struk
                                        </button>
                                        <form action="{{ route('pos.orders.delete', $ord) }}" method="POST"
                                              onsubmit="return confirm('Hapus orderan {{ $ord->invoice_number }}? Stok akan dikembalikan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-100 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Daftar Item Pesanan -->
                                <div class="my-3 space-y-2">
                                    @foreach($ord->items as $item)
                                        <div class="flex items-center justify-between rounded-xl bg-[#F7F9FF] px-3.5 py-2">
                                            <div class="flex items-center gap-2.5">
                                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#2657E9] text-xs font-extrabold text-white">
                                                    {{ $item->quantity }}x
                                                </span>
                                                <span class="text-sm font-extrabold text-slate-800">{{ $item->menu_name }}</span>
                                            </div>
                                            <span class="text-xs font-semibold text-slate-400">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                @if($ord->notes)
                                    <div class="mb-3 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">
                                        <strong>Catatan:</strong> {{ $ord->notes }}
                                    </div>
                                @endif

                                <form action="{{ route('pos.orders.prep', $ord) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="prep_status" value="done">
                                    <button type="submit"
                                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 py-3 text-sm font-extrabold text-white shadow-sm hover:bg-emerald-700 active:scale-[0.99] transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>Tandai Sudah Dibuat</span>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-10 text-center shadow-sm">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <p class="text-sm font-extrabold text-slate-800">Semua Orderan Sudah Dibuat!</p>
                                <p class="mt-1 text-xs text-slate-400">Belum ada antrean pesanan baru yang menunggu.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- KANAN: SUDAH DIBUAT HARI INI -->
                    <div class="lg:col-span-5 space-y-3.5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-extrabold text-slate-900">Sudah Dibuat</h3>
                            <span class="text-xs font-semibold text-slate-400">Hari ini ({{ today()->format('d/m/Y') }})</span>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-white divide-y divide-slate-100 shadow-sm">
                            @forelse($doneQueueOrders as $ord)
                                <div class="p-4 space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <span class="rounded-lg bg-emerald-100 px-2 py-0.5 text-xs font-extrabold text-emerald-700">#{{ $ord->queue_number }}</span>
                                            <span class="font-mono text-xs font-bold text-slate-700">{{ $ord->invoice_number }}</span>
                                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-600">✓ Selesai</span>
                                        </div>
                                        <span class="text-[11px] text-slate-400">
                                            {{ $ord->prepared_at ? $ord->prepared_at->format('H:i') : $ord->created_at->format('H:i') }} WIB
                                        </span>
                                    </div>

                                    <p class="text-xs font-semibold text-slate-600">
                                        {{ $ord->items->map(fn($i) => $i->quantity . 'x ' . $i->menu_name)->implode(', ') }}
                                    </p>

                                    <div class="flex items-center justify-between pt-1">
                                        <span class="text-xs font-extrabold text-slate-800">Rp {{ number_format($ord->total_amount, 0, ',', '.') }} &bull; {{ $ord->payment_method }}</span>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" onclick="viewPastReceipt({{ $ord->id }})"
                                                    class="rounded-lg border border-slate-200 bg-[#F7F9FF] px-2.5 py-1 text-[11px] font-bold text-[#2657E9] hover:bg-[#EEF3FF]">
                                                Struk
                                            </button>
                                            <form action="{{ route('pos.orders.prep', $ord) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="prep_status" value="pending">
                                                <button type="submit" class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-700 hover:bg-amber-100">
                                                    Belum Dibuat
                                                </button>
                                            </form>
                                            <form action="{{ route('pos.orders.delete', $ord) }}" method="POST"
                                                  onsubmit="return confirm('Hapus orderan {{ $ord->invoice_number }}? Stok akan dikembalikan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-600 hover:bg-rose-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="p-8 text-center text-xs text-slate-400">Belum ada orderan yang ditandai selesai hari ini.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            @if($isAdmin)
                <!-- =============================================================== -->
                <!-- TAB 2: ATUR MENU, STOK MENU, HARGA & UPLOAD FOTO TERKOMPRESI    -->
                <!-- =============================================================== -->
                <div id="tab-panel-menus" class="admin-tab-panel hidden space-y-6">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                        <!-- Form Tambah Menu -->
                        <div class="lg:col-span-4">
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                                <h3 class="text-base font-extrabold text-slate-900">Tambah Menu Baru</h3>
                                <p class="text-xs text-slate-400 mb-4">Foto otomatis diberi nama acak & dikompres ringan untuk Hostinger.</p>

                                <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
                                    @csrf
                                    <div class="grid grid-cols-3 gap-2.5">
                                        <div class="col-span-2">
                                            <label class="block font-bold text-slate-700">Nama Menu *</label>
                                            <input type="text" name="name" required placeholder="Contoh: Es Kopi Susu Aren"
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block font-bold text-slate-700">Kode SKU</label>
                                            <input type="text" name="sku" placeholder="Auto"
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2.5">
                                        <div>
                                            <label class="block font-bold text-[#2657E9]">Harga Jual (Rp) *</label>
                                            <input type="number" name="price" required min="0" step="500" value="18000"
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 font-extrabold text-[#2657E9] focus:border-[#2657E9] focus:bg-white focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block font-bold text-slate-700">Harga Modal / HPP (Rp)</label>
                                            <input type="number" name="cost_price" min="0" step="100" value="8000"
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 font-bold text-slate-700 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2.5">
                                        <div>
                                            <label class="block font-bold text-emerald-600">Stok Porsi *</label>
                                            <input type="number" name="stock" required min="0" value="30"
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 font-bold text-emerald-600 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block font-bold text-slate-700">Min. Stok Alert</label>
                                            <input type="number" name="min_stock" min="0" value="5"
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-700 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block font-bold text-slate-700">Upload Foto Menu (JPG / PNG / WebP)</label>
                                        <input type="file" name="image" accept="image/*"
                                               class="mt-1 block w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-[#2657E9] file:px-3 file:py-1 file:text-xs file:font-bold file:text-white hover:file:bg-indigo-700">
                                        <p class="mt-1 text-[10px] text-slate-400">Otomatis diubah namanya secara acak & dikompres maks 600px.</p>
                                    </div>

                                    <div class="space-y-1.5 rounded-xl border border-slate-200/80 bg-[#F7F9FF] p-3">
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="track_stock" value="1" checked class="rounded border-slate-300 text-[#2657E9]">
                                            <span class="text-slate-600 font-medium">Kurangi stok porsi saat terjual</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="auto_deduct_ingredients" value="1" checked class="rounded border-slate-300 text-[#2657E9]">
                                            <span class="text-slate-600 font-medium">Kurangi stok bahan baku sesuai resep</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-[#2657E9]">
                                            <span class="text-slate-600 font-medium">Tampilkan di halaman Kasir</span>
                                        </label>
                                    </div>

                                    <button type="submit" class="w-full rounded-xl bg-[#2657E9] py-2.5 font-extrabold text-white shadow-sm hover:bg-[#1D46C4] transition">
                                        + Simpan Menu Baru
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Tabel Edit Cepat Menu, Foto, Stok, Harga Jual & Harga Modal -->
                        <div class="lg:col-span-8 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                            <div class="mb-4">
                                <h3 class="text-base font-extrabold text-slate-900">Daftar Menu, Foto, Stok, Harga Jual & Harga Modal</h3>
                                <p class="text-xs text-slate-400">Ubah harga, modal, stok, atau ganti foto lalu klik <strong class="text-[#2657E9]">Simpan</strong>.</p>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead>
                                        <tr class="border-b border-slate-200 text-slate-400">
                                            <th class="pb-3 font-bold">Menu & Foto</th>
                                            <th class="pb-3 font-bold">Harga Jual</th>
                                            <th class="pb-3 font-bold">Modal (HPP)</th>
                                            <th class="pb-3 font-bold">Stok</th>
                                            <th class="pb-3 font-bold text-center">Aktif</th>
                                            <th class="pb-3 font-bold text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach($menus as $idx => $menu)
                                            @php
                                                $formId = 'quick-menu-form-' . $menu->id;
                                                $margin = $menu->price - $menu->cost_price;
                                                $imgSrc = $menu->photo_url ?: $defaultFoodImages[$idx % count($defaultFoodImages)];
                                            @endphp
                                            <tr class="hover:bg-slate-50/80">
                                                <td class="py-3 pr-2">
                                                    <div class="flex items-center gap-2.5">
                                                        <img id="menu-thumb-{{ $menu->id }}" src="{{ $imgSrc }}" alt="{{ $menu->name }}" class="h-10 w-10 shrink-0 rounded-full object-cover border border-slate-200">
                                                        <div>
                                                            <div class="font-bold text-slate-800">{{ $menu->name }}</div>
                                                            <label class="mt-0.5 inline-block cursor-pointer text-[10px] font-bold text-[#2657E9] hover:underline">
                                                                <span class="photo-label">Ganti Foto</span>
                                                                <input type="file" name="image" form="{{ $formId }}" accept="image/*" class="hidden" onchange="previewInlineMenuPhoto(this, 'menu-thumb-{{ $menu->id }}')">
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="py-3 pr-2">
                                                    <input type="number" name="price" form="{{ $formId }}" value="{{ (int) $menu->price }}" min="0" step="500"
                                                           class="w-24 rounded-lg border border-slate-200 bg-[#F7F9FF] px-2 py-1.5 font-extrabold text-[#2657E9] focus:border-[#2657E9] focus:bg-white focus:outline-none">
                                                </td>
                                                <td class="py-3 pr-2">
                                                    <input type="number" name="cost_price" form="{{ $formId }}" value="{{ (int) $menu->cost_price }}" min="0" step="100"
                                                           class="w-24 rounded-lg border border-slate-200 bg-[#F7F9FF] px-2 py-1.5 font-bold text-slate-700 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                                                    <div class="text-[10px] text-emerald-600 font-semibold">Laba: Rp {{ number_format($margin, 0, ',', '.') }}</div>
                                                </td>
                                                <td class="py-3 pr-2">
                                                    <input type="number" name="stock" form="{{ $formId }}" value="{{ $menu->stock }}" min="0"
                                                           class="w-16 rounded-lg border {{ $menu->stock <= $menu->min_stock ? 'border-rose-300 bg-rose-50 text-rose-600' : 'border-slate-200 bg-[#F7F9FF] text-emerald-600' }} px-2 py-1.5 font-extrabold focus:border-[#2657E9] focus:outline-none">
                                                </td>
                                                <td class="py-3 text-center">
                                                    <input type="hidden" name="is_active" form="{{ $formId }}" value="0">
                                                    <input type="checkbox" name="is_active" form="{{ $formId }}" value="1" {{ $menu->is_active ? 'checked' : '' }}
                                                           class="h-4 w-4 rounded border-slate-300 text-[#2657E9]">
                                                </td>
                                                <td class="py-3 text-right">
                                                    <div class="flex items-center justify-end gap-1.5">
                                                        <form id="{{ $formId }}" action="{{ route('admin.menus.quick', $menu) }}" method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="rounded-lg bg-[#2657E9] px-2.5 py-1.5 text-[11px] font-bold text-white hover:bg-[#1D46C4] transition">
                                                                Simpan
                                                            </button>
                                                        </form>

                                                        <button type="button"
                                                                onclick="openEditMenuModal({
                                                                    id: {{ $menu->id }},
                                                                    updateUrl: {{ Js::from(route('admin.menus.update', $menu)) }},
                                                                    name: {{ Js::from($menu->name) }},
                                                                    sku: {{ Js::from($menu->sku) }},
                                                                    price: {{ (int) $menu->price }},
                                                                    cost_price: {{ (int) $menu->cost_price }},
                                                                    stock: {{ (int) $menu->stock }},
                                                                    min_stock: {{ (int) $menu->min_stock }},
                                                                    track_stock: {{ $menu->track_stock ? 'true' : 'false' }},
                                                                    auto_deduct_ingredients: {{ $menu->auto_deduct_ingredients ? 'true' : 'false' }},
                                                                    is_active: {{ $menu->is_active ? 'true' : 'false' }},
                                                                    image: {{ Js::from($imgSrc) }}
                                                                })"
                                                                class="rounded-lg border border-[#B8CEFF] bg-[#EEF3FF] px-2 py-1.5 text-[11px] font-bold text-[#2657E9] hover:bg-[#DCE6FF] transition">
                                                            Edit
                                                        </button>

                                                        <button type="button" onclick="openRecipeForMenu({{ $menu->id }})"
                                                                class="rounded-lg border border-slate-200 bg-[#F7F9FF] px-2 py-1.5 text-[11px] font-semibold text-slate-700 hover:border-[#2657E9] hover:text-[#2657E9] transition">
                                                            Resep
                                                        </button>

                                                        <form action="{{ route('admin.menus.delete', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu {{ $menu->name }}?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2 py-1.5 text-[11px] font-bold text-rose-600 hover:bg-rose-100">
                                                                &times;
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================================================== -->
                <!-- TAB 3: STOK BAHAN & BARANG                                      -->
                <!-- =============================================================== -->
                <div id="tab-panel-inventory" class="admin-tab-panel hidden space-y-6">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                        <div class="lg:col-span-4">
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                                <h3 class="text-base font-extrabold text-slate-900">Tambah Bahan Baku / Barang</h3>
                                <p class="text-xs text-slate-400 mb-4">Catat bahan baku (kopi, susu, ayam, mie) atau kemasan (cup, bowl).</p>

                                <form action="{{ route('admin.ingredients.store') }}" method="POST" class="space-y-3 text-xs">
                                    @csrf
                                    <div class="grid grid-cols-3 gap-2.5">
                                        <div class="col-span-2">
                                            <label class="block font-bold text-slate-700">Nama Bahan / Barang *</label>
                                            <input type="text" name="name" required placeholder="Contoh: Biji Kopi Arabika"
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block font-bold text-slate-700">Kode SKU</label>
                                            <input type="text" name="sku" placeholder="Auto"
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2.5">
                                        <div>
                                            <label class="block font-bold text-slate-700">Kategori *</label>
                                            <select name="category" class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800">
                                                <option value="Bahan Baku">Bahan Baku</option>
                                                <option value="Kemasan & Cup">Kemasan & Cup</option>
                                                <option value="Perlengkapan Kedai">Perlengkapan Kedai</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block font-bold text-slate-700">Satuan Takar *</label>
                                            <select name="unit" class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800">
                                                <option value="gram">gram (gr)</option>
                                                <option value="ml">mililiter (ml)</option>
                                                <option value="pcs">pcs / buah</option>
                                                <option value="porsi">porsi / pack</option>
                                                <option value="kg">kilogram (kg)</option>
                                                <option value="liter">liter (L)</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2.5">
                                        <div>
                                            <label class="block font-bold text-emerald-600">Stok Awal *</label>
                                            <input type="number" name="stock" required min="0" step="0.01" value="1000"
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 font-bold text-emerald-600">
                                        </div>
                                        <div>
                                            <label class="block font-bold text-slate-700">Min. Stok Alert *</label>
                                            <input type="number" name="min_stock" required min="0" step="0.01" value="200"
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-700">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2.5">
                                        <div>
                                            <label class="block font-bold text-[#2657E9]">Modal per Satuan (Rp) *</label>
                                            <input type="number" name="cost_per_unit" required min="0" step="0.01" value="200"
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 font-bold text-[#2657E9]">
                                        </div>
                                        <div>
                                            <label class="block font-bold text-slate-700">Supplier</label>
                                            <input type="text" name="supplier" placeholder="Nama toko..."
                                                   class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-700">
                                        </div>
                                    </div>

                                    <button type="submit" class="w-full rounded-xl bg-[#2657E9] py-2.5 font-extrabold text-white shadow-sm hover:bg-[#1D46C4] transition">
                                        + Simpan Bahan / Barang
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="lg:col-span-8">
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                                <div class="mb-4">
                                    <h3 class="text-base font-extrabold text-slate-900">Daftar Stok Bahan Baku & Barang</h3>
                                    <p class="text-xs text-slate-400">Total Nilai Gudang: <strong class="text-[#2657E9]">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</strong></p>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="w-full text-left text-xs">
                                        <thead>
                                            <tr class="border-b border-slate-200 text-slate-400">
                                                <th class="pb-3 font-bold">Bahan / Barang</th>
                                                <th class="pb-3 font-bold">Stok Tersedia</th>
                                                <th class="pb-3 font-bold">Modal / Satuan</th>
                                                <th class="pb-3 font-bold">Total Nilai</th>
                                                <th class="pb-3 font-bold">Update Stok</th>
                                                <th class="pb-3 font-bold text-right">Hapus</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            @foreach($ingredients as $ing)
                                                @php $isLow = $ing->stock <= $ing->min_stock; @endphp
                                                <tr class="hover:bg-slate-50/80">
                                                    <td class="py-3 pr-2">
                                                        <div class="font-bold text-slate-800">{{ $ing->name }}</div>
                                                        <div class="text-[10px] text-slate-400">{{ $ing->sku }} &bull; {{ $ing->category }}</div>
                                                    </td>
                                                    <td class="py-3 pr-2">
                                                        <span class="font-extrabold {{ $isLow ? 'text-rose-600' : 'text-emerald-600' }}">
                                                            {{ number_format($ing->stock, 0, ',', '.') }} {{ $ing->unit }}
                                                        </span>
                                                        <div class="text-[10px] text-slate-400">Min: {{ number_format($ing->min_stock, 0, ',', '.') }}</div>
                                                    </td>
                                                    <td class="py-3 pr-2 font-bold text-[#2657E9]">
                                                        Rp {{ number_format($ing->cost_per_unit, 0, ',', '.') }} / {{ $ing->unit }}
                                                    </td>
                                                    <td class="py-3 pr-2 font-bold text-slate-800">
                                                        Rp {{ number_format($ing->inventory_value, 0, ',', '.') }}
                                                    </td>
                                                    <td class="py-3 pr-2">
                                                        <form action="{{ route('admin.ingredients.adjust', $ing) }}" method="POST" class="flex flex-wrap items-center gap-1.5">
                                                            @csrf
                                                            <select name="action_type" class="rounded-lg border border-slate-200 bg-[#F7F9FF] px-2 py-1 text-[11px] font-semibold text-slate-700">
                                                                <option value="in">+ Masuk</option>
                                                                <option value="out">- Keluar</option>
                                                                <option value="set">= Opname</option>
                                                            </select>
                                                            <input type="number" name="quantity" required min="0.01" step="0.01" placeholder="Jml"
                                                                   class="w-16 rounded-lg border border-slate-200 bg-[#F7F9FF] px-2 py-1 text-[11px] font-bold text-slate-800">
                                                            <input type="number" name="new_cost_per_unit" min="0" step="0.01" value="{{ $ing->cost_per_unit }}"
                                                                   class="w-20 rounded-lg border border-slate-200 bg-[#F7F9FF] px-2 py-1 text-[11px] font-bold text-[#2657E9]">
                                                            <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-bold text-white hover:bg-emerald-700">
                                                                Update
                                                            </button>
                                                        </form>
                                                    </td>
                                                    <td class="py-3 text-right">
                                                        <form action="{{ route('admin.ingredients.delete', $ing) }}" method="POST" onsubmit="return confirm('Hapus {{ $ing->name }}?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2 py-1 text-[11px] font-bold text-rose-600 hover:bg-rose-100">
                                                                &times;
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================================================== -->
                <!-- TAB 4: HARGA MODAL (HPP) & RESEP MENU                           -->
                <!-- =============================================================== -->
                <div id="tab-panel-costing" class="admin-tab-panel hidden space-y-6">
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                        <div class="mb-4">
                            <h3 class="text-base font-extrabold text-slate-900">Kalkulator Harga Modal (HPP) & Resep Menu</h3>
                            <p class="text-xs text-slate-400">Atur komposisi bahan baku per 1 porsi menu untuk menghitung HPP otomatis dan memotong stok bahan saat transaksi kasir.</p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            @foreach($menus as $menu)
                                @php
                                    $recipeCost = $menu->calculateRecipeCost();
                                    $margin = $menu->price - $menu->cost_price;
                                    $marginPct = $menu->price > 0 ? round(($margin / $menu->price) * 100, 1) : 0;
                                    $existingIngredients = $menu->ingredients->values();
                                @endphp
                                <div id="recipe-card-{{ $menu->id }}" class="rounded-2xl border border-slate-200/80 bg-[#F7F9FF] p-4">
                                    <form action="{{ route('admin.menus.recipe', $menu) }}" method="POST" class="space-y-3 text-xs">
                                        @csrf
                                        @method('PUT')

                                        <div class="flex items-start justify-between border-b border-slate-200 pb-3">
                                            <div>
                                                <h4 class="text-sm font-extrabold text-slate-900">{{ $menu->name }}</h4>
                                                <p class="text-xs font-bold text-[#2657E9]">Harga Jual: Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-[10px] text-slate-400">Modal HPP Aktif</p>
                                                <p class="text-sm font-extrabold text-slate-900">Rp {{ number_format($menu->cost_price, 0, ',', '.') }}</p>
                                                <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">
                                                    Laba: Rp {{ number_format($margin, 0, ',', '.') }} ({{ $marginPct }}%)
                                                </span>
                                            </div>
                                        </div>

                                        <div class="space-y-2">
                                            @for($idx = 0; $idx < max(3, $existingIngredients->count() + 1); $idx++)
                                                @php $selIng = $existingIngredients->get($idx); @endphp
                                                <div class="grid grid-cols-12 gap-2 items-center">
                                                    <div class="col-span-7">
                                                        <select name="recipe[{{ $idx }}][ingredient_id]" class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-700">
                                                            <option value="">-- Pilih Bahan / Kemasan --</option>
                                                            @foreach($ingredients as $ingOption)
                                                                <option value="{{ $ingOption->id }}" {{ $selIng && $selIng->id === $ingOption->id ? 'selected' : '' }}>
                                                                    {{ $ingOption->name }} (Rp {{ number_format($ingOption->cost_per_unit, 0, ',', '.') }}/{{ $ingOption->unit }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-span-3">
                                                        <input type="number" step="0.01" min="0" name="recipe[{{ $idx }}][quantity_used]"
                                                               value="{{ $selIng ? (float) $selIng->pivot->quantity_used : '' }}"
                                                               placeholder="Takaran"
                                                               class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800">
                                                    </div>
                                                    <div class="col-span-2 text-right text-[11px] font-semibold text-slate-500">
                                                        @if($selIng)
                                                            Rp {{ number_format($selIng->cost_per_unit * $selIng->pivot->quantity_used, 0, ',', '.') }}
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                </div>
                                            @endfor
                                        </div>

                                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white p-2.5">
                                            <label class="flex items-center gap-2 cursor-pointer">
                                                <input type="checkbox" name="auto_calc_cost" value="1" {{ $menu->auto_calc_cost ? 'checked' : '' }}
                                                       class="rounded border-slate-300 text-[#2657E9]">
                                                <span class="font-bold text-slate-700">Gunakan Total Resep (Rp {{ number_format($recipeCost, 0, ',', '.') }})</span>
                                            </label>
                                            <div class="flex items-center gap-1">
                                                <span class="text-[11px] text-slate-400">Manual:</span>
                                                <input type="number" name="manual_cost_price" value="{{ (int) $menu->cost_price }}" min="0" step="100"
                                                       class="w-24 rounded-lg border border-slate-200 bg-[#F7F9FF] px-2 py-1 text-xs font-bold text-[#2657E9]">
                                            </div>
                                        </div>

                                        <button type="submit" class="w-full rounded-xl bg-[#2657E9] py-2 text-xs font-bold text-white hover:bg-[#1D46C4] transition">
                                            Simpan Resep & HPP
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- =============================================================== -->
                <!-- TAB 5: REKAPITULASI HARIAN (Tanpa Bagian Uang & Tanpa Pajak)    -->
                <!-- =============================================================== -->
                <div id="tab-panel-recap" class="admin-tab-panel hidden space-y-6">
                    <!-- Ringkasan Laba Rugi Harian -->
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                        <div class="border-b border-slate-100 pb-4">
                            <h3 class="text-base font-extrabold text-slate-900">Rekapitulasi Harian &mdash; {{ $selectedDate->translatedFormat('l, d F Y') }}</h3>
                            <p class="text-xs text-slate-400">Ringkasan pendapatan kasir, modal HPP, pengeluaran operasional, dan laba bersih.</p>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3 text-xs">
                            <div class="rounded-xl border border-slate-200/80 bg-[#F7F9FF] p-4 space-y-2">
                                <p class="font-bold uppercase text-slate-400">1. Penjualan Kasir</p>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Penjualan Kotor ({{ $itemsSoldCount }} item)</span>
                                    <span class="font-bold text-slate-800">Rp {{ number_format($grossSales, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Diskon</span>
                                    <span class="font-bold text-rose-600">- Rp {{ number_format($totalDiscount, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between border-t border-slate-200 pt-2 text-sm font-extrabold text-slate-900">
                                    <span>Total Omzet</span>
                                    <span class="text-[#2657E9]">Rp {{ number_format($netRevenue, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="rounded-xl border border-slate-200/80 bg-[#F7F9FF] p-4 space-y-2">
                                <p class="font-bold uppercase text-slate-400">2. Modal (HPP) & Laba Kotor</p>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Total Omzet</span>
                                    <span class="font-bold text-slate-800">Rp {{ number_format($netRevenue, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Total Harga Modal / HPP</span>
                                    <span class="font-bold text-amber-600">- Rp {{ number_format($totalCogs, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between border-t border-slate-200 pt-2 text-sm font-extrabold text-emerald-600">
                                    <span>Laba Kotor</span>
                                    <span>Rp {{ number_format($grossProfit, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="rounded-xl border border-[#B8CEFF] bg-[#EEF3FF] p-4 space-y-2">
                                <p class="font-bold uppercase text-[#2657E9]">3. Laba Bersih Akhir Hari</p>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Laba Kotor Penjualan</span>
                                    <span class="font-bold text-emerald-600">Rp {{ number_format($grossProfit, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Biaya Operasional</span>
                                    <span class="font-bold text-rose-600">- Rp {{ number_format($totalOperationalExpenses, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between border-t border-[#B8CEFF] pt-2 text-base font-extrabold text-[#2657E9]">
                                    <span>Laba Bersih</span>
                                    <span>Rp {{ number_format($netProfit, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Transaksi & Menu Terlaris -->
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                        <div class="lg:col-span-5 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                            <h3 class="text-sm font-extrabold text-slate-900 mb-3">Penjualan & HPP per Menu ({{ $selectedDate->format('d/m/Y') }})</h3>
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-slate-200 text-slate-400">
                                        <th class="pb-2">Menu</th>
                                        <th class="pb-2 text-center">Qty</th>
                                        <th class="pb-2 text-right">Omzet</th>
                                        <th class="pb-2 text-right">HPP</th>
                                        <th class="pb-2 text-right">Laba</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($topMenusDaily as $tm)
                                        <tr>
                                            <td class="py-2.5 font-bold text-slate-800">{{ $tm->menu_name }}</td>
                                            <td class="py-2.5 text-center font-extrabold text-[#2657E9]">{{ $tm->total_qty }}</td>
                                            <td class="py-2.5 text-right text-slate-700">Rp {{ number_format($tm->total_sales, 0, ',', '.') }}</td>
                                            <td class="py-2.5 text-right text-slate-400">Rp {{ number_format($tm->total_hpp, 0, ',', '.') }}</td>
                                            <td class="py-2.5 text-right font-bold text-emerald-600">Rp {{ number_format($tm->total_profit, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-6 text-center text-slate-400">Belum ada penjualan pada tanggal ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="lg:col-span-7 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                            <h3 class="text-sm font-extrabold text-slate-900 mb-3">Daftar Struk Transaksi ({{ $selectedDate->format('d/m/Y') }})</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead>
                                        <tr class="border-b border-slate-200 text-slate-400">
                                            <th class="pb-2.5">No. Struk</th>
                                            <th class="pb-2.5">Pesanan</th>
                                            <th class="pb-2.5 text-right">Total</th>
                                            <th class="pb-2.5 text-right">Laba</th>
                                            <th class="pb-2.5 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @forelse($dailyOrders as $ord)
                                            <tr class="hover:bg-slate-50">
                                                <td class="py-3 pr-2">
                                                    <div class="font-mono font-bold text-[#2657E9]">{{ $ord->invoice_number }}</div>
                                                    <div class="text-[10px] text-slate-400">{{ $ord->created_at->format('H:i') }} &bull; {{ $ord->payment_method }} &bull; {{ $ord->cashier_name }}</div>
                                                </td>
                                                <td class="py-3 pr-2 max-w-[220px] text-slate-600">
                                                    {{ $ord->items->map(fn($i) => $i->quantity . 'x ' . $i->menu_name)->implode(', ') }}
                                                </td>
                                                <td class="py-3 pr-2 text-right font-extrabold text-slate-900">
                                                    Rp {{ number_format($ord->total_amount, 0, ',', '.') }}
                                                </td>
                                                <td class="py-3 pr-2 text-right font-bold text-emerald-600">
                                                    Rp {{ number_format($ord->gross_profit, 0, ',', '.') }}
                                                </td>
                                                <td class="py-3 text-right">
                                                    <div class="flex items-center justify-end gap-1.5">
                                                        <button type="button" onclick="viewPastReceipt({{ $ord->id }})"
                                                                class="rounded-lg border border-slate-200 bg-[#F7F9FF] px-2 py-1 text-[10px] font-bold text-[#2657E9] hover:bg-[#EEF3FF]">
                                                            Struk
                                                        </button>
                                                        <form action="{{ route('admin.orders.cancel', $ord) }}" method="POST"
                                                              onsubmit="return confirm('Batalkan transaksi {{ $ord->invoice_number }}?')">
                                                            @csrf
                                                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2 py-1 text-[10px] font-bold text-rose-600 hover:bg-rose-100">
                                                                Void
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="py-8 text-center text-slate-400">Belum ada transaksi pada tanggal ini.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================================================== -->
                <!-- TAB 6: BIAYA OPERASIONAL HARIAN                                 -->
                <!-- =============================================================== -->
                <div id="tab-panel-expenses" class="admin-tab-panel hidden space-y-6">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                        <div class="lg:col-span-5 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                            <h3 class="text-base font-extrabold text-slate-900 mb-1">Catat Pengeluaran Operasional</h3>
                            <p class="text-xs text-slate-400 mb-4">Input biaya listrik, es batu, gas, atau belanja harian kedai.</p>

                            <form action="{{ route('admin.expenses.store') }}" method="POST" class="space-y-3 text-xs">
                                @csrf
                                <input type="hidden" name="expense_date" value="{{ $dateString }}">
                                <div>
                                    <label class="block font-bold text-slate-700">Keterangan Pengeluaran *</label>
                                    <input type="text" name="title" required placeholder="Contoh: Beli Es Batu & Gas LPG"
                                           class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800">
                                </div>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label class="block font-bold text-slate-700">Kategori</label>
                                        <select name="category" class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800">
                                            <option value="Operasional">Operasional Kedai</option>
                                            <option value="Belanja Bahan">Belanja Bahan</option>
                                            <option value="Gaji / Upah">Gaji / Upah</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-rose-600">Nominal (Rp) *</label>
                                        <input type="number" name="amount" required min="0" step="500" placeholder="50000"
                                               class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 font-bold text-rose-600">
                                    </div>
                                </div>
                                <button type="submit" class="w-full rounded-xl bg-[#2657E9] py-2.5 font-extrabold text-white hover:bg-[#1D46C4] transition">
                                    + Simpan Pengeluaran
                                </button>
                            </form>
                        </div>

                        <div class="lg:col-span-7 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                            <h3 class="text-base font-extrabold text-slate-900 mb-3">Daftar Pengeluaran ({{ $selectedDate->format('d/m/Y') }})</h3>
                            <div class="divide-y divide-slate-100 text-xs">
                                @forelse($dailyExpenses as $exp)
                                    <div class="flex items-center justify-between py-3">
                                        <div>
                                            <p class="font-bold text-slate-800">{{ $exp->title }}</p>
                                            <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-500">{{ $exp->category }}</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="font-extrabold text-rose-600">- Rp {{ number_format($exp->amount, 0, ',', '.') }}</span>
                                            <form action="{{ route('admin.expenses.delete', $exp) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2 py-1 text-rose-600 hover:bg-rose-100 font-bold">&times;</button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <p class="py-8 text-center text-slate-400">Belum ada pengeluaran tercatat pada tanggal ini.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================================================== -->
                <!-- TAB 7: KELOLA USER (ADMIN & KASIR)                              -->
                <!-- =============================================================== -->
                <div id="tab-panel-users" class="admin-tab-panel hidden space-y-6">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                        <div class="lg:col-span-5 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                            <h3 class="text-base font-extrabold text-slate-900 mb-1">Tambah Akun Admin / Kasir</h3>
                            <p class="text-xs text-slate-400 mb-4">Akun <strong>Kasir</strong> hanya memiliki akses ke halaman Kasir saja.</p>

                            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3 text-xs">
                                @csrf
                                <div>
                                    <label class="block font-bold text-slate-700">Nama Lengkap *</label>
                                    <input type="text" name="name" required placeholder="Contoh: Kasir Shift Pagi"
                                           class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700">Email Login *</label>
                                    <input type="email" name="email" required placeholder="kasir2@kedai.id"
                                           class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800">
                                </div>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label class="block font-bold text-slate-700">Password *</label>
                                        <input type="password" name="password" required minlength="6" placeholder="Min. 6 karakter"
                                               class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700">Hak Akses *</label>
                                        <select name="role" class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 font-bold text-slate-800">
                                            <option value="cashier">Kasir (Hanya Kasir)</option>
                                            <option value="admin">Admin (Akses Penuh)</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="w-full rounded-xl bg-[#2657E9] py-2.5 font-extrabold text-white hover:bg-[#1D46C4] transition">
                                    + Buat Akun User
                                </button>
                            </form>
                        </div>

                        <div class="lg:col-span-7 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                            <h3 class="text-base font-extrabold text-slate-900 mb-3">Daftar Akun Pengguna</h3>
                            <div class="divide-y divide-slate-100 text-xs">
                                @foreach($users as $u)
                                    <div class="flex items-center justify-between py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 items-center justify-center rounded-full {{ $u->role === 'admin' ? 'bg-[#EEF3FF] text-[#2657E9]' : 'bg-emerald-50 text-emerald-600' }} font-extrabold">
                                                {{ strtoupper(substr($u->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800">{{ $u->name }}</p>
                                                <p class="text-[11px] text-slate-400">{{ $u->email }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $u->role === 'admin' ? 'bg-[#DCE6FF] text-[#2657E9]' : 'bg-emerald-100 text-emerald-700' }}">
                                                {{ $u->role === 'admin' ? 'Admin' : 'Kasir' }}
                                            </span>
                                            @if($u->id !== $currentUser->id)
                                                <form action="{{ route('admin.users.delete', $u) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2 py-1 text-rose-600 hover:bg-rose-100 font-bold">&times;</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- =================================================================== -->
<!-- MODAL EDIT MENU LENGKAP (ADMIN)                                     -->
<!-- =================================================================== -->
@if($isAdmin)
<div id="edit-menu-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm no-print">
    <div class="relative w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Edit Menu Kedai</h3>
                <p class="text-xs text-slate-400">Ubah nama, harga, stok, atau ganti foto menu.</p>
            </div>
            <button type="button" onclick="closeEditMenuModal()" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 text-xl leading-none">&times;</button>
        </div>

        <form id="edit-menu-form" action="" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf

            <!-- Preview & Upload Foto Baru -->
            <div class="flex items-center gap-4 rounded-xl border border-slate-200/80 bg-[#F7F9FF] p-3">
                <img id="edit-menu-preview" src="" alt="Preview Foto Menu" class="h-16 w-16 shrink-0 rounded-full object-cover border border-slate-200 bg-white">
                <div class="flex-1 min-w-0">
                    <label class="block font-bold text-slate-700">Ganti Foto Menu (JPG / PNG / WebP)</label>
                    <input type="file" id="edit-menu-image-input" name="image" accept="image/*" onchange="previewEditModalPhoto(this)"
                           class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-600 file:mr-2.5 file:rounded-md file:border-0 file:bg-[#2657E9] file:px-2.5 file:py-1 file:text-[11px] file:font-bold file:text-white hover:file:bg-[#1D46C4]">
                    <label class="mt-1.5 inline-flex items-center gap-1.5 cursor-pointer text-[11px] text-rose-600 font-semibold">
                        <input type="checkbox" id="edit-menu-remove-image" name="remove_image" value="1" class="rounded border-slate-300 text-rose-600">
                        <span>Hapus foto saat ini</span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2.5">
                <div class="col-span-2">
                    <label class="block font-bold text-slate-700">Nama Menu *</label>
                    <input type="text" id="edit-menu-name" name="name" required
                           class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Kode SKU *</label>
                    <input type="text" id="edit-menu-sku" name="sku" required
                           class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-800 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block font-bold text-[#2657E9]">Harga Jual (Rp) *</label>
                    <input type="number" id="edit-menu-price" name="price" required min="0" step="500"
                           class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 font-extrabold text-[#2657E9] focus:border-[#2657E9] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Harga Modal / HPP (Rp) *</label>
                    <input type="number" id="edit-menu-cost" name="cost_price" required min="0" step="100"
                           class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 font-bold text-slate-700 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block font-bold text-emerald-600">Stok Porsi *</label>
                    <input type="number" id="edit-menu-stock" name="stock" required min="0"
                           class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 font-bold text-emerald-600 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Min. Stok Alert</label>
                    <input type="number" id="edit-menu-min-stock" name="min_stock" min="0"
                           class="mt-1 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3 py-2 text-slate-700 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                </div>
            </div>

            <div class="space-y-1.5 rounded-xl border border-slate-200/80 bg-[#F7F9FF] p-3">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="edit-menu-track-stock" name="track_stock" value="1" class="rounded border-slate-300 text-[#2657E9]">
                    <span class="text-slate-600 font-medium">Kurangi stok porsi saat terjual</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="edit-menu-auto-deduct" name="auto_deduct_ingredients" value="1" class="rounded border-slate-300 text-[#2657E9]">
                    <span class="text-slate-600 font-medium">Kurangi stok bahan baku sesuai resep</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="edit-menu-is-active" name="is_active" value="1" class="rounded border-slate-300 text-[#2657E9]">
                    <span class="text-slate-600 font-medium">Tampilkan di halaman Kasir</span>
                </label>
            </div>

            <div class="flex gap-2.5 pt-2">
                <button type="button" onclick="closeEditMenuModal()"
                        class="flex-1 rounded-xl border border-slate-200 bg-slate-100 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-200 transition">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 rounded-xl bg-[#2657E9] py-2.5 text-xs font-extrabold text-white shadow-sm hover:bg-[#1D46C4] transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- =================================================================== -->
<!-- MODAL STRUK PEMBAYARAN (RECEIPT MODAL - Full Take Away, Tanpa Pajak)-->
<!-- =================================================================== -->
<div id="receipt-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm">
    <div class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
        <div id="printable-area" class="rounded-xl border border-slate-200 bg-white p-5 text-slate-900 font-mono text-xs">
            <div class="text-center border-b border-dashed border-slate-300 pb-3">
                <img src="{{ asset('images/logo-tkb.png') }}" alt="TKB Coffee & Drink" class="mx-auto mb-1.5 h-10 w-auto object-contain">
                <h3 class="text-base font-extrabold tracking-tight text-slate-950">TKB COFFEE & DRINK</h3>
                <p class="text-[11px] text-slate-500">Struk Pembayaran &bull; Take Away</p>
                <p class="text-[11px] text-slate-400" id="rcp-datetime">-</p>
            </div>

            <div class="py-2.5 border-b border-dashed border-slate-300 space-y-1 text-[11px]">
                <div class="flex justify-between">
                    <span>No. Struk:</span>
                    <span class="font-bold" id="rcp-invoice">-</span>
                </div>
                <div class="flex justify-between">
                    <span>Kasir:</span>
                    <span id="rcp-cashier">-</span>
                </div>
                <div class="flex justify-between">
                    <span>Metode Bayar:</span>
                    <span class="font-bold" id="rcp-payment">-</span>
                </div>
            </div>

            <div id="rcp-items" class="py-2.5 border-b border-dashed border-slate-300 space-y-2 text-[11px]"></div>

            <div class="pt-2.5 space-y-1 text-[11px]">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span id="rcp-subtotal">Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span>Diskon</span>
                    <span id="rcp-discount">- Rp 0</span>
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

            <div class="mt-4 border-t border-dashed border-slate-300 pt-3 text-center text-[10px] text-slate-400">
                <p>Terima kasih telah berbelanja!</p>
            </div>
        </div>

        <div class="mt-5 flex gap-3 no-print">
            <button type="button" onclick="window.print()"
                    class="flex-1 rounded-xl bg-[#2657E9] py-2.5 text-xs font-extrabold text-white hover:bg-[#1D46C4] transition">
                Cetak Struk
            </button>
            <button type="button" onclick="closeReceiptModal()"
                    class="flex-1 rounded-xl border border-slate-200 bg-slate-100 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-200 transition">
                Selesai / Transaksi Baru
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const IS_ADMIN = @json($isAdmin);
    let cart = [];
    let paymentMethod = 'Tunai';
    let reloadAfterReceipt = false;

    const TAB_TITLES = {
        dashboard: 'Dashboard Analitik Bulanan',
        pos: 'Kasir',
        queue: 'List Orderan',
        menus: 'Atur Menu, Foto, Stok & Harga',
        inventory: 'Stok Bahan & Barang',
        costing: 'Harga Modal (HPP) & Resep',
        recap: 'Rekapitulasi Harian',
        expenses: 'Biaya Operasional Harian',
        users: 'Kelola Akun Admin & Kasir'
    };

    function formatRupiah(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function toggleSidebar() {
        const sb = document.getElementById('app-sidebar');
        if (!sb) return;
        const isCollapsed = sb.classList.toggle('sidebar-collapsed');
        try {
            localStorage.setItem('tkb_sidebar_collapsed', isCollapsed ? '1' : '0');
        } catch (e) {}
    }

    function switchTab(tabName) {
        if (!IS_ADMIN && tabName !== 'pos' && tabName !== 'queue') {
            tabName = 'pos';
        }

        document.querySelectorAll('.admin-tab-panel').forEach(p => p.classList.add('hidden'));
        const activePanel = document.getElementById('tab-panel-' + tabName);
        if (activePanel) activePanel.classList.remove('hidden');

        document.querySelectorAll('.admin-tab-btn').forEach(btn => {
            btn.className = 'admin-tab-btn w-full flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition';
        });

        const activeBtn = document.getElementById('tab-btn-' + tabName);
        if (activeBtn) {
            activeBtn.className = 'admin-tab-btn w-full flex items-center justify-between rounded-xl bg-[#EEF3FF] px-3.5 py-2.5 text-sm font-extrabold text-[#2657E9] transition';
        }

        // Di tab Dashboard & List Orderan, KPI harian disembunyikan.
        // Di bagian Kasir (tab 'pos'), sembunyikan Total Modal & Laba Bersih.
        const kpiGrid = document.getElementById('kpi-grid');
        if (kpiGrid) {
            if (tabName === 'dashboard' || tabName === 'queue') {
                kpiGrid.classList.add('hidden');
            } else {
                kpiGrid.classList.remove('hidden');
                if (IS_ADMIN && tabName !== 'pos') {
                    kpiGrid.classList.remove('xl:grid-cols-2');
                    kpiGrid.classList.add('xl:grid-cols-4');
                } else {
                    kpiGrid.classList.remove('xl:grid-cols-4');
                    kpiGrid.classList.add('xl:grid-cols-2');
                }
            }
        }
        document.querySelectorAll('.admin-only-kpi').forEach(el => {
            if (tabName === 'pos') {
                el.classList.add('hidden');
                el.classList.remove('flex');
            } else {
                el.classList.remove('hidden');
                el.classList.add('flex');
            }
        });

        // Toggle header kanan: Logo Toko Kopi Barokah di Kasir/List Orderan (atau selalu utk user Kasir) vs Admin Controls di tab Admin
        const kasirLogoEl = document.getElementById('header-kasir-logo');
        const adminCtrlEl = document.getElementById('header-admin-controls');
        const showKasirLogo = !IS_ADMIN || tabName === 'pos' || tabName === 'queue';
        if (kasirLogoEl) {
            if (showKasirLogo) {
                kasirLogoEl.classList.remove('hidden');
                kasirLogoEl.classList.add('flex');
            } else {
                kasirLogoEl.classList.add('hidden');
                kasirLogoEl.classList.remove('flex');
            }
        }
        if (adminCtrlEl) {
            if (showKasirLogo) {
                adminCtrlEl.classList.add('hidden');
                adminCtrlEl.classList.remove('flex');
            } else {
                adminCtrlEl.classList.remove('hidden');
                adminCtrlEl.classList.add('flex');
            }
        }

        const titleEl = document.getElementById('header-page-title');
        if (titleEl && TAB_TITLES[tabName]) {
            titleEl.textContent = TAB_TITLES[tabName];
        }

        const tabInput = document.getElementById('date-form-tab');
        if (tabInput) tabInput.value = tabName;

        const url = new URL(window.location);
        url.searchParams.set('tab', tabName);
        window.history.replaceState({}, '', url);
    }

    function openRecipeForMenu(menuId) {
        if (!IS_ADMIN) return;
        switchTab('costing');
        const el = document.getElementById('recipe-card-' + menuId);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            el.classList.add('ring-2', 'ring-[#2657E9]');
            setTimeout(() => el.classList.remove('ring-2', 'ring-[#2657E9]'), 2500);
        }
    }

    function previewInlineMenuPhoto(input, thumbId) {
        const label = input.parentElement?.querySelector('.photo-label');
        if (input.files && input.files[0]) {
            if (label) label.textContent = 'Foto siap disimpan ✓';
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = document.getElementById(thumbId);
                if (img) img.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function openEditMenuModal(menu) {
        const modal = document.getElementById('edit-menu-modal');
        if (!modal) return;
        document.getElementById('edit-menu-form').action = menu.updateUrl;
        document.getElementById('edit-menu-name').value = menu.name || '';
        document.getElementById('edit-menu-sku').value = menu.sku || '';
        document.getElementById('edit-menu-price').value = menu.price ?? 0;
        document.getElementById('edit-menu-cost').value = menu.cost_price ?? 0;
        document.getElementById('edit-menu-stock').value = menu.stock ?? 0;
        document.getElementById('edit-menu-min-stock').value = menu.min_stock ?? 5;
        document.getElementById('edit-menu-track-stock').checked = Boolean(menu.track_stock);
        document.getElementById('edit-menu-auto-deduct').checked = Boolean(menu.auto_deduct_ingredients);
        document.getElementById('edit-menu-is-active').checked = Boolean(menu.is_active);
        document.getElementById('edit-menu-preview').src = menu.image || '';
        document.getElementById('edit-menu-image-input').value = '';
        document.getElementById('edit-menu-remove-image').checked = false;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditMenuModal() {
        const modal = document.getElementById('edit-menu-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function previewEditModalPhoto(input) {
        if (input.files && input.files[0]) {
            document.getElementById('edit-menu-remove-image').checked = false;
            const reader = new FileReader();
            reader.onload = (e) => {
                document.getElementById('edit-menu-preview').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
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
                image: menu.image,
                quantity: 1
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

    function removeCartItem(menuId) {
        cart = cart.filter(i => i.id !== menuId);
        renderCart(true);
    }

    function clearCart() {
        cart = [];
        document.getElementById('discount-amount').value = 0;
        document.getElementById('order-notes').value = '';
        renderCart();
    }

    function calculateTotals() {
        const subtotal = cart.reduce((acc, item) => acc + (item.price * item.quantity), 0);
        const rawDiscount = Number(document.getElementById('discount-amount').value || 0);
        const discount = Math.min(Math.max(0, rawDiscount), subtotal);
        const total = Math.max(0, subtotal - discount);
        return { subtotal, discount, total };
    }

    function renderCart(autoSyncPaid = false) {
        const container = document.getElementById('cart-items-container');

        if (cart.length === 0) {
            container.innerHTML = `
                <div class="flex flex-col items-center justify-center py-12 text-center text-slate-400">
                    <p class="text-xs font-semibold text-slate-500">Keranjang masih kosong</p>
                    <p class="text-[11px] text-slate-400">Klik menu di samping untuk menambah pesanan</p>
                </div>
            `;
        } else {
            container.innerHTML = cart.map(item => `
                <div class="flex items-center justify-between gap-3 py-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="${item.image}" alt="${item.name}" class="h-11 w-11 shrink-0 rounded-full object-cover border border-slate-200 shadow-sm">
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold text-slate-800 truncate">${item.name}</p>
                            <p class="text-xs font-bold text-slate-500">${formatRupiah(item.price)}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <div class="flex items-center rounded-lg border border-slate-200 bg-[#F7F9FF] px-1 py-0.5">
                            <button type="button" onclick="updateCartQty(${item.id}, -1)"
                                    class="px-2 py-0.5 text-xs font-bold text-slate-500 hover:text-slate-900">&minus;</button>
                            <span class="w-6 text-center text-xs font-extrabold text-slate-800">${item.quantity}</span>
                            <button type="button" onclick="updateCartQty(${item.id}, 1)"
                                    class="px-2 py-0.5 text-xs font-bold text-slate-500 hover:text-[#2657E9]">+</button>
                        </div>

                        <button type="button" onclick="removeCartItem(${item.id})"
                                class="text-rose-400 hover:text-rose-600 p-1" title="Hapus">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        const { total } = calculateTotals();
        document.getElementById('summary-total').textContent = formatRupiah(total);
        document.getElementById('charge-btn-label').textContent = 'Charge ' + formatRupiah(total);
    }

    function setPaymentMethod(method) {
        paymentMethod = method;
        document.querySelectorAll('.pay-method-btn').forEach(btn => {
            btn.className = 'pay-method-btn rounded-xl border border-slate-200 bg-white py-2 text-xs font-semibold text-slate-500 hover:text-slate-800 transition';
        });
        const active = document.getElementById('pay-btn-' + method);
        if (active) {
            active.className = 'pay-method-btn rounded-xl border border-[#2657E9] bg-[#EEF3FF] py-2 text-xs font-bold text-[#2657E9] transition';
        }
    }

    async function submitCheckout() {
        if (cart.length === 0) {
            alert('Pilih minimal 1 menu terlebih dahulu!');
            return;
        }

        const { total } = calculateTotals();
        const btn = document.getElementById('btn-submit-checkout');
        btn.disabled = true;

        try {
            const payload = {
                payment_method: paymentMethod,
                discount_amount: Number(document.getElementById('discount-amount').value || 0),
                paid_amount: total,
                notes: document.getElementById('order-notes').value || null,
                items: cart.map(i => ({
                    menu_id: i.id,
                    quantity: i.quantity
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

            reloadAfterReceipt = true;
            populateAndShowReceipt(data.order);
            clearCart();
        } catch (err) {
            alert(err.message);
        } finally {
            btn.disabled = false;
        }
    }

    function populateAndShowReceipt(order) {
        document.getElementById('rcp-invoice').textContent = order.invoice_number;
        document.getElementById('rcp-datetime').textContent = new Date(order.created_at).toLocaleString('id-ID');
        document.getElementById('rcp-cashier').textContent = order.cashier_name || '-';
        document.getElementById('rcp-payment').textContent = order.payment_method;

        const itemsHtml = (order.items || []).map(item => `
            <div>
                <div class="flex justify-between font-bold">
                    <span>${item.menu_name}</span>
                    <span>${formatRupiah(item.subtotal)}</span>
                </div>
                <div class="text-[10px] text-slate-500">${item.quantity} x ${formatRupiah(item.unit_price)}</div>
            </div>
        `).join('');
        document.getElementById('rcp-items').innerHTML = itemsHtml;

        document.getElementById('rcp-subtotal').textContent = formatRupiah(order.subtotal);
        document.getElementById('rcp-discount').textContent = '- ' + formatRupiah(order.discount_amount);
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
        if (reloadAfterReceipt) {
            window.location.reload();
        }
    }

    async function viewPastReceipt(orderId) {
        try {
            const res = await fetch(`/kasir/orders/${orderId}`);
            const data = await res.json();
            if (data.success) {
                reloadAfterReceipt = false;
                populateAndShowReceipt(data.order);
            }
        } catch (e) {
            alert('Gagal memuat struk.');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        try {
            if (localStorage.getItem('tkb_sidebar_collapsed') === '1') {
                document.getElementById('app-sidebar')?.classList.add('sidebar-collapsed');
            }
        } catch (e) {}
        const initialTab = @json($activeTab);
        switchTab(initialTab);

        // Otomatis refresh & kosongkan List Orderan saat pergantian hari (lewat 00:00)
        const loadedDayKey = new Date().toLocaleDateString('en-CA');
        setInterval(() => {
            const nowDayKey = new Date().toLocaleDateString('en-CA');
            if (nowDayKey !== loadedDayKey) {
                window.location.reload();
            }
        }, 60000);
    });
</script>
@endpush
