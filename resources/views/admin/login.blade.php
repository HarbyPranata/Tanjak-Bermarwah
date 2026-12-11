
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin | Tanjak Bermarwah</title>

    <link rel="stylesheet" href="{{ asset('admin.css') }}">
</head>

<body class="admin-body">

    <div class="login-container">

        <div class="login-card">

            <a href="{{ route('home') }}" class="admin-brand">
                <span class="admin-logo">T</span>

                <span>
                    <strong>TANJAK BERMARWAH</strong>
                    <small>ADMINISTRATOR PANEL</small>
                </span>
            </a>


            <div class="login-heading">

                <span class="admin-label">
                    SELAMAT DATANG KEMBALI
                </span>

                <h1>Login Admin</h1>

                <p>
                    Silakan masuk untuk mengelola website
                    Tanjak Bermarwah.
                </p>

            </div>


            @if (session('status'))
                <div class="success-message">
                    {{ session('status') }}
                </div>
            @endif


            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif


            <form action="{{ route('admin.login.submit') }}" method="POST">

                @csrf

                <div class="admin-form-group">

                    <label for="username">
                        USERNAME
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                        autofocus>

                </div>


                <div class="admin-form-group">

                    <label for="password">
                        PASSWORD
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required>

                </div>


                <label class="remember-option">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1">

                    <span>Ingat saya</span>
                </label>


                <button type="submit" class="login-button">
                    MASUK KE DASHBOARD →
                </button>

            </form>


            <div class="login-footer">
                <a href="{{ route('home') }}">
                    ← Kembali ke website
                </a>

                <p>
                    © 2026 Tanjak Bermarwah
                </p>
            </div>

        </div>

    </div>

</body>
</html>
