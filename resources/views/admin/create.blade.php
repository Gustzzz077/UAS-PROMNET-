<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($product) ? 'Edit Produk' : 'Tambah Produk' }} | Electro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('/') }}assets/css/create.css" rel="stylesheet">
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar p-0">
            <h5 class="text-center py-3 border-bottom text-white">ADMIN</h5>
            <a href="/dashboard_admin">Dashboard</a>
            <a href="/produk" class="active">Products</a>
            <a href="/admin/orders">Orders</a>
            <a href="#">User</a>
            <a href="/account">Account</a>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 p-0">
            <div class="topbar">
                {{ isset($product) ? 'Edit Produk' : 'Tambah Produk' }}
            </div>

            <div class="p-4">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <form
                            action="{{ isset($product)
                                ? url('/admin/produk/'.$product->id)
                                : url('/admin/produk') }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf
                            @if(isset($product))
                                @method('PUT')
                            @endif

                            <!-- Nama Produk -->
                            <div class="mb-3">
                                <label class="form-label">Nama Produk</label>
                                <input type="text"
                                       name="namaproduk"
                                       class="form-control"
                                       value="{{ old('namaproduk', $product->namaproduk ?? '') }}"
                                       required>
                            </div>

                            <!-- Jumlah Produk -->
                            <div class="mb-3">
                                <label class="form-label">Jumlah Produk</label>
                                <input type="number"
                                       name="jumlahproduk"
                                       class="form-control"
                                       value="{{ old('jumlahproduk', $product->jumlahproduk ?? '') }}"
                                       required>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi"
                                          class="form-control"
                                          rows="4">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
                            </div>

                            <!-- Gambar -->
                            <div class="mb-3">
                                <label class="form-label">Gambar Produk</label>
                                <input type="file" name="gambar" class="form-control">

                                @if(isset($product) && $product->gambar)
                                    <img src="{{ asset('storage/'.$product->gambar) }}"
                                         class="mt-2 rounded"
                                         width="120">
                                @endif
                            </div>

                            <!-- BUTTON -->
                            <div class="d-flex gap-2">
                                <button class="btn btn-warning">
                                    {{ isset($product) ? 'Update Produk' : 'Simpan Produk' }}
                                </button>
                                <a href="/admin/produk" class="btn btn-secondary">Batal</a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
