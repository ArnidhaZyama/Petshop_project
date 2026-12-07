<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7ed">
    <title>Login | Petshop</title>
    <link rel="stylesheet" href="{{ asset('auth.css') }}">
</head>
<body class="auth-page">

<div class="auth-shell">

    <section class="auth-visual" aria-label="Petshop">
        <div class="auth-brand">
            <span class="auth-brand-mark">🐾</span>
            <span>Petshop</span>
        </div>

        <div class="auth-visual-copy">
            <p class="eyebrow">Everything for your lovely pets</p>
            <h1>Perawatan terbaik untuk sahabat berbulu.</h1>
            <p>Temukan makanan, perlengkapan, dan kebutuhan anabul kesayangan dalam satu tempat.</p>
        </div>

        <div class="auth-visual-note">
            Dibuat dengan cinta untuk setiap anabul ♥
        </div>
    </section>

    <main class="auth-panel">
        <div class="auth-form-wrap">

            <header class="auth-heading">
                <span class="auth-paw">🐾</span>
                <h2>Selamat datang kembali!</h2>
                <p>Masuk ke akun Petshop kamu untuk melanjutkan belanja.</p>
            </header>

            @if ($errors->any())
                <div class="auth-alert" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="auth-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="auth-field">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        autocomplete="email"
                        required
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                    >
                    @error('email')
                        <p class="auth-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                    @error('password')
                        <p class="auth-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="auth-submit">
                    Masuk ke Akun
                </button>
            </form>

            <p class="auth-switch">
                Belum mempunyai akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </p>

        </div>
    </main>

</div>

</body>
</html>