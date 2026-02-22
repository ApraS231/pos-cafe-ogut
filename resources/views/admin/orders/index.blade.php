@extends('layouts.admin')

@section('content')
<div class="mb-10">
    <h2 class="text-[#4F00FF] font-bold text-sm mb-1">Reports</h2>
    <h1 class="text-3xl font-bold text-gray-800">Log Transaksi</h1>
</div>

<div class="bg-white rounded-[2rem] shadow-sm p-8">
    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-400 border-b border-gray-100">
                <th class="pb-4 font-medium">Order ID</th>
                <th class="pb-4 font-medium">Pelanggan</th>
                <th class="pb-4 font-medium">Rincian Pembelian</th>
                <th class="pb-4 font-medium">Metode</th>
                <th class="pb-4 font-medium text-right">Total Nominal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($orders as $order)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="py-5">
                    <p class="font-bold text-gray-800 text-lg">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</p>
                    <p class="text-sm text-gray-400">{{ $order->created_at->format('d M, H:i') }}</p>
                </td>
                <td class="py-5">
                    <p class="font-bold text-gray-800">{{ $order->customer_name }}</p>
                    <p class="text-sm text-gray-400 flex items-center gap-1"><span uk-icon="icon: whatsapp; ratio: 0.7"></span> {{ $order->customer_wa ?? 'Tidak ada No WA' }}</p>
                </td>
                <td class="py-5">
                    <div class="flex flex-col gap-1">
                        @foreach($order->orderItems as $item)
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-sm font-medium inline-block w-max">
                                {{ $item->quantity }}x {{ $item->product->name }}
                            </span>
                        @endforeach
                    </div>
                </td>
                <td class="py-5">
                    @if($order->payment_method == 'qris')
                        <span class="bg-purple-50 text-[#4F00FF] px-4 py-2 rounded-xl text-sm font-bold uppercase">QRIS</span>
                    @else
                        <span class="bg-gray-100 text-gray-600 px-4 py-2 rounded-xl text-sm font-bold uppercase">TUNAI</span>
                    @endif
                </td>
                <td class="py-5 text-right">
                    <span class="text-xl font-bold text-gray-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-10 text-center text-gray-400 font-medium">Belum ada transaksi terekam.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="pt-6 mt-2 border-t border-gray-100">
        {{ $orders->links() }}
    </div>
</div>
@endsection
