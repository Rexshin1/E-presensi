<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Karyawan | E-Presensi</title>
    <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.45.0/tabler-icons.min.css">
</head>
<body class="bg-gray-100">
    <main class="min-vh-100 d-flex align-items-center justify-content-center py-6 px-4">
        <div class="card card-lg shadow-sm" style="width: 100%; max-width: 420px;">
            <div class="card-body p-6 p-lg-8">
                <div class="text-center mb-6">
                    <img src="{{ asset('assets/images/brand/logo/logo-icon.svg') }}" alt="E-Presensi" width="44" class="mb-3">
                    <h2 class="mb-1">Login Karyawan</h2>
                    <p class="text-secondary mb-0">Masuk untuk melakukan absensi.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-5">
                        <input id="remember" type="checkbox" name="remember" class="form-check-input" value="1">
                        <label for="remember" class="form-check-label">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
