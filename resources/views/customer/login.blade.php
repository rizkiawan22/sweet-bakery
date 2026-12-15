<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun Pelanggan - Sweet Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #FAF6F0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .auth-card {
            background-color: #FFFDF9;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(62, 35, 22, 0.08);
            border: 1px solid #EFE5D5;
        }
        .hero-side {
            background: linear-gradient(rgba(62, 35, 22, 0.52), rgba(62, 35, 22, 0.52)),
                        url('https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80') center/cover;
            color: #FFFDF9;
            padding: 3rem 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .font-serif { font-family: 'Playfair Display', serif; }
        .btn-brown {
            background-color: #3E2316;
            color: #FFFDF9;
            font-weight: 600;
            padding: 11px;
            border-radius: 10px;
            border: none;
        }
        .btn-brown:hover { background-color: #2B170E; color: #FFFDF9; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="auth-card row g-0 mx-auto" style="max-width: 920px;">
        <div class="col-md-6 hero-side">
            <div>
                <h2 class="font-serif fw-bold mb-2">Masuk & Nikmati Cookies Segar Setiap Hari!</h2>
                <p class="small opacity-90 mb-0">Kelola keranjang belanja, lakukan checkout, dan pantau status pesananmu.</p>
            </div>
        </div>
        <div class="col-md-6 p-4 p-md-5">
            <div class="text-center mb-4">
                <h3 class="font-serif fw-bold mb-1" style="color: #3E2316;">Selamat Datang Kembali</h3>
                <p class="text-muted small mb-0">Silahkan masuk ke akun pelanggan Anda untuk melanjutkan belanja</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success small">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('customer.login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold mb-0">Kata Sandi</label>
                        <a href="{{ route('customer.password.request') }}" class="small text-decoration-none fw-semibold" style="color: #3E2316;">
                            Lupa kata sandi?
                        </a>
                    </div>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-brown w-100">Masuk ke Akun</button>
            </form>

            <div class="text-center mt-3 small">
                Belum punya akun? <a href="{{ route('customer.register') }}" class="fw-semibold text-decoration-none" style="color: #3E2316;">Daftar sekarang</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>