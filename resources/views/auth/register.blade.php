<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7ed">
    <title>Registrasi | Petshop</title>
    <link rel="stylesheet" href="{{ asset('auth.css') }}">
</head>
<body class="auth-page auth-register">

<div class="auth-shell">

    <section class="auth-visual" aria-label="Petshop">
        <div class="auth-brand">
            <span class="auth-brand-mark">🐾</span>
            <span>Petshop</span>
        </div>

        <div class="auth-visual-copy">
            <p class="eyebrow">A happy place for happy pets</p>
            <h1>Mulai perjalanan bahagia bersama anabul.</h1>
            <p>Buat akun dan dapatkan pengalaman lebih mudah untuk memenuhi kebutuhan hewan kesayanganmu.</p>
        </div>

        <div class="auth-visual-note">
            Dibuat dengan cinta untuk setiap anabul ♥
        </div>
    </section>

    <main class="auth-panel">
        <div class="auth-form-wrap">

            <header class="auth-heading">
                <span class="auth-paw">🐾</span>
                <h2>Buat Akun Petshop</h2>
                <p>Daftar sekarang dan mulai berbelanja kebutuhan anabul.</p>
            </header>

            @if ($errors->any())
                <div class="auth-alert" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="auth-field">
                    <label for="name">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required
                        class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                    >
                    @error('name')
                        <p class="auth-field-error">{{ $message }}</p>
                    @enderror
                </div>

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
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                    >
                    @error('password')
                        <p class="auth-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="auth-submit">
                    Daftar Sekarang
                </button>
            </form>

            <p class="auth-switch">
                Sudah memiliki akun?
                <a href="{{ route('login') }}">Login</a>
            </p>

        </div>
    </main>

</div>

</body>
</html>