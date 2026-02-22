@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-500 mt-1">Selamat datang kembali, {{ Auth::user()->name }}!</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-[1.5rem] shadow-sm flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-purple-100 text-[#4F00FF] flex items-center justify-center">
            <span uk-icon="icon: cart; ratio: 1.5"></span>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Total Pesanan</p>
            <h3 class="text-2xl font-bold text-gray-800">{{ \App\Models\Order::count() }}</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-[1.5rem] shadow-sm flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-green-100 text-green-600 flex items-center justify-center">
            <span uk-icon="icon: credit-card; ratio: 1.5"></span>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Total Pendapatan</p>
            <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format(\App\Models\Order::sum('total_amount'), 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-[1.5rem] shadow-sm flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center">
            <span uk-icon="icon: tag; ratio: 1.5"></span>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Menu Aktif</p>
            <h3 class="text-2xl font-bold text-gray-800">{{ \App\Models\Product::where('is_available', true)->count() }}</h3>
        </div>
    </div>
</div>
@endsection
