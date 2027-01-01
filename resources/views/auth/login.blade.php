<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LaptoStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d254c 0%, #163a70 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .auth-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            max-width: 430px;
            width: 100%;
        }
        .auth-header {
            background-color: #0d254c;
            color: #ffffff;
            padding: 2rem 1.5rem 1.5rem;
            text-align: center;
        }
        .btn-navy {
            background-color: #0d254c;
            border-color: #0d254c;
            color: #ffffff;
            font-weight: 600;
            padding: 0.65rem;
        }
        .btn-navy:hover {
            background-color: #163a70;
            border-color: #163a70;
            color: #ffffff;
        }
        .form-control:focus {
            border-color: #0d254c;
            box-shadow: 0 0 0 0.2rem rgba(13, 37, 76, 0.15);
        }
        .text-navy {
            color: #0d254c;
        }
    </style>
</head>
<body class="p-3">

    <div class="card auth-card bg-white">
        <div class="auth-header">
            <i class="bi bi-laptop fs-1 mb-2 d-block"></i>
            <h3 class="fw-bold mb-1">LaptoStock</h3>
            <p class="mb-0 small text-white-50">Sistem Rekomendasi & Manajemen Stok Laptop</p>
        </div>

        <div class="card-body p-4">
            <h5 class="fw-bold text-navy mb-3 text-center">Masuk ke Akun Anda</h5>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small" role="alert">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-navy">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-navy"></i></span>
                        <input type="email" name="email" id="email" class="form-control"
                               value="{{ old('email') }}" placeholder="contoh@laptostock.com" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-navy">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock text-navy"></i></span>
                        <input type="password" name="password" id="password" class="form-control"
                               placeholder="Masukkan password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-navy w-100 rounded-3 mb-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>
            </form>

            <p class="text-center small text-muted mb-0">
                Belum punya akun pelanggan?
                <a href="{{ route('register') }}" class="text-navy fw-semibold text-decoration-none">Daftar sekarang</a>
            </p>
        </div>
    </div>

</body>
</html>