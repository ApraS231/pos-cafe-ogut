<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    /**
     * Menampilkan halaman utama Kasir (Guest) beserta daftar produk
     */
    public function index(Request $request)
    {
        // Hanya ambil produk yang statusnya tersedia
        $query = Product::where('is_available', true);

        // Filter berdasarkan kategori jika ada
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Pencarian berdasarkan nama produk jika ada
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->get();
        
        // Ambil daftar kategori unik untuk tombol filter di UI Franken
        $categories = Product::select('category')
                        ->whereNotNull('category')
                        ->distinct()
                        ->pluck('category');

        return view('pos.index', compact('products', 'categories'));
    }

    /**
     * Memproses keranjang belanja, menyimpan ke database, dan membuat URL WhatsApp
     */
    public function checkout(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'customer_name'  => 'nullable|string|max:255',
            'customer_wa'    => 'nullable|string|max:20',
            'payment_method' => 'required|in:tunai,qris',
            'cart'           => 'required|array',
            'cart.*.id'      => 'required|exists:products,id',
            'cart.*.qty'     => 'required|integer|min:1',
        ]);

        // 2. Mulai Database Transaction agar data aman jika ada error di tengah jalan
        DB::beginTransaction();

        try {
            // Buat record Order utama
            $order = Order::create([
                'customer_name'  => $request->customer_name ?? 'Guest',
                'customer_wa'    => $request->customer_wa,
                'total_amount'   => 0, // Akan dihitung ulang di bawah
                'payment_method' => $request->payment_method,
                'status'         => 'lunas',
            ]);

            $totalAmount = 0;
            $rincianWa = "";

            // Loop setiap item di keranjang belanja
            foreach ($request->cart as $item) {
                $product = Product::find($item['id']);
                $subtotal = $product->price * $item['qty'];
                $totalAmount += $subtotal;

                // Simpan ke tabel order_items
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $item['qty'],
                    'price'      => $product->price, // Kunci harga saat ini
                ]);

                // Susun teks untuk rincian menu di struk WA
                $rincianWa .= "- {$item['qty']}x {$product->name} (Rp " . number_format($subtotal, 0, ',', '.') . ")\n";
            }

            // Update total harga pesanan ke nominal yang sebenarnya
            $order->update(['total_amount' => $totalAmount]);

            // Simpan semua perubahan ke database secara permanen
            DB::commit();

            // 3. Logika Pembuatan URL wa.me
            $waUrl = null;
            if ($request->filled('customer_wa')) {
                // Rangkai pesan struk
                $pesan = "Halo *{$order->customer_name}*, terima kasih sudah mampir ke *Cafe Ogut*! ☕\n\n";
                $pesan .= "Berikut rincian pesanan kamu:\n";
                $pesan .= $rincianWa;
                $pesan .= "-----------------------------------\n";
                $pesan .= "Total: *Rp " . number_format($totalAmount, 0, ',', '.') . "*\n";
                $pesan .= "Metode: *" . strtoupper($order->payment_method) . "*\n";
                $pesan .= "Status: *LUNAS*\n\n";
                $pesan .= "Ditunggu kedatangannya kembali ya!";

                // Bersihkan format nomor WA
                $phone = $request->customer_wa;
                $phone = preg_replace('/[^0-9]/', '', $phone); // Hapus semua karakter selain angka (spasi, +, -, dll)
                
                // Ubah awalan 0 menjadi 62
                $phone = preg_replace('/^0/', '62', $phone);
                
                // Jika pelanggan terbiasa menulis mulai dari angka 8 (misal: 812...), tambahkan 62 di depannya
                if (str_starts_with($phone, '8')) {
                    $phone = '62' . $phone;
                }

                // Encode pesan menjadi format URL yang aman
                $waUrl = "https://wa.me/{$phone}?text=" . urlencode($pesan);
            }

            // 4. Berikan Response JSON ke Frontend (Javascript)
            return response()->json([
                'success' => true,
                'message' => 'Transaksi Berhasil disimpan!',
                'wa_url'  => $waUrl
            ]);

        } catch (\Exception $e) {
            // Batalkan semua penyimpanan ke database jika terjadi error
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }
}
