<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Sweet Bakery</title>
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
            padding: 2.5rem;
            box-shadow: 0 12px 30px rgba(62, 35, 22, 0.08);
            border: 1px solid #EFE5D5;
            max-width: 480px;
            width: 100%;
            margin: auto;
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
    <div class="auth-card">
        <div class="text-center mb-4">
            <h3 class="font-serif fw-bold mb-1" style="color: #3E2316;">Lupa Kata Sandi</h3>
            <p class="text-muted small mb-0">Verifikasi email & nomor HP terdaftar untuk mengatur ulang kata sandi</p>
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

        <form action="{{ route('customer.password.update') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Email Terdaftar</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Nomor Handphone Terdaftar</label>
                <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru" required>
            </div>
            <button type="submit" class="btn btn-brown w-100">Simpan Kata Sandi Baru</button>
        </form>

        <div class="text-center mt-3 small">
            <a href="{{ route('customer.login') }}" class="text-decoration-none fw-semibold" style="color: #3E2316;">&larr; Kembali ke halaman masuk</a>
        </div>
    </div>
</div>
</body>
</html>