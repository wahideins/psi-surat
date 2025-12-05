<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIMARSU</title>

    <!-- Font Alexandria -->
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@100..900&display=swap" rel="stylesheet">

    <!-- Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">
</head>
<body>

<main>
    <div class="container-kiri">
        <div class="logo">
            <img src="{{ asset('/img/logo.png') }}" alt="Logo">
        </div>

        <div class="deskripsi">
            <h1>Selamat Datang Kembali</h1>
            <p>Silahkan Isi Form yang Tersedia Untuk Melanjutkan</p>
        </div>
    </div>

    <div class="container-kanan">
        <div class="header">
            <h1>Login</h1>
        </div>

        <div class="form">
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                @if($errors->any())
                    <div class="alert">{{ $errors->first() }}</div>
                @endif

                <label>Email</label>
                <input type="email" 
                       name="email" 
                       required 
                       autocomplete="email"
                       value="{{ old('email') }}">

                <label>Password</label>
                <div class="password-wrapper">
                    <input type="password" 
                           name="password" 
                           required 
                           autocomplete="current-password"
                           id="passwordInput">
                    <span class="toggle-pass" onclick="togglePassword()">👁</span>
                </div>

                <button class="btn-submit" type="submit">Masuk</button>

                <p>Belum Punya Akun? <a href="{{ url('/register') }}">Daftar</a></p>
            </form>
        </div>
    </div>
</main>

<script>
function togglePassword() {
    const input = document.getElementById("passwordInput");
    input.type = (input.type === "password") ? "text" : "password";
}
</script>

</body>
</html>
