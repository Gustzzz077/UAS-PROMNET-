<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Produk | Electro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('/') }}assets/css/produk.css" rel="stylesheet">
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
            <a href="#">user</a>
            <a href="/account">Account</a>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 p-0">

            <!-- TOPBAR -->
            <div class="topbar">
                Produk | Halo, {{ Auth::guard('admin')->user()->username }}
            </div>

            <!-- MAIN CONTENT -->
            <div class="p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4>Manajemen Produk</h4>
                    <a href="/admin/produk/create" class="btn btn-warning">
                        <i class="fas fa-plus me-1"></i> Tambah Produk
                    </a>
                </div>
                <div class="row g-4">
                    <!-- PRODUCT CARD -->
                <div class="row g-4">
                @foreach ($products as $product)
                    <div class="col-md-4 col-lg-3">
                        <div class="card">
                            <img src="{{ asset('/assets/img/'.$product->gambar) }}">


                            <div class="card-body text-center">
                                <h6>{{ $product->namaproduk }}</h6>
                                <small>Stok: {{ $product->jumlahproduk }}</small>

                                <div class="mt-2 d-flex justify-content-center gap-2">
                                    <a href="/produk/{{  $product->id }} /edit" class="btn btn-sm btn-warning">Edit</a>

                                    <form method="POST" action="/admin/produk/{{ $product->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                </div>


                 <!-- END PRODUCT -->

                </div>

            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
