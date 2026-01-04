<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account | Electro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/myaccount.css') }}" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <h3 class="mb-4 fw-bold"><span style="color: #4a148c;">👤</span> My Account</h3>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="sidebar-box">
                <a href="/myaccount" class="active">Profil Saya</a>
                <a href="/account">Settings Profil</a>
                <a href="#">Pesanan</a>
                <a href="#">Alamat</a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="content-box">
                <div class="d-flex align-items-center mb-4">
                    <div class="profile-avatar me-3">
                        @if(auth()->user()->photo)
                            <img src="{{ asset('storage/'.auth()->user()->photo) }}">
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        @endif
                    </div>
                    <div>
                        <h4 class="mb-1 fw-bold">Halo, {{ auth()->user()->name }} 👋</h4>
                        <p class="text-muted mb-0">Kelola profil, pesanan, dan alamat Anda di sini.</p>
                    </div>
                </div>

                <hr class="my-4" style="opacity: 0.1;">

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="label-text d-block mb-1">Nama Lengkap</label>
                        <span class="fs-5 fw-medium">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="label-text d-block mb-1">Alamat Email</label>
                        <span class="fs-5 fw-medium">{{ auth()->user()->email }}</span>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="label-text d-block mb-1">Tanggal Lahir</label>
                        <span class="fs-5 fw-medium">{{ auth()->user()->birth_date ?? 'Belum diatur' }}</span>
                    </div>
                </div>

                <a href="/account" class="btn btn-electro mt-2">Edit Profil</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>