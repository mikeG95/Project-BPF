
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Kulim Sejahtera</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="card shadow border-0" style="width: 400px;">
        <div class="card-body p-4">

            <h3 class="text-center mb-2">Kulim Sejahtera</h3>
            <p class="text-center text-muted mb-4">
                Silakan login ke akun Anda
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Masukkan password"
                           required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>
            </form>

            {{-- Link Registrasi --}}
            <div class="text-center mt-4">
                <p class="text-muted mb-0">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}"
                       class="text-primary text-decoration-none fw-bold">
                        Register di sini
                    </a>
                </p>
            </div>

        </div>
    </div>

</div>

</body>
</html>
