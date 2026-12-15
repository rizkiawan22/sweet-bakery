<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Log Masuk Admin - Sweet Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #23140D;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background-color: #FFFDF9;
            border-radius: 20px;
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        .brand-panel {
            background: linear-gradient(rgba(59, 35, 22, 0.85), rgba(35, 20, 13, 0.9)),
                        url('https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=800&q=80') center/cover;
            color: #FFFDF9;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
        .btn-brown {
            background-color: #4A2C1D;
            color: #FFFDF9;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-brown:hover {
            background-color: #361F14;
            color: #FFFDF9;
        }
    </style>
</head>
<body>
<div class="container px-3">
    <div class="login-card row g-0 mx-auto">
        <div class="col-md-5 brand-panel">
            <h2 class="font-serif fw-bold mb-3">Sweet Bakery Admin – Secure Portal</h2>
            <p class="small text-light opacity-75 mb-0">Masuk untuk mengelola katalog cookies, pesanan masuk, verifikasi pembayaran, dan data pelanggan.</p>
        </div>
        <div class="col-md-7 p-4 p-md-5">
            <div class="text-center mb-4">
                <h3 class="font-serif fw-bold text-dark mb-1">Portal Log Masuk Admin</h3>
                <p class="text-muted small">Otoritas khusus untuk administrasi 🔒</p>
            </div>

            @if(session('error'))
                <div class="alert alert-warning small">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Username / Email Admin</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@sweetbakery.com" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Kata Sandi Keamanan</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="is_admin" id="is_admin" required>
                    <label class="form-check-label small text-muted" for="is_admin">
                        Saya adalah admin resmi
                    </label>
                </div>

                <button type="submit" class="btn btn-brown w-100">🔒 Masuk Sebagai Admin</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>