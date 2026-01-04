<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings | Electro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/account.css') }}" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-3">
            <div class="box-custom menu-sidebar">
                <a href="/myaccount" class="{{ Request::is('myaccount') ? 'active' : '' }}">Profik Saya</a>
                <a href="/account" class="{{ Request::is('account') ? 'active' : '' }}">Profil Settings</a>
                <a href="#">Pesanan</a>
                <a href="#">Alamat</a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="settings-header">Account Settings</div>
                <div class="card-body p-4">
                    
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="/account/update" method="POST" enctype="multipart/form-data">
                        @csrf
                        <h6 class="fw-bold mb-4">Informasi Profil</h6>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Ganti Foto Profil</label>
                                <input type="file" name="photo" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="birth_date" class="form-control" value="{{ auth()->user()->birth_date }}">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-electro">Simpan Perubahan</button>
                    </form>

                    <hr class="my-5">

                    <form action="/account/update-password" method="POST">
                        @csrf
                        <h6 class="fw-bold mb-3">Ganti Password</h6>
                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-electro">Ganti Password</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>