<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Dashboard Penyewa') - KosManager</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --pen-green: #174c39;
            --pen-green-2: #24684d;
            --pen-text: #26352b;
            --pen-muted: #89948b;
            --pen-line: #e9eee8;
            --pen-bg: #f7f8f5;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--pen-bg);
            color: var(--pen-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
        }

        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }

        .pen-shell { min-height: 100vh; }

        .pen-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 244px;
            background: linear-gradient(180deg, #123e32 0%, #174c39 65%, #123a2e 100%);
            color: white;
            z-index: 50;
            display: flex;
            flex-direction: column;
            transition: transform .28s ease;
        }

        .pen-brand {
            height: 76px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 21px;
            border-bottom: 1px solid #ffffff13;
            flex: none;
        }

        .pen-brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: #ffffff16;
            display: grid;
            place-items: center;
            color: #e8c98b;
            font-size: 20px;
            font-weight: 800;
        }

        .pen-brand-name {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .pen-brand-sub {
            font-size: 9px;
            color: #b5c9bc;
            margin-top: 3px;
        }

        .pen-nav {
            padding: 15px 11px;
            overflow-y: auto;
            flex: 1;
        }

        .pen-nav-heading {
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 1.2px;
            color: #91b2a0;
            padding: 10px 11px 8px;
        }

        .pen-nav-link {
            min-height: 39px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 11px;
            border-radius: 7px;
            color: #d3e1d8;
            font-size: 10px;
            margin: 2px 0;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }

        .pen-nav-link:hover {
            background: #ffffff12;
            color: white;
            transform: translateX(2px);
        }

        .pen-nav-link.active {
            background: linear-gradient(90deg, #2e7858, #286c50);
            color: white;
            font-weight: 700;
            box-shadow: 0 4px 12px #0b2c201f;
        }

        .pen-nav-icon {
            width: 19px;
            text-align: center;
            font-size: 14px;
            flex: none;
        }

        .pen-sidebar-bottom {
            padding: 12px 11px 17px;
            border-top: 1px solid #ffffff15;
        }

        .pen-main {
            margin-left: 244px;
            min-height: 100vh;
        }

        .pen-topbar {
            height: 76px;
            background: #fff;
            border-bottom: 1px solid var(--pen-line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .pen-crumb {
            font-size: 10px;
            color: #89948b;
        }

        .pen-crumb b { color: #35463a; }

        .pen-top-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pen-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e9f2e9;
            color: #286747;
            font-size: 10px;
            font-weight: 800;
        }

        .pen-user-name { font-size: 10px; font-weight: 800; }
        .pen-user-role { font-size: 8px; color: #8b968d; margin-top: 3px; }

        .pen-content {
            max-width: 1500px;
            margin: auto;
            padding: 27px 30px 32px;
        }

        .pen-mobile-menu {
            display: none;
            width: 35px;
            height: 35px;
            border: 1px solid var(--pen-line);
            background: white;
            border-radius: 8px;
            cursor: pointer;
            color: #315c43;
        }

        .pen-overlay { display: none; }

        @media(max-width: 850px) {
            .pen-sidebar { transform: translateX(-100%); }
            .pen-sidebar.open { transform: translateX(0); }
            .pen-main { margin-left: 0; }
            .pen-mobile-menu { display: grid; place-items: center; }
            .pen-topbar { padding: 0 17px; }

            .pen-content { padding: 22px 18px; }

            .pen-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: #0e241b77;
                z-index: 40;
            }
        }

        @media(max-width: 480px) {
            .pen-content { padding: 17px 13px; }
            .pen-topbar { height: 62px; }
            .pen-user-role { display: none; }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
@php
    $dataPenyewaLayout = require resource_path('data/data_contoh_penyewa.php');
    $profilPenyewaLayout = $dataPenyewaLayout['penyewa'];
@endphp

<div class="pen-shell">
    <aside class="pen-sidebar" id="penSidebar">
        <div class="pen-brand">
            <div class="pen-brand-mark">K</div>
            <div>
                <div class="pen-brand-name">KosManager</div>
                <div class="pen-brand-sub">Portal Penyewa</div>
            </div>
        </div>

        @php
    $menuPenyewa = [
        ['Dasbor', 'D', null],
        ['Kamar Saya', 'K', 'kamar-saya'],
        ['Masa Sewa', 'S', 'masa-sewa'],
        ['Tagihan', 'T', 'tagihan'],
        ['Pembayaran', 'B', 'pembayaran'],
        ['Riwayat Pembayaran', 'R', 'riwayat-pembayaran'],
        ['Nota dan Kuitansi', 'N', 'nota-kuitansi'],
        ['Perpanjangan Sewa', 'P', 'perpanjangan-sewa'],
        ['Laporan Kerusakan', '!', 'laporan-kerusakan'],
        ['Surat Perjanjian', 'SP', 'surat-perjanjian'],
        ['Profil Saya', 'A', 'profil-saya'],
        ['Pengaturan PIN', 'PIN', 'pengaturan-pin'],
    ];
@endphp
<nav class="pen-nav">
    <div class="pen-nav-heading">MENU UTAMA</div>

    @foreach($menuPenyewa as $indeks => [$label, $ikon, $slug])
        @if($indeks === 10)
            <div class="pen-nav-heading" style="margin-top:12px">AKUN</div>
        @endif

        @php
            $aktif = $slug === null
                ? request()->routeIs('penyewa.dashboard')
                : request()->route('slug') === $slug;
            $alamat = $slug === null
                ? route('penyewa.dashboard')
                : route('penyewa.modul', ['slug' => $slug]);
        @endphp

        <a href="{{ $alamat }}" class="pen-nav-link {{ $aktif ? 'active' : '' }}">
            <span class="pen-nav-icon">{{ $ikon }}</span>
            <span>{{ $label }}</span>
        </a>
    @endforeach
</nav>

        <div class="pen-sidebar-bottom">
            <a href="{{ url('/') }}" class="pen-nav-link">
                <span class="pen-nav-icon">↗</span>
                <span>Kembali ke Website</span>
            </a>
        </div>
    </aside>

    <div class="pen-overlay" id="penOverlay"></div>

    <div class="pen-main">
        <header class="pen-topbar">
            <div style="display:flex;align-items:center;gap:12px">
                <button type="button"
                        class="pen-mobile-menu"
                        id="penMobileMenu"
                        aria-label="Buka menu">☰</button>

                <div class="pen-crumb">
                    Ruang penyewa
                    <span style="padding:0 6px;color:#c1c9c1">/</span>
                    <b>@yield('breadcrumb', 'Dasbor')</b>
                </div>
            </div>

            <div class="pen-top-user">
                <div class="pen-avatar">{{ $profilPenyewaLayout['inisial'] }}</div>
                <div>
                    <div class="pen-user-name">{{ $profilPenyewaLayout['nama'] }}</div>
                    <div class="pen-user-role">Penyewa KosManager</div>
                </div>
            </div>
        </header>

        @yield('konten')
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('penSidebar');
    const overlay = document.getElementById('penOverlay');
    const button = document.getElementById('penMobileMenu');

    function closeMenu() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('show');
    }

    button?.addEventListener('click', function () {
        sidebar?.classList.toggle('open');
        overlay?.classList.toggle('show');
    });

    overlay?.addEventListener('click', closeMenu);

    window.addEventListener('resize', function () {
        if (window.innerWidth > 850) closeMenu();
    });
});
</script>

@stack('scripts')
</body>
</html>
