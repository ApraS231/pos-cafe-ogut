<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Cafe Ogut</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/uikit@3.17.11/dist/js/uikit.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/uikit@3.17.11/dist/js/uikit-icons.min.js"></script>
</head>
<body class="bg-[#F4F5F9] text-gray-800 h-screen flex overflow-hidden font-sans">

    <aside class="w-64 bg-white flex flex-col flex-shrink-0 z-10 rounded-r-[2rem] shadow-[-10px_0_30px_rgba(0,0,0,0.03)] h-screen">
        <div class="p-8 pb-4 flex items-center gap-4">
            <div class="w-12 h-12 bg-[#4F00FF] text-white rounded-full flex items-center justify-center font-bold text-2xl">O</div>
            <span class="font-bold text-xl text-gray-800">Admin</span>
        </div>
        
        <nav class="flex-1 p-6 space-y-3 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-[#4F00FF] text-white shadow-md' : 'text-gray-400 hover:bg-purple-50 hover:text-[#4F00FF]' }}">
                <span uk-icon="icon: grid"></span> Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.products.*') ? 'bg-[#4F00FF] text-white shadow-md' : 'text-gray-400 hover:bg-purple-50 hover:text-[#4F00FF]' }}">
                <span uk-icon="icon: tag"></span> Menu Cafe
            </a>
            <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.orders.*') ? 'bg-[#4F00FF] text-white shadow-md' : 'text-gray-400 hover:bg-purple-50 hover:text-[#4F00FF]' }}">
                <span uk-icon="icon: history"></span> Transaksi
            </a>
            
            <div class="pt-6 mt-6 border-t border-gray-100 space-y-3">
                <a href="{{ route('pos.index') }}" target="_blank" class="flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold text-gray-400 hover:bg-gray-50 hover:text-gray-800 transition-all">
                    <span uk-icon="icon: cart"></span> Buka POS
                </a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold text-gray-400 hover:bg-red-50 hover:text-red-500 transition-all">
                        <span uk-icon="icon: sign-out"></span> Keluar
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-y-auto bg-[#F4F5F9] p-10">
        @yield('content
