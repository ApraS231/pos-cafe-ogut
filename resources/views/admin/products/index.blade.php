@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-[#4F00FF] font-bold text-sm mb-1">Items</h2>
        <h1 class="text-3xl font-bold text-gray-800">Manajemen Menu</h1>
    </div>
    <a href="{{ route('admin.products.create') }}" class="bg-[#4F00FF] hover:bg-[#3d00cc] text-white px-8 py-3.5 rounded-2xl font-bold shadow-md transition-all active:scale-95">
        + Tambah Menu
    </a>
</div>

@if(session('success'))
    <div class="bg-green-50 text-green-600 p-5 rounded-2xl mb-8 font-bold flex items-center gap-3">
        <span uk-icon="check"></span> {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-[2rem] shadow-sm p-8">
    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-400 border-b border-gray-100">
                <th class="pb-4 font-medium">Nama Menu</th>
                <th class="pb-4 font-medium">Kategori</th>
                <th class="pb-4 font-medium">Harga</th>
                <th class="pb-4 font-medium">Status</th>
                <th class="pb-4 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($products as $product)
            <tr class="group">
                <td class="py-5 font-bold text-gray-800 flex items-center gap-4">
                    <div class="w-12 h-12 bg-gray-100 rounded-xl overflow-hidden shrink-0">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($product->name) }}&background=random" class="w-full h-full object-cover">
                    </div>
                    {{ $product->name }}
                </td>
                <td class="py-5 text-gray-500 font-medium">
                    <span class="bg-gray-100 px-4 py-1.5 rounded-full text-sm">{{ $product->category ?? 'Umum' }}</span>
                </td>
                <td class="py-5 text-gray-800 font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td class="py-5">
                    @if($product->is_available)
                        <span class="text-green-500 font-bold flex items-center gap-2"><div class="w-2 h-2 rounded-full bg-green-500"></div> Tersedia</span>
                    @else
                        <span class="text-red-400 font-bold flex items-center gap-2"><div class="w-2 h-2 rounded-full bg-red-400"></div> Habis</span>
                    @endif
                </td>
                <td class="py-5 text-right">
                    <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="w-10 h-10 bg-gray-50 text-gray-500 hover:bg-yellow-50 hover:text-yellow-500 rounded-xl flex items-center justify-center transition-colors">
                            <span uk-icon="icon: file-edit; ratio: 0.8"></span>
                        </a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                            @csrf @method('DELETE')
                            <button class="w-10 h-10 bg-gray-50 text-gray-500 hover:bg-red-50 hover:text-red-500 rounded-xl flex items-center justify-center transition-colors">
                                <span uk-icon="icon: trash; ratio: 0.8"></span>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-10 text-center text-gray-400 font-medium">Belum ada menu, yuk tambah!</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="pt-6 mt-2 border-t border-gray-100">
        {{ $products->links() }}
    </div>
</div>
@endsection
