<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout | Electro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body { background-color: #f8f9fa; }
        .checkout-title { font-weight: 700; margin-bottom: 30px; color: #333; }
        .card { border: none; border-radius: 15px; }
    </style>
</head>
<body>

<div class="container py-5">
    <h3 class="checkout-title">Checkout di Keranjang</h3>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <strong>Gagal!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="/checkout/proses" method="POST">
        @csrf
        <div class="row g-4">

            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="mb-4 fw-bold"><i class="fas fa-truck me-2 text-primary"></i>Informasi Pengiriman</h5>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="{{ auth()->user()->name ?? '' }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="4" placeholder="Jl. Nama Jalan, No. Rumah, Kecamatan, Kota" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kota</label>
                                <input type="text" name="kota" class="form-control" placeholder="Contoh: Jakarta" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="kode_pos" class="form-control" placeholder="12345" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h5 class="mb-4 fw-bold">Ringkasan Pesanan</h5>

                        @php $totalSemua = 0; @endphp
                        @if(session('cart'))
                            @foreach(session('cart') as $id => $details)
                            @php $totalSemua += $details['price'] * $details['qty']; @endphp
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">{{ $details['name'] }} ({{ $details['qty'] }}x)</span>
                                <span class="fw-bold">Rp {{ number_format($details['price'] * $details['qty'], 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                            <div class="d-flex justify-content-between mb-2 text-muted">
                                <span>Ongkos Kirim</span>
                                <span>Rp 25.000</span>
                            </div>
                        @else
                            <p class="text-muted text-center">Keranjang kosong</p>
                        @endif

                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="h5 fw-bold">Total Tagihan</span>
                            <span class="h5 fw-bold text-primary">Rp {{ number_format($totalSemua + 25000, 0, ',', '.') }}</span>
                        </div>

                        <h6 class="fw-bold mb-3">Pilih Metode Pembayaran</h6>
                        <div class="payment-methods mb-4">
                            <div class="form-check border rounded p-3 mb-2">
                                <input class="form-check-input ms-0 me-3" type="radio" name="payment_method" id="bank" value="Transfer Bank" checked>
                                <label class="form-check-label w-100" for="bank">Transfer Bank</label>
                            </div>

                            <div class="form-check border rounded p-3 mb-2">
                                <input class="form-check-input ms-0 me-3" type="radio" name="payment_method" id="ewallet" value="E-Wallet">
                                <label class="form-check-label w-100" for="ewallet">E-Wallet</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning btn-lg w-100 py-3 fw-bold shadow-sm mb-3 text-dark">
                            KONFIRMASI & BAYAR SEKARANG
                        </button>

                        <div class="text-center">
                            <small class="text-muted" style="font-size: 11px;">
                                <i class="fas fa-lock text-success me-1"></i> Pembayaran aman & terenkripsi
                            </small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html> 