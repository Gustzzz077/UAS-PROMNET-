<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk | Admin Electro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background:#f5f5f5">

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark fw-bold">
            <i class="fas fa-edit me-2"></i>Edit Produk
        </div>

        <div class="card-body">
            <form action="{{ route('admin.produk.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="namaproduk" class="form-control"
                           value="{{ old('namaproduk', $product->namaproduk) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Produk</label>
                    <input type="number" name="jumlahproduk" class="form-control"
                           value="{{ old('jumlahproduk', $product->jumlahproduk) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Produk (Biarkan kosong jika tidak diganti)</label>
                    @if($product->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('images/' . $product->gambar) }}" width="100" class="img-thumbnail">
                        </div>
                    @endif
                    <input type="file" name="gambar" class="form-control">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i> Update Produk
                    </button>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>