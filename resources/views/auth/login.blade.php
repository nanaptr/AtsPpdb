<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin PPDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --primary-blue: #0d6efd;
            --secondary-bg: linear-gradient(135deg, #7434eb, #0d6efd); /* Gradasi Ungu ke Biru */
        }

        body {
            /* Latar belakang halaman dengan gradasi lembut */
            background: linear-gradient(135deg, #e0f7fa, #fce4ec);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            /* Container utama yang menampung dua kotak */
            max-width: 900px;
            width: 95%;
            border-radius: 1rem;
            overflow: hidden; /* Penting agar border-radius berfungsi pada children */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15); /* Bayangan yang lebih menonjol */
        }

        .login-form-area {
            padding: 40px;
        }

        .info-area {
            background: var(--secondary-bg);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        /* Ikon di dalam input field */
        .input-group-text {
            background-color: white;
            border-right: none;
        }

        /* Tombol yang menonjol */
        .btn-login {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            padding: 10px 0;
            font-weight: bold;
            transition: all 0.3s;
        }

        .btn-login:hover {
            background-color: #0b5ed7;
            border-color: #0b5ed7;
        }

        /* Media query untuk tampilan mobile: info area akan hilang */
        @media (max-width: 767.98px) {
            .info-area {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="row g-0">

            <div class="col-md-7 login-form-area bg-white">
                <div class="text-center mb-5">
                    <h1 class="fw-bold text-dark">Login Admin PPDB</h1>
                    <p class="text-muted">Masukkan kredensial Anda untuk melanjutkan</p>
                </div>

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" id="email" name="email" class="form-control" placeholder="admin@gmail.com" required>
                        </div>
                         {{-- @error('email') <div class="text-danger mt-2">{{ $message }}</div> @enderror --}}
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" id="password" name="password" class="form-control" placeholder="********" required>
                        </div>
                        {{-- @error('password') <div class="text-danger mt-2">{{ $message }}</div> @enderror --}}
                    </div>

                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" class="btn btn-login btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i> MASUK
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ url('/') }}" class="text-muted text-decoration-none">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                </form>

            </div>

            <div class="col-md-5 info-area">
                <i class="fas fa-user-shield fa-4x mb-4"></i>
                <h3 class="fw-bold mb-3">Selamat Datang, Administrator!</h3>
                <p class="text-white-50">
                    Akses ini hanya diperuntukkan bagi petugas administrasi PPDB. Harap jaga kerahasiaan data Anda.
                </p>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>