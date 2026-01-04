<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Electro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.login.css') }}" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height:100vh;">
        <div class="col-md-4">
            <div class="card shadow auth-card">
                @php
                    // Deteksi apakah sedang di halaman admin/login atau login user biasa
                    $isAdmin = Request::is('admin*');
                    // Perbaikan: Gunakan route name yang sesuai dengan web.php Anda
                    $action = $isAdmin ? route('admin.login.submit') : url('/login');
                @endphp

                <div class="auth-header text-center py-3">
                    {{ $isAdmin ? 'Login Admin' : 'Login Akun' }}
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="/login" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Masukkan email" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <button type="submit" class="btn btn-electro w-100">Login</button>

                        @if(!$isAdmin)
                        <div class="text-center mt-3">
                            <small>Belum punya akun? 
                                <a href="/register" class="text-decoration-none fw-bold" style="color:#ff9800;">Register</a>
                            </small>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>