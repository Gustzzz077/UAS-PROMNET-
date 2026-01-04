<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman Checkout
     */
    public function index()
    {
        // Ambil data asli dari session keranjang
        $cartItems = Session::get('cart', []);

        // Jika keranjang kosong, kembalikan ke home dengan pesan error
        if (empty($cartItems)) {
            return redirect('/')->with('error', 'Keranjang Anda masih kosong!');
        }

        $subtotal = 0;
        foreach($cartItems as $item) {
            $subtotal += (int)($item['price'] ?? 0) * (int)($item['qty'] ?? 0);
        }
        
        $shipping = 25000; // Biaya ongkir tetap
        $total = $subtotal + $shipping;

        return view('user.checkout', compact('cartItems', 'subtotal', 'shipping', 'total'));
    }

    /**
     * Logika Simpan Order & Kurangi Stok
     */
    public function prosesCheckout(Request $request)
    {
        // 1. Validasi Input Form dari checkout.blade.php
        $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'alamat'         => 'required|string',
            'payment_method' => 'required'
        ]);

        // 2. Ambil data keranjang asli dari session
        $cartItems = Session::get('cart', []);

        if (empty($cartItems)) {
            return redirect('/')->with('error', 'Sesi keranjang habis atau kosong.');
        }

        // Mulai Transaksi Database
        DB::beginTransaction();
        try {
            // Hitung Total Ulang agar Akurat
            $subtotal = 0;
            foreach($cartItems as $item) {
                $subtotal += (int)($item['price'] ?? 0) * (int)($item['qty'] ?? 0);
            }
            $grandTotal = $subtotal + 25000;

            // 3. Simpan Data ke Tabel Orders
            Order::create([
                'user_id'           => Auth::id() ?? 1, // Jika tidak login, gunakan ID 1 sebagai guest
                'nama_lengkap'      => $request->nama_lengkap,
                'alamat'            => $request->alamat,
                'metode_pembayaran' => $request->payment_method,
                'total_harga'       => $grandTotal,
            ]);

            // 4. Proses Pengurangan Stok di Database
            foreach ($cartItems as $id => $item) {
                $produk = Produk::find($id);
                
                if ($produk) {
                    // MENGGUNAKAN KOLOM 'jumlahproduk' SESUAI DATABASE ANDA
                    if ($produk->jumlahproduk < $item['qty']) {
                        throw new \Exception("Stok produk " . $produk->namaproduk . " tidak cukup!");
                    }
                    
                    // Kurangi kolom jumlahproduk secara otomatis
                    $produk->decrement('jumlahproduk', $item['qty']);
                }
            }

            // Jika semua langkah berhasil, simpan permanen ke database
            DB::commit();

            // 5. Hapus Keranjang Setelah Berhasil agar keranjang kembali ke Rp0
            Session::forget('cart');

            // Redirect ke welcome.blade.php dengan pesan sukses
            return redirect('/')->with('success', 'Pembayaran Berhasil! Pesanan Anda sedang diproses.');

        } catch (\Exception $e) {
            // Jika ada satu langkah yang gagal, batalkan semua perubahan database
            DB::rollback();
            return back()->with('error', 'Gagal proses: ' . $e->getMessage());
        }
    }
}