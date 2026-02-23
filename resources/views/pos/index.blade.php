<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - Cafe Ogut</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/uikit@3.17.11/dist/css/uikit.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/uikit@3.17.11/dist/js/uikit.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/uikit@3.17.11/dist/js/uikit-icons.min.js"></script>

    <style>
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#F4F5F9] text-gray-800 h-screen flex overflow-hidden font-sans">

    <aside class="w-24 bg-white shadow-sm flex flex-col items-center py-8 gap-8 flex-shrink-0 z-10 rounded-r-[2rem]">
        <div class="w-12 h-12 bg-[#4F00FF] text-white rounded-full flex items-center justify-center text-2xl font-bold mb-4 shadow-md">
            O
        </div>
        <a href="#" class="text-gray-400 hover:text-[#4F00FF] transition-colors"><span uk-icon="icon: home; ratio: 1.3"></span></a>
        <a href="#" class="text-[#4F00FF] bg-purple-50 p-3 rounded-2xl"><span uk-icon="icon: grid; ratio: 1.3"></span></a>
        <a href="#" class="text-gray-400 hover:text-[#4F00FF] transition-colors"><span uk-icon="icon: bookmark; ratio: 1.3"></span></a>
        <a href="#" class="text-gray-400 hover:text-[#4F00FF] transition-colors"><span uk-icon="icon: cart; ratio: 1.3"></span></a>
        <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-[#4F00FF] transition-colors mt-auto mb-4" title="Dashboard Admin"><span uk-icon="icon: cog; ratio: 1.3"></span></a>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden bg-[#F4F5F9] pt-8 px-8">
        <div class="mb-6 flex justify-between items-end">
            <div>
                <h2 class="text-[#4F00FF] font-bold text-sm mb-1 uppercase tracking-wider">Items</h2>
                <h1 class="text-4xl font-extrabold text-gray-900 flex items-center gap-2">
                    Desserts <span uk-icon="icon: chevron-down; ratio: 1.2"></span>
                </h1>
            </div>
            
            <div class="flex gap-4 items-center">
                <div class="relative w-80">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-5 text-gray-400" uk-icon="icon: search"></span>
                    <input type="text" id="searchInput" value="{{ request('search') }}" placeholder="Cari menu... (Enter)" class="w-full pl-14 pr-5 py-3.5 rounded-full bg-white border-none shadow-sm focus:ring-2 focus:ring-[#4F00FF] outline-none font-medium text-gray-700">
                </div>
                <button class="bg-white p-3.5 rounded-full shadow-sm text-gray-500 hover:text-[#4F00FF] transition-colors">
                    <span uk-icon="icon: list"></span>
                </button>
            </div>
        </div>

        <div class="flex gap-3 overflow-x-auto pb-6 scrollbar-hide">
            <a href="{{ route('pos.index') }}" class="px-7 py-3 rounded-full {{ !request('category') ? 'bg-[#1A1A1A] text-white' : 'bg-white text-gray-600' }} font-bold text-sm whitespace-nowrap shadow-md hover:no-underline">All Menu</a>
            @foreach($categories as $cat)
                <a href="{{ route('pos.index', ['category' => $cat]) }}" class="px-7 py-3 rounded-full {{ request('category') == $cat ? 'bg-[#1A1A1A] text-white' : 'bg-white text-gray-600' }} font-bold text-sm whitespace-nowrap shadow-sm hover:bg-gray-50 hover:text-gray-900 hover:no-underline transition-colors">{{ $cat }}</a>
            @endforeach
        </div>

        <div class="flex-1 overflow-y-auto pb-8 scrollbar-hide pr-2">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                <div class="bg-white rounded-[2rem] p-5 shadow-sm flex flex-col group hover:shadow-md transition-shadow">
                    <div class="w-full h-44 bg-gray-50 rounded-[1.5rem] mb-5 overflow-hidden flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($product->name) }}&background=F4F5F9&color=4F00FF&size=300" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @endif
                    </div>
                    
                    <h3 class="font-bold text-gray-800 text-lg leading-tight mb-4">{{ $product->name }}</h3>
                    
                    <div class="flex justify-between items-center mt-auto pt-2">
                        <span class="font-extrabold text-xl text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <button onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ addslashes($product->image ?? '') }}')" class="w-12 h-12 bg-[#1A1A1A] hover:bg-[#4F00FF] text-white rounded-full flex items-center justify-center shadow-md transition-all active:scale-90">
                            <span uk-icon="icon: plus"></span>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </main>

    <aside class="w-[450px] bg-white rounded-l-[2.5rem] shadow-[-10px_0_30px_rgba(0,0,0,0.04)] flex flex-col flex-shrink-0 z-20 h-screen p-8">
        
        <h2 class="text-3xl font-extrabold mb-8 text-gray-900">Current Order</h2>
        
        <div class="flex flex-col gap-3 mb-8">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-[#4F00FF] font-bold">
                    <span uk-icon="icon: user"></span>
                </div>
                <input type="text" id="customer_name" placeholder="Nama Pelanggan" class="w-full bg-transparent font-bold text-gray-800 text-lg placeholder-gray-400 outline-none border-b border-transparent focus:border-gray-200 py-1">
            </div>
            <div class="pl-16">
                <input type="text" id="customer_wa" placeholder="Nomor WA (Opsional, awalan 08/62)" class="w-full bg-transparent text-sm text-gray-500 placeholder-gray-400 outline-none border-b border-dashed border-gray-300 focus:border-[#4F00FF] py-1">
            </div>
        </div>

        <div id="cartItems" class="flex-1 overflow-y-auto space-y-6 scrollbar-hide pr-2">
            <div class="flex flex-col items-center justify-center h-full text-gray-300 gap-4" id="emptyCartMessage">
                <span uk-icon="icon: cart; ratio: 4"></span>
                <p class="font-medium">Belum ada pesanan</p>
            </div>
        </div>

        <div class="mt-auto pt-6 border-t border-gray-100">
            <div class="space-y-3 mb-6 text-gray-500 text-sm font-medium">
                <div class="flex justify-between items-center">
                    <span>Subtotal</span>
                    <span id="subtotalLabel" class="text-gray-800 font-bold">Rp 0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span>Discount</span>
                    <span class="text-gray-800 font-bold">Rp 0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span>Tax (0%)</span>
                    <span class="text-gray-800 font-bold">Rp 0</span>
                </div>
            </div>
            
            <div class="flex justify-between items-center mb-8 bg-gray-50 p-4 rounded-2xl">
                <span class="text-xl font-bold text-gray-500">Total</span>
                <span class="text-3xl font-extrabold text-gray-900" id="totalLabel">Rp 0</span>
            </div>

            <div class="flex gap-3 mb-6">
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="payment_method" value="tunai" class="peer hidden" checked>
                    <div class="text-center py-3.5 border-2 border-gray-100 rounded-2xl font-bold text-gray-400 peer-checked:border-[#4F00FF] peer-checked:text-[#4F00FF] peer-checked:bg-purple-50 transition-all">
                        Tunai
                    </div>
                </label>
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="payment_method" value="qris" class="peer hidden">
                    <div class="text-center py-3.5 border-2 border-gray-100 rounded-2xl font-bold text-gray-400 peer-checked:border-[#4F00FF] peer-checked:text-[#4F00FF] peer-checked:bg-purple-50 transition-all">
                        QRIS
                    </div>
                </label>
            </div>

            <button onclick="handleCheckout()" id="btnCheckout" class="w-full bg-[#4F00FF] hover:bg-[#3d00cc] text-white py-4 rounded-2xl font-bold text-xl shadow-[0_15px_30px_rgba(79,0,255,0.25)] transition-all active:scale-95 flex justify-center items-center gap-2">
                Continue
            </button>
        </div>
    </aside>

    <div id="modal-qris" uk-modal bg-close="false">
        <div class="uk-modal-dialog uk-modal-body rounded-[2rem] text-center p-10">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Scan QRIS</h2>
            <p class="text-gray-500 mb-8 font-medium">Arahkan pelanggan memindai kode ini.</p>
            
            <div class="bg-gray-50 p-4 rounded-[2rem] inline-block mb-6 shadow-sm border border-gray-100">
                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" alt="QRIS" class="w-64 h-64 rounded-xl object-cover">
            </div>
            
            <p class="text-4xl font-extrabold text-[#4F00FF] mb-4" id="qrisAmountLabel">Rp 0</p>
            <p class="text-sm text-red-500 bg-red-50 p-3 rounded-xl inline-block mb-8 font-medium">⚠️ Konfirmasi dana masuk sebelum klik Lunas.</p>
            
            <div class="flex justify-center gap-4">
                <button class="uk-modal-close px-8 py-4 rounded-2xl bg-gray-100 font-bold text-gray-600 hover:bg-gray-200 transition-colors w-1/2">Batal</button>
                <button onclick="submitTransactionToServer()" id="btnConfirmQris" class="px-8 py-4 rounded-2xl bg-[#4F00FF] text-white font-bold shadow-lg hover:bg-[#3d00cc] transition-colors w-1/2">Konfirmasi Lunas</button>
            </div>
        </div>
    </div>

    <script>
        // State Keranjang
        let cart = [];

        // 1. Format Rupiah
        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }

        // 2. Tambah Barang ke Keranjang
        function addToCart(id, name, price, image) {
            let existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.qty += 1;
            } else {
                cart.push({ id, name, price, image, qty: 1 });
            }
            renderCartUI();
        }

        // 3. Ubah Jumlah Barang (Plus/Minus)
        function changeQty(id, amount) {
            let itemIndex = cart.findIndex(item => item.id === id);
            if (itemIndex > -1) {
                cart[itemIndex].qty += amount;
                // Hapus jika qty 0
                if (cart[itemIndex].qty <= 0) {
                    cart.splice(itemIndex, 1);
                }
            }
            renderCartUI();
        }

        // 4. Update Tampilan Keranjang
        function renderCartUI() {
            const container = document.getElementById('cartItems');
            const emptyMsg = document.getElementById('emptyCartMessage');
            
            if (cart.length === 0) {
                container.innerHTML = '';
                container.appendChild(emptyMsg);
                emptyMsg.style.display = 'flex';
                document.getElementById('subtotalLabel').innerText = 'Rp 0';
                document.getElementById('totalLabel').innerText = 'Rp 0';
                return;
            }

            emptyMsg.style.display = 'none';
            container.innerHTML = '';
            let total = 0;

            cart.forEach(item => {
                total += (item.price * item.qty);
                let imageUrl = item.image ? item.image : `https://ui-avatars.com/api/?name=${encodeURIComponent(item.name)}&background=F4F5F9&color=4F00FF`;

                // Komponen UI Item Keranjang yang serasi dengan desain gambar
                container.innerHTML += `
                    <div class="flex items-center justify-between bg-white p-2 rounded-2xl">
                        <div class="flex gap-4 items-center">
                            <div class="w-16 h-16 bg-gray-50 rounded-[1.2rem] overflow-hidden shrink-0">
                                <img src="${imageUrl}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-base leading-tight mb-1">${item.name}</h4>
                                <p class="text-gray-900 font-extrabold text-sm">${formatRupiah(item.price)}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-3 bg-gray-100 rounded-full p-1.5 px-3 shrink-0">
                            <button onclick="changeQty(${item.id}, -1)" class="w-6 h-6 bg-gray-400 hover:bg-gray-600 text-white rounded-full flex items-center justify-center font-bold transition-colors">
                                <span uk-icon="icon: minus; ratio: 0.6"></span>
                            </button>
                            <span class="font-extrabold text-gray-800 w-4 text-center">${item.qty}</span>
                            <button onclick="changeQty(${item.id}, 1)" class="w-6 h-6 bg-[#1A1A1A] hover:bg-[#4F00FF] text-white rounded-full flex items-center justify-center font-bold transition-colors">
                                <span uk-icon="icon: plus; ratio: 0.6"></span>
                            </button>
                        </div>
                    </div>
                `;
            });

            document.getElementById('subtotalLabel').innerText = formatRupiah(total);
            document.getElementById('totalLabel').innerText = formatRupiah(total);
        }

        // 5. Validasi sebelum Checkout
        function handleCheckout() {
            if (cart.length === 0) {
                alert('Pilih minimal satu menu ke keranjang!');
                return;
            }

            let method = document.querySelector('input[name="payment_method"]:checked').value;
            let totalAmount = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

            if (method === 'qris') {
                // Set nominal di modal dan tampilkan modal QRIS
                document.getElementById('qrisAmountLabel').innerText = formatRupiah(totalAmount);
                UIkit.modal('#modal-qris').show();
            } else {
                // Pembayaran Tunai
                if(confirm(`Konfirmasi pembayaran TUNAI senilai ${formatRupiah(totalAmount)}?`)) {
                    submitTransactionToServer();
                }
            }
        }

        // 6. Eksekusi Kirim Data ke Laravel
        async function submitTransactionToServer() {
            let btnCheckout = document.getElementById('btnCheckout');
            let btnConfirmQris = document.getElementById('btnConfirmQris');
            
            // Loading State
            if(btnCheckout) btnCheckout.innerHTML = '<span uk-spinner="ratio: 0.7"></span> Memproses...';
            if(btnConfirmQris) {
                btnConfirmQris.innerText = "Memproses...";
                btnConfirmQris.disabled = true;
            }

            // Siapkan Data
            const payload = {
                customer_name: document.getElementById('customer_name').value || 'Guest',
                customer_wa: document.getElementById('customer_wa').value || '',
                payment_method: document.querySelector('input[name="payment_method"]:checked').value,
                cart: cart
            };

            try {
                // Tembak Endpoint
                const response = await fetch('{{ route("pos.checkout") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Tutup modal jika QRIS
                    UIkit.modal('#modal-qris').hide();
                    
                    alert('✅ Transaksi Berhasil Disimpan!');
                    
                    // Trigger Link WhatsApp jika ada
                    if (data.wa_url) {
                        window.open(data.wa_url, '_blank');
                    }
                    
                    // Reset Form Keranjang
                    cart = [];
                    document.getElementById('customer_name').value = '';
                    document.getElementById('customer_wa').value = '';
                    renderCartUI();

                } else {
                    alert('❌ Gagal: ' + (data.message || 'Terjadi kesalahan sistem.'));
                }
            } catch (error) {
                console.error("Error:", error);
                alert('Terjadi kesalahan jaringan/server. Pastikan koneksi internet stabil.');
            } finally {
                // Kembalikan tombol seperti semula
                if(btnCheckout) btnCheckout.innerHTML = 'Continue';
                if(btnConfirmQris) {
                    btnConfirmQris.innerText = "Konfirmasi Lunas";
                    btnConfirmQris.disabled = false;
                }
            }
        }

        // Fungsi Pencarian
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                let keyword = e.target.value;
                let url = new URL(window.location.href);
                if (keyword) {
                    url.searchParams.set('search', keyword);
                    url.searchParams.delete('category'); // Reset category on search
                } else {
                    url.searchParams.delete('search');
                }
                window.location.href = url.toString();
            }
        });
    </script>
</body>
</html>
