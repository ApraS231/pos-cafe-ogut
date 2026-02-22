@extends('layouts.admin')

@section('content')
<div class="flex items-center gap-4 mb-10">
    <a href="{{ route('admin.products.index') }}" class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-gray-400 hover:text-[#4F00FF] hover:shadow-md transition-all">
        <span uk-icon="icon: arrow-left"></span>
    </a>
    <div>
        <h2 class="text-[#4F00FF] font-bold text-sm mb-1">Forms</h2>
        <h1 class="text-3xl font-bold text-gray-800">Edit Menu</h1>
    </div>
</div>

<div class="bg-white rounded-[2rem] shadow-sm p-10 max-w-2xl">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-bold text-gray-800 mb-3">Nama Menu</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-[#4F00FF] outline-none font-medium text-gray-800 placeholder-gray-400">
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-800 mb-3">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $product->category) }}" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-[#4F00FF] outline-none font-medium text-gray-800 placeholder-gray-400">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-800 mb-3">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-[#4F00FF] outline-none font-medium text-gray-800 placeholder-gray-400">
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-800 mb-3">Status Stok</label>
            <select name="is_available" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-[#4F00FF] outline-none font-medium text-gray-800 appearance-none">
                <option value="1" {{ old('is_available', $product->is_available) == '1' ? 'selected' : '' }}>Tersedia</option>
                <option value="0" {{ old('is_available', $product->is_available) == '0' ? 'selected' : '' }}>Habis</option>
            </select>
        </div>

        <div class="pt-6 border-t border-gray-100 flex gap-4">
            <a href="{{ route('admin.products.index') }}" class="w-1/3 text-center bg-gray-100 text-gray-500 py-4 rounded-2xl font-bold text-lg hover:bg-gray-200 transition-all">
                Batal
            </a>
            <button type="submit" class="w-2/3 bg-[#4F00FF] text-white py-4 rounded-2xl font-bold text-lg hover:bg-[#3d00cc] transition-all shadow-[0_10px_20px_rgba(79,0,255,0.15)] active:scale-95">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
