<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="login-wrap">
        <div class="kartu login-kartu">
            <div class="merek login-merek">
                <span class="merek-logo">U</span>
                <span class="merek-nama">Klinik UKS <small>Sistem Kunjungan</small></span>
            </div>

            <h2>Masuk ke Akun</h2>

            <form method="POST" action="{{ url('/login') }}">
                @csrf

                <div class="form-grup">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="@error('email') invalid @enderror" autofocus>
                    @error('email')
                        <span class="pesan-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-grup" style="margin-top: 16px;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           class="@error('password') invalid @enderror">
                    @error('password')
                        <span class="pesan-error">{{ $message }}</span>
                    @enderror
                </div>

                <label class="ingat">
                    <input type="checkbox" name="ingat" value="1"> Ingat saya
                </label>

                <button type="submit" class="btn btn-biru btn-penuh">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>