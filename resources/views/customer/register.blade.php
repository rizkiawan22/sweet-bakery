<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - Sweet Bakery</title>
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
        .promo-side {
            background: linear-gradient(rgba(62, 35, 22, 0.72), rgba(62, 35, 22, 0.72)),
                        url('https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=800&q=80') center/cover;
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
        <div class="col-md-5 promo-side">
            <div>
                <h2 class="font-serif fw-bold mb-2">Daftar & Dapatkan Berbagai Penawaran Menarik!</h2>
                <p class="small opacity-90 mb-0">Cookies segar buatan rumahan dengan pengiriman khusus jalur darat Pulau Jawa.</p>
            </div>
        </div>
        <div class="col-md-7 p-4 p-md-5">
            <div class="text-center mb-4">
                <h3 class="font-serif fw-bold mb-1" style="color: #3E2316;">Daftar Akun Baru</h3>
                <p class="text-muted small mb-0">Silahkan isi data diri Anda untuk memulai petualangan rasa</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('customer.register.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama lengkap Anda" value="{{ old('nama_pelanggan') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor Handphone</label>
                    <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Kata Sandi</label>
                    <input type="password" name="password" class="form-control" placeholder="•••••••• (minimal 8 karakter)" required>
                </div>
                <button type="submit" class="btn btn-brown w-100">Daftar Akun</button>
            </form>

            <div class="text-center mt-3 small">
                Sudah memiliki akun? <a href="{{ route('customer.login') }}" class="fw-semibold text-decoration-none" style="color: #3E2316;">Masuk sekarang</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>