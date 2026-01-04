<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // Tambahkan ini untuk hapus file lama

class AdminProdukController extends Controller
{
    public function index()
    {
        $products = Produk::latest()->get();
        return view('admin.produk', compact('products'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function edit($id)
    {
        $product = Produk::findOrFail($id);
        return view('admin.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Produk::findOrFail($id);
        
        $request->validate([
            'namaproduk' => 'required',
            'jumlahproduk' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Tambahkan validasi gambar
        ]);

        $product->namaproduk = $request->namaproduk;
        $product->jumlahproduk = $request->jumlahproduk;
        $product->deskripsi = $request->deskripsi;

        if ($request->hasFile('gambar')) {
            // 1. Hapus foto lama dari folder public/images jika ada
            if ($product->gambar && File::exists(public_path('/assets/img' . $product->gambar))) {
                File::delete(public_path('images/' . $product->gambar));
            }

            // 2. Upload foto baru
            $file = $request->file('gambar');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('/assets/img'), $nama_file);
            
            // 3. Simpan nama file baru ke database
            $product->gambar = $nama_file;
        }

        $product->save();

        // PERBAIKAN: Redirect harus ke rute admin yang benar
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diupdate');
    }

        public function produk()
        {
            $products = Produk::all();
            return view('user.dashboard_user', compact('products'));
        }
}

