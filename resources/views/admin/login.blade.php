
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body class="admin-auth-body">

    <div class="admin-auth-card">

        <div class="admin-auth-brand">
            <i class="fas fa-home"></i>
            <h1>SewaSini</h1>
            <p>Administrator Panel</p>
        </div>

        <h2 class="admin-auth-title">Login Admin</h2>

        <p class="admin-auth-description">
            Silakan masuk untuk mengelola platform SewaSini.
        </p>

        @if(session('success'))
            <div class="admin-alert admin-alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="admin-alert admin-alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST">
            @csrf

            <div class="admin-form-group">
                <label for="email">Email Admin</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email admin"
                    required
                    autofocus
                >
            </div>

            <div class="admin-form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <div class="admin-login-options">
                <label class="admin-remember-label">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <span>Remember Me</span>
                </label>
            </div>

            <button type="submit" class="admin-auth-button">
                <i class="fas fa-sign-in-alt"></i>
                Masuk ke Dashboard
            </button>

        </form>

        <div class="admin-auth-footer">
            Belum punya akun admin?
            <span>Hubungi administrator.</span>
        </div>

        <div class="admin-cookie-notice">
            <i class="fas fa-cookie-bite"></i>

            <p>
                SewaSini menggunakan cookie untuk menjaga sesi login
                dan membantu melindungi keamanan akun administrator.
            </p>
        </div>

    </div>

</body>
</html>
