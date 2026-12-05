<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Beranda') | {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <div class="shell">

        <aside class="sidebar">
            <a href="{{ url('/') }}" class="merek">
                <span class="merek-logo">U</span>
                <span class="merek-nama">
                    Klinik UKS
                    <small>Sistem Kunjungan</small>
                </span>
            </a>

            <nav class="menu">
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'aktif' : '' }}">
                    <span class="menu-ikon"></span> Beranda
                </a>
                <a href="{{ url('/siswa') }}" class="{{ request()->is('siswa*') ? 'aktif' : '' }}">
                    <span class="menu-ikon"></span> Siswa
                </a>
                <a href="{{ url('/obat') }}" class="{{ request()->is('obat*') ? 'aktif' : '' }}">
                    <span class="menu-ikon"></span> Obat
                </a>
                <a href="{{ url('/kunjungan') }}" class="{{ request()->is('kunjungan*') ? 'aktif' : '' }}">
                    <span class="menu-ikon"></span> Kunjungan
                </a>
            </nav>

                        <div class="sidebar-bawah">
                <div class="user-box">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span class="badge {{ auth()->user()->isAdmin() ? 'badge-oranye' : 'badge-hijau' }}">
                        {{ auth()->user()->role }}
                    </span>
                </div>
                <form method="POST" action="{{ url('/logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-kecil btn-penuh">Keluar</button>
                </form>
                <div class="hak-cipta">SMK Telkom Banjarbaru</div>
            </div>
        </aside>

        <main class="konten">
            @if (session('sukses'))
                <div class="alert alert-sukses">✔ {{ session('sukses') }}</div>
            @endif
            @if (session('gagal'))
                <div class="alert alert-gagal">✖ {{ session('gagal') }}</div>
            @endif

            <div class="kepala-halaman">
                <h1>@yield('judul')</h1>
                @yield('aksi')
            </div>

            @yield('isi')
        </main>

    </div>

    @stack('scripts')
</body>
</html>