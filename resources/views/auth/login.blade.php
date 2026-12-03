@extends('layouts.app')

@section('title', 'Masuk - TKB Coffee & Drink POS')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-[#F5F8FF] px-4 py-12">
    <div class="w-full max-w-md">
        <!-- Brand Header -->
        <div class="mb-6 flex flex-col items-center text-center">
            <img src="{{ asset('images/logo-tkb.png') }}" alt="TKB Coffee & Drink" class="h-24 w-auto object-contain">
            <p class="mt-2 text-xs font-semibold text-slate-500">POS System</p>
        </div>

        <!-- Login Card -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm">
            @if(session('success'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-semibold text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-800">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="email@gmail.com"
                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-800">Password</label>
                    <input type="password" name="password" required placeholder="••••••••"
                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-[#F7F9FF] px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#2657E9] focus:bg-white focus:outline-none">
                </div>

                <div class="pt-1">
                    <button type="submit"
                            class="w-full rounded-xl bg-[#2657E9] py-3 text-sm font-extrabold text-white shadow-md shadow-[#2657E9]/25 hover:bg-[#1D46C4] active:scale-[0.99] transition">
                        Masuk ke Sistem
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
