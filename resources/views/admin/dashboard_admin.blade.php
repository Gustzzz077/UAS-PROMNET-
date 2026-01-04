<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Electro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('/') }}assets/css/admin.css" rel="stylesheet">

@yield('content')
<body>


<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar p-0">
            <h5 class="text-center py-3 border-bottom">ADMIN</h5>
            <a href="/dashboard_admin" class="active">Dashboard</a>
            <a href="/produk">Products</a>
            <a href="#">Orders</a>
            <a href="#">user</a>
            <a href="/account">Account</a>
            <a href="/logout">Logout</a>
        </div>

        <!-- CONTENT -->
            <div class="col-md-10 p-0">
                <div class="topbar">
                    Selamat Datang, {{ Auth::guard('admin')->user()->username }}
                </div>

                <div class="p-4">
                    </div>
            </div>

                <!-- STAT CARDS -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card shadow-sm card-stat">
                            <div class="card-body">
                                <h6>Total Produk</h6>
                                <h3>12</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm card-stat">
                            <div class="card-body">
                                <h6>Total Order</h6>
                                <h3>8</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm card-stat">
                            <div class="card-body">
                                <h6>Total User</h6>
                                <h3>5</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm card-stat">
                            <div class="card-body">
                                <h6>Pendapatan</h6>
                                <h3>Rp 2.500.000</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">
                        Order Terbaru
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Gusti</td>
                                    <td>Rp 250.000</td>
                                    <td><span class="badge bg-success">Selesai</span></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Putra</td>
                                    <td>Rp 150.000</td>
                                    <td><span class="badge bg-warning">Proses</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>
