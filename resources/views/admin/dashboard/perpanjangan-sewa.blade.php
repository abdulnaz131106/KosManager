@extends('layouts.admin')

@php
    $dataIdentitas = require resource_path('data/data_contoh_admin.php');

    // Data berikut hanya simulasi antarmuka, bukan permohonan nyata.
    // Permohonan yang menunggu tidak mengubah periode penyewaan aktif.
    $daftarPenyewaan = [
        [
            'kode' => 'PS-001',
            'nama' => 'Budi Santoso',
            'kamar' => 'A1',
            'status' => 'Menunggu Persetujuan',
            'informasi' => 'Mengajukan tambahan 6 bulan',
            'tanggal_selesai' => now()->addMonths(6)->translatedFormat('d F Y'),
            'keterangan' => 'Periode lama: ' . now()->addDays(3)->translatedFormat('d F Y') . ' · Diajukan sampai ' . now()->addMonths(6)->translatedFormat('d F Y'),
        ],
        [
            'kode' => 'PS-002',
            'nama' => 'Siti Aminah',
            'kamar' => 'B2',
            'status' => 'Disetujui',
            'informasi' => 'Perpanjangan selama 12 bulan',
            'tanggal_selesai' => now()->addYear()->translatedFormat('d F Y'),
            'keterangan' => 'Periode lama: ' . now()->addDays(4)->translatedFormat('d F Y') . ' · Perpanjangan disetujui',
        ],
        [
            'kode' => 'PS-003',
            'nama' => 'Andi Pratama',
            'kamar' => 'A3',
            'status' => 'Ditolak',
            'informasi' => 'Mengajukan tambahan 3 bulan',
            'tanggal_selesai' => now()->addMonths(3)->translatedFormat('d F Y'),
            'keterangan' => 'Periode lama: ' . now()->addDays(5)->translatedFormat('d F Y') . ' · Permohonan tidak disetujui',
        ],
    ];

    $menus = [
        ['judul' => 'RUANG KERJA', 'items' => [
            ['Dashboard', 'grid', null],
            ['Data Kamar', 'door', 'data-kamar'],
            ['Fasilitas', 'spark', 'fasilitas'],
            ['Kalender Kamar', 'calendar', 'kalender-kamar'],
            ['Data Penyewa', 'users', 'data-penyewa'],
            ['Pengajuan Sewa', 'clipboard', 'pengajuan-sewa'],
            ['Data Penyewaan', 'contract', 'data-penyewaan'],
            ['Perpanjangan Sewa', 'clock', 'perpanjangan-sewa'],
        ]],
        ['judul' => 'KEUANGAN', 'items' => [
            ['Tagihan', 'receipt', 'tagihan'],
            ['Pembayaran', 'wallet', 'pembayaran'],
            ['Riwayat Transaksi', 'history', 'riwayat-transaksi'],
            ['Nota dan Kuitansi', 'file', 'nota-kuitansi'],
            ['Laporan Keuangan', 'chart', 'laporan-keuangan'],
        ]],
        ['judul' => 'LAYANAN', 'items' => [
            ['Laporan Kerusakan', 'alert', 'laporan-kerusakan'],
            ['Surat Perjanjian', 'contract', 'surat-perjanjian'],
            ['Pengingat WhatsApp', 'message', 'pengingat-whatsapp'],
        ]],
        ['judul' => 'PENGATURAN', 'items' => [
            ['Pengaturan Kos', 'spark', 'pengaturan-kos'],
            ['Pengaturan Pembayaran', 'wallet', 'pengaturan-pembayaran'],
            ['Pengaturan Denda', 'receipt', 'pengaturan-denda'],
            ['Akun Admin', 'users', 'akun-admin'],
        ]],
        ['judul' => 'SISTEM', 'items' => [
            ['Riwayat Aktivitas', 'history', 'riwayat-aktivitas'],
        ]],
    ];
@endphp

@section('judul', 'Perpanjangan Sewa')

@push('styles')
<style>
.perpanjangan-page {
    --sw-green: #174b38;
    --sw-green-dark: #103b2c;
    --sw-soft: #edf5ef;
    --sw-text: #26372f;
    --sw-muted: #87938b;
    --sw-border: #e8eee9;
    width: 100%;
    min-height: calc(100vh - 61px);
    padding: 27px 30px 34px;
    background: #f6f8f6;
    color: var(--sw-text);
}
.perpanjangan-page *,
.perpanjangan-page *::before,
.perpanjangan-page *::after { box-sizing: border-box; }
.perpanjangan-page button,
.perpanjangan-page input,
.perpanjangan-page select { font: inherit; }
.perpanjangan-page button { cursor: pointer; }
.sw-heading {
    display:flex; align-items:flex-start; justify-content:space-between;
    gap:20px; margin-bottom:25px;
}
.sw-heading-copy { min-width:0; }
.sw-date-pill {
    display:inline-flex; align-items:center; justify-content:center;
    gap:9px; flex:none; min-height:39px; padding:0 12px;
    border:1px solid #e0e5dc; border-radius:8px;
    background:#fff; color:#526158; font-size:10px; font-weight:600;
}
.sw-date-pill svg { width:15px; height:15px; color:#64816a; }
.sw-breadcrumb {
    display:flex; gap:8px; align-items:center;
    margin-bottom:10px; color:#98a39b; font-size:10px; font-weight:600;
}
.sw-breadcrumb strong { color:#47745a; font-weight:800; }
.sw-eyebrow {
    display:flex; align-items:center; gap:8px;
    margin-bottom:7px; color:#548166;
    font-size:9px; font-weight:800; letter-spacing:1.5px;
}
.sw-eyebrow::before {
    content:""; width:19px; height:2px; border-radius:5px; background:#5a9670;
}
.sw-title {
    margin:0; color:#173f30; font-size:29px;
    line-height:1.2; font-weight:800; letter-spacing:-.8px;
}
.sw-description { margin:7px 0 0; color:#87938b; font-size:11px; line-height:1.7; }
.sw-preview {
    display:flex; align-items:center; gap:10px;
    padding:12px 15px; margin-bottom:18px;
    border:1px solid #eadfbe; border-radius:9px;
    background:#fcf8ed; color:#80672f; font-size:10px; line-height:1.6;
}
.sw-preview svg { flex:none; width:17px; height:17px; }
.sw-summary {
    display:grid; grid-template-columns:repeat(3,minmax(0,1fr));
    gap:12px; margin-bottom:19px;
}
.sw-stat {
    display:flex; align-items:center; gap:13px;
    min-width:0; padding:16px;
    background:#fff; border:1px solid var(--sw-border);
    border-radius:10px; box-shadow:0 2px 8px #243a2604;
}
.sw-stat-icon {
    display:grid; place-items:center; flex:none;
    width:39px; height:39px; border-radius:10px;
    background:#edf4ed; color:#347956;
}
.sw-stat-icon svg { width:19px; height:19px; }
.sw-stat-label { color:#879187; font-size:10px; }
.sw-stat-value { margin-top:4px; color:#26372f; font-size:22px; font-weight:800; }
.sw-panel {
    overflow:hidden; min-width:0;
    background:#fff; border:1px solid var(--sw-border);
    border-radius:10px; box-shadow:0 2px 8px #243a2604;
}
.sw-panel-head {
    display:flex; align-items:center; justify-content:space-between;
    gap:12px; padding:19px 21px;
}
.sw-panel-title { margin:0; font-size:14px; font-weight:800; }
.sw-panel-subtitle { margin:5px 0 0; color:#879187; font-size:10px; }
.sw-toolbar {
    display:flex; flex-wrap:wrap; align-items:center;
    justify-content:space-between; gap:12px;
    padding:14px 20px; border-top:1px solid #edf0e8;
    border-bottom:1px solid #edf0e8;
}
.sw-tools { display:flex; flex:1 1 400px; flex-wrap:wrap; gap:9px; }
.sw-search-wrap { position:relative; flex:1 1 220px; min-width:180px; }
.sw-search-wrap svg {
    position:absolute; left:12px; top:50%; transform:translateY(-50%);
    width:15px; height:15px; color:#89958c; pointer-events:none;
}
.sw-input {
    width:100%; min-height:39px; padding:0 12px;
    border:1px solid #e0e5dc; border-radius:7px;
    background:#fff; color:#405047; font-size:10px;
}
.sw-search { padding-left:35px; }
.sw-input:focus {
    outline:3px solid #34795620; border-color:#8eae97;
}
.sw-filter { flex:0 1 180px; }
.sw-result-count { color:#879187; font-size:10px; white-space:nowrap; }
.sw-table-wrap { width:100%; overflow-x:auto; }
.sw-table { width:100%; border-collapse:collapse; text-align:left; white-space:nowrap; }
.sw-table th {
    padding:14px 17px; background:#fafbf8;
    color:#647065; font-size:9px; font-weight:800;
    letter-spacing:.35px; text-transform:uppercase;
}
.sw-table td {
    padding:16px 17px; border-top:1px solid #edf0e8;
    color:#536258; font-size:10px; vertical-align:middle;
}
.sw-table tbody tr { transition:background .15s ease; }
.sw-table tbody tr:hover { background:#fbfcfa; }
.sw-code { color:#58705b !important; font-weight:800; }
.sw-person { color:#293a30; font-size:11px; font-weight:800; }
.sw-subtext { margin-top:5px; color:#89948c; font-size:9px; }
.sw-room {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:36px; padding:6px 9px; border-radius:6px;
    background:#f0f3ef; color:#49604e; font-size:10px; font-weight:800;
}
.sw-status {
    display:inline-flex; align-items:center; gap:6px;
    padding:6px 9px; border:1px solid #f0e2bd; border-radius:20px;
    background:#fcf6e9; color:#936f2d; font-size:9px; font-weight:800;
}
.sw-status::before {
    content:""; width:5px; height:5px; border-radius:50%; background:#c79a43;
}
.sw-info { color:#68776c; font-size:10px; }
.sw-detail-btn {
    display:inline-flex; align-items:center; gap:5px;
    min-height:32px; padding:6px 9px;
    border:0; border-radius:6px; background:transparent;
    color:#176044; font-size:10px; font-weight:800;
}
.sw-detail-btn:hover { background:#edf4ed; }
.sw-detail-btn svg { width:13px; height:13px; }
.sw-empty { padding:48px 15px; text-align:center; color:#78877b; font-size:11px; }
.sw-empty svg { width:27px; height:27px; margin-bottom:10px; color:#63816a; }
.sw-pagination {
    display:flex; align-items:center; justify-content:space-between;
    flex-wrap:wrap; gap:12px; padding:14px 19px;
    border-top:1px solid #edf0e8; color:#788579; font-size:10px;
}
.sw-page-controls { display:flex; align-items:center; gap:8px; }
.sw-page-btn {
    display:grid; place-items:center; width:31px; height:31px;
    border:1px solid #e0e5dc; border-radius:7px;
    background:#fff; color:#526457;
}
.sw-page-btn:disabled { opacity:.35; cursor:not-allowed; }
.sw-page-btn svg { width:14px; height:14px; }
.sw-page-number { min-width:45px; text-align:center; color:#4f6254; font-weight:700; }
.sw-footer {
    display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px;
    margin-top:25px; padding-top:17px;
    border-top:1px solid #e1e6dc; color:#89938b; font-size:9px;
}
.sw-modal-backdrop {
    display:none; position:fixed; inset:0; z-index:100;
    align-items:center; justify-content:center;
    padding:18px; background:#10251dcc; backdrop-filter:blur(3px);
}
.sw-modal-backdrop.show { display:flex; }
.sw-modal {
    width:min(100%,460px); overflow:hidden;
    border:1px solid #e8eee9; border-radius:13px;
    background:#fff; box-shadow:0 20px 60px #10251d35;
}
.sw-modal-head {
    display:flex; align-items:center; justify-content:space-between;
    padding:18px 20px; border-bottom:1px solid #edf0e8;
}
.sw-modal-head h2 { margin:0; color:#173f30; font-size:15px; font-weight:800; }
.sw-modal-close {
    display:grid; place-items:center; width:31px; height:31px;
    border:0; border-radius:7px; background:#f2f5f1; color:#526457;
}
.sw-modal-close svg { width:16px; height:16px; }
.sw-modal-body { padding:20px; }
.sw-modal-name { margin:0 0 5px; color:#26372f; font-size:17px; font-weight:800; }
.sw-modal-code { color:#849087; font-size:10px; }
.sw-detail-grid {
    display:grid; grid-template-columns:1fr 1fr; gap:13px;
    margin-top:19px;
}
.sw-detail-item {
    padding:12px; border:1px solid #edf0e8; border-radius:8px;
}
.sw-detail-label { color:#89938b; font-size:9px; }
.sw-detail-value { margin-top:6px; color:#34483a; font-size:11px; font-weight:800; }
.sw-modal-note {
    margin-top:15px; padding:11px 12px; border-radius:7px;
    background:#f5f8f4; color:#718075; font-size:10px; line-height:1.7;
}
@media(max-width:900px) {
    .perpanjangan-page { padding:22px 19px 30px; }
    .sw-heading { align-items:flex-start; }
}
@media(max-width:650px) {
    .perpanjangan-page { padding:19px 13px 25px; }
    .sw-title { font-size:24px; }
    .sw-summary { grid-template-columns:1fr; gap:8px; }
    .sw-stat { padding:12px 14px; }
    .sw-stat-icon { width:34px; height:34px; }
    .sw-toolbar { padding:12px; }
    .sw-tools { flex-basis:100%; }
    .sw-filter { flex:1 1 100%; }
    .sw-result-count { white-space:normal; }
    .sw-detail-grid { grid-template-columns:1fr; }
    .sw-footer { flex-direction:column; }
}

/* PENYELARASAN VISUAL PERPANJANGAN SEWA */
.perpanjangan-page {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    margin: 0;
    padding: 20px 24px 24px;
    box-sizing: border-box;
}

.perpanjangan-page *,
.perpanjangan-page *::before,
.perpanjangan-page *::after {
    box-sizing: border-box;
}

.sw-heading {
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 17px;
}

.sw-eyebrow {
    margin-bottom: 9px;
    font-size: 11px;
    letter-spacing: .6px;
}

.sw-title {
    margin: 5px 0 7px;
    font-size: clamp(22px, 2vw, 27px);
    line-height: 1.25;
    letter-spacing: -.7px;
}

.sw-description {
    max-width: 650px;
    margin: 0;
    font-size: 12.5px;
    line-height: 1.6;
}

.sw-date-pill {
    min-height: 36px;
    border-radius: 7px;
    font-size: 10px;
}

.sw-preview {
    margin-bottom: 18px;
    border-radius: 9px;
    font-size: 11px;
}

.sw-summary {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 18px;
}

.sw-stat {
    min-width: 0;
    padding: 14px;
    border-radius: 9px;
    transition: transform .2s ease, box-shadow .2s ease;
}

.sw-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 18px #173c2610;
}

.sw-stat-label {
    font-size: 10px;
}

.sw-stat-value {
    font-size: 21px;
}

.sw-panel {
    border-radius: 12px;
}

.sw-panel-head {
    padding: 15px 17px;
}

.sw-panel-title {
    color: #294737;
    font-size: 15px;
}

.sw-panel-subtitle {
    font-size: 11px;
}

.sw-toolbar {
    padding: 13px 17px;
}

.sw-input {
    min-height: 36px;
    border-radius: 8px;
    background: #fbfcfa;
    font-size: 11.5px;
}

.sw-table th {
    padding: 11px 12px;
    background: #fafbf8;
    color: #647065;
    font-size: 10px;
}

.sw-table td {
    padding: 11px 12px;
    font-size: 11px;
    line-height: 1.5;
}

.sw-person {
    font-size: 11px;
}

.sw-subtext {
    font-size: 10px;
    white-space: normal;
    line-height: 1.5;
}

.sw-status {
    font-size: 10px;
}

.sw-detail-btn {
    min-height: 30px;
    font-size: 10px;
}

.sw-pagination {
    padding: 13px 17px;
}

.sw-footer {
    margin-top: 18px;
    padding-top: 14px;
    font-size: 9px;
}

@media (max-width: 1050px) {
    .perpanjangan-page {
        padding: 18px 18px 22px;
    }
}

@media (max-width: 800px) {
    .perpanjangan-page {
        padding: 18px 15px 22px;
    }

    .sw-heading {
        flex-direction: column;
        gap: 10px;
    }

    .sw-tools {
        flex: 1 1 100%;
        width: 100%;
    }

    .sw-search-wrap {
        flex: 1 1 100%;
        min-width: 0;
    }

    .sw-filter {
        flex: 1 1 100%;
    }

    .sw-result-count {
        white-space: normal;
    }
}

@media (max-width: 620px) {
    .perpanjangan-page {
        padding: 15px 12px 20px;
    }

    .sw-title {
        font-size: 22px;
    }

    .sw-summary {
        grid-template-columns: 1fr;
        gap: 9px;
    }

    .sw-stat {
        padding: 11px;
    }

    .sw-stat-value {
        font-size: 19px;
    }

    .sw-panel-head {
        padding: 13px;
    }

    .sw-toolbar {
        padding: 12px;
    }

    .sw-tools {
        flex-direction: column;
        align-items: stretch;
    }

    .sw-search-wrap,
    .sw-filter {
        width: 100%;
        min-width: 0;
    }

    .sw-detail-grid {
        grid-template-columns: 1fr;
    }

    .sw-footer {
        flex-direction: column;
        gap: 7px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .sw-stat {
        transition: none !important;
    }
}

/* Pembeda visual status permohonan perpanjangan */
.sw-status.is-pending {
    border-color: #f0e2bd;
    background: #fcf6e9;
    color: #936f2d;
}
.sw-status.is-approved {
    border-color: #cfe7d5;
    background: #edf7ef;
    color: #287044;
}
.sw-status.is-rejected {
    border-color: #f0d1d1;
    background: #fbefef;
    color: #a34747;
}
</style>
@endpush

@section('konten')
<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="brand">
            <span class="brand-logo">
                <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>
                </svg>
            </span>
            <div>
                <div class="brand-name">KosManager</div>
                <div class="brand-sub">Admin Panel</div>
            </div>
        </div>

        <nav class="side-nav" id="sideNavigation">
            @foreach($menus as $kelompok)
                <div class="nav-group">
                    <div class="nav-title">{{ $kelompok['judul'] }}</div>
                    @foreach($kelompok['items'] as [$label, $icon, $slug])
                        @php
                            if ($slug === null) {
                                $aktif = request()->routeIs('admin.dashboard');
                                $alamat = route('admin.dashboard');
                            } elseif ($slug === 'data-kamar') {
                                $aktif = request()->routeIs('admin.dashboard.kamar');
                                $alamat = route('admin.dashboard.kamar');
                            } elseif ($slug === 'fasilitas') {
                                $aktif = request()->routeIs('admin.dashboard.fasilitas');
                                $alamat = route('admin.dashboard.fasilitas');
                            } elseif ($slug === 'kalender-kamar') {
                                $aktif = request()->routeIs('admin.dashboard.kalender');
                                $alamat = route('admin.dashboard.kalender');
                            } elseif ($slug === 'data-penyewa') {
                                $aktif = request()->routeIs('admin.dashboard.penyewa');
                                $alamat = route('admin.dashboard.penyewa');
                            } elseif ($slug === 'data-penyewaan') {
                                $aktif = request()->routeIs('admin.dashboard.penyewaan');
                                $alamat = route('admin.dashboard.penyewaan');
                            } elseif ($slug === 'perpanjangan-sewa') {
                                $aktif = request()->routeIs('admin.dashboard.perpanjangan-sewa');
                                $alamat = route('admin.dashboard.perpanjangan-sewa');
                            } else {
                                $aktif = request()->route('slug') === $slug;
                                $alamat = route('admin.dashboard.modul', ['slug' => $slug]);
                            }
                        @endphp
                        <a href="{{ $alamat }}"
                           class="nav-link {{ $aktif ? 'active' : '' }}"
                           data-menu="{{ strtolower($label) }}">
                            @include('admin.dashboard.partials.ikon', ['nama' => $icon])
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <div class="nav-bottom">
            <a href="{{ url('/') }}" class="nav-link">
                @include('admin.dashboard.partials.ikon', ['nama' => 'house'])
                <span>Lihat Website Publik</span>
            </a>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="admin-main">
        @include('admin.dashboard.partials.topbar', [
            'judulTopbar' => 'Perpanjangan Sewa',
            'identitasTopbar' => $dataIdentitas['identitas'] ?? []
        ])

        <main class="perpanjangan-page">
            <header class="sw-heading">
                <div class="sw-heading-copy">
                    <div class="sw-eyebrow">RUANG KERJA PENGELOLA</div>
                    <h1 class="sw-title">Perpanjangan Sewa</h1>
                    <p class="sw-description">
                        Kelola permohonan perpanjangan masa sewa dan pantau proses persetujuannya dengan rapi dan terarah.
                    </p>
                </div>

                <div class="sw-date-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M16 3v4M8 3v4M3 10h18"/>
                    </svg>
                    {{ now()->translatedFormat('d F Y') }}
                </div>
            </header>

            <div class="sw-preview" role="note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5m0-8h.01"/>
                </svg>
                <span>
                    <strong>Mode pratinjau:</strong>
                    Data yang ditampilkan merupakan data contoh dari desain Figma,
                    belum berasal dari database dan tidak mewakili transaksi sebenarnya.
                </span>
            </div>

            <section class="sw-summary" aria-label="Ringkasan permohonan perpanjangan">
                <article class="sw-stat">
                    <span class="sw-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="4" y="3" width="16" height="18" rx="2"/>
                            <path d="M8 8h8M8 12h8M8 16h5"/>
                        </svg>
                    </span>
                    <div>
                        <div class="sw-stat-label">Total Permohonan</div>
                        <div class="sw-stat-value" id="swTotal">{{ count($daftarPenyewaan) }}</div>
                    </div>
                </article>
                <article class="sw-stat">
                    <span class="sw-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </span>
                    <div>
                        <div class="sw-stat-label">Menunggu Persetujuan</div>
                        <div class="sw-stat-value" id="swWaiting">
                            {{ collect($daftarPenyewaan)->where('status', 'Menunggu Persetujuan')->count() }}
                        </div>
                    </div>
                </article>
                <article class="sw-stat">
                    <span class="sw-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M5 12.5 9.5 17 19 7.5"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </span>
                    <div>
                        <div class="sw-stat-label">Data Ditampilkan</div>
                        <div class="sw-stat-value" id="swVisible">{{ count($daftarPenyewaan) }}</div>
                    </div>
                </article>
            </section>

            <section class="sw-panel">
                <div class="sw-panel-head">
                    <div>
                        <h2 class="sw-panel-title">Daftar Permohonan Perpanjangan</h2>
                        <p class="sw-panel-subtitle">Pantau permohonan dan keputusan perpanjangan masa sewa</p>
                    </div>
                </div>

                <div class="sw-toolbar">
                    <div class="sw-tools">
                        <div class="sw-search-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="10.8" cy="10.8" r="6.8"/>
                                <path d="m16 16 5 5"/>
                            </svg>
                            <input type="search" id="swSearch" class="sw-input sw-search"
                                   placeholder="Cari kode permohonan, nama penyewa, kamar, atau rincian..."
                                   aria-label="Cari permohonan perpanjangan">
                        </div>
                        <select id="swStatus" class="sw-input sw-filter" aria-label="Filter status permohonan">
                            <option value="">Semua status</option>
                            <option value="Menunggu Persetujuan">Menunggu Persetujuan</option>
                            <option value="Disetujui">Disetujui</option>
                            <option value="Ditolak">Ditolak</option>
                        </select>
                    </div>
                    <span class="sw-result-count" id="swResultCount">
                        Menampilkan {{ count($daftarPenyewaan) }} permohonan perpanjangan
                    </span>
                </div>

                <div class="sw-table-wrap">
                    <table class="sw-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Penyewa / Keterangan</th>
                                <th>Kamar</th>
                                <th>Status</th>
                                <th>Informasi</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody id="swTableBody">
                            @foreach($daftarPenyewaan as $item)
                                <tr
                                    data-search="{{ strtolower($item['kode'].' '.$item['nama'].' '.$item['kamar'].' '.$item['informasi'].' '.$item['keterangan']) }}"
                                    data-status="{{ $item['status'] }}"
                                    data-kode="{{ $item['kode'] }}"
                                    data-nama="{{ $item['nama'] }}"
                                    data-kamar="{{ $item['kamar'] }}"
                                    data-informasi="{{ $item['informasi'] }}"
                                    data-tanggal="{{ $item['tanggal_selesai'] }}"
                                    data-keterangan="{{ $item['keterangan'] }}"
                                >
                                    <td class="sw-code">{{ $item['kode'] }}</td>
                                    <td>
                                        <div class="sw-person">{{ $item['nama'] }}</div>
                                        <div class="sw-subtext">{{ $item['keterangan'] }}</div>
                                    </td>
                                    <td><span class="sw-room">{{ $item['kamar'] }}</span></td>
                                    <td><span class="sw-status {{ $item['status'] === 'Disetujui' ? 'is-approved' : ($item['status'] === 'Ditolak' ? 'is-rejected' : 'is-pending') }}">{{ $item['status'] }}</span></td>
                                    <td><span class="sw-info">{{ $item['informasi'] }}</span></td>
                                    <td>
                                        <button type="button" class="sw-detail-btn" data-sw-detail>
                                            Lihat Detail
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path d="M5 12h14m-6-6 6 6-6 6"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="sw-empty" id="swEmpty" hidden>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <circle cx="10.8" cy="10.8" r="6.8"/>
                        <path d="m16 16 5 5"/>
                    </svg>
                    <div><strong>Tidak ada data yang sesuai</strong></div>
                    <div style="margin-top:5px">Coba ubah kata kunci atau pilihan filter Anda.</div>
                </div>

                <div class="sw-pagination">
                    <span id="swPaginationInfo">Menampilkan 1–{{ count($daftarPenyewaan) }} dari {{ count($daftarPenyewaan) }} data</span>
                    <div class="sw-page-controls">
                        <button type="button" class="sw-page-btn" id="swPrev" aria-label="Halaman sebelumnya" disabled>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m15 18-6-6 6-6"/>
                            </svg>
                        </button>
                        <span class="sw-page-number" id="swPageNumber">1 / 1</span>
                        <button type="button" class="sw-page-btn" id="swNext" aria-label="Halaman berikutnya" disabled>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </section>

            <footer class="sw-footer">
                <span>© {{ date('Y') }} KosManager. Dikelola dengan tenang.</span>
                <span>Data contoh · Pratinjau antarmuka · Belum terhubung ke database</span>
            </footer>
        </main>
    </div>
</div>

<div class="sw-modal-backdrop" id="swModal" role="dialog" aria-modal="true" aria-labelledby="swModalTitle">
    <section class="sw-modal">
        <header class="sw-modal-head">
            <h2 id="swModalTitle">Detail Permohonan Perpanjangan</h2>
            <button type="button" class="sw-modal-close" id="swModalClose" aria-label="Tutup detail">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m18 6-12 12M6 6l12 12"/>
                </svg>
            </button>
        </header>
        <div class="sw-modal-body">
            <h3 class="sw-modal-name" id="swModalName">-</h3>
            <div class="sw-modal-code" id="swModalCode">-</div>
            <div class="sw-detail-grid">
                <div class="sw-detail-item">
                    <div class="sw-detail-label">Kamar</div>
                    <div class="sw-detail-value" id="swModalRoom">-</div>
                </div>
                <div class="sw-detail-item">
                    <div class="sw-detail-label">Status Permohonan</div>
                    <div class="sw-detail-value" id="swModalStatus">-</div>
                </div>
                <div class="sw-detail-item">
                    <div class="sw-detail-label">Rencana Tanggal Selesai Baru</div>
                    <div class="sw-detail-value" id="swModalDate">-</div>
                </div>
                <div class="sw-detail-item">
                    <div class="sw-detail-label">Rincian Permohonan</div>
                    <div class="sw-detail-value" id="swModalInfo">-</div>
                </div>
            </div>
            <div class="sw-modal-note">
                Detail ini merupakan data simulasi untuk pratinjau antarmuka. Keputusan permohonan belum mengubah periode sewa aktif maupun database.
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const baris = Array.from(document.querySelectorAll('#swTableBody tr'));
    const pencarian = document.getElementById('swSearch');
    const filterStatus = document.getElementById('swStatus');
    const kosong = document.getElementById('swEmpty');
    const total = document.getElementById('swTotal');
    const menungguPersetujuan = document.getElementById('swWaiting');
    const terlihat = document.getElementById('swVisible');
    const infoHasil = document.getElementById('swResultCount');
    const infoHalaman = document.getElementById('swPaginationInfo');
    const nomorHalaman = document.getElementById('swPageNumber');
    const tombolSebelumnya = document.getElementById('swPrev');
    const tombolBerikutnya = document.getElementById('swNext');
    const modal = document.getElementById('swModal');
    let halaman = 1;
    const perHalaman = 10;

    function perbaruiTabel() {
        const kata = pencarian.value.trim().toLowerCase();
        const status = filterStatus.value;

        const hasil = baris.filter(function (tr) {
            const cocokKata = (tr.dataset.search || '').includes(kata);
            const cocokStatus = !status || tr.dataset.status === status;
            return cocokKata && cocokStatus;
        });

        const jumlahHalaman = Math.max(1, Math.ceil(hasil.length / perHalaman));
        halaman = Math.min(halaman, jumlahHalaman);

        baris.forEach(function (tr) {
            tr.hidden = true;
        });

        const awal = (halaman - 1) * perHalaman;
        const halamanAktif = hasil.slice(awal, awal + perHalaman);

        halamanAktif.forEach(function (tr) {
            tr.hidden = false;
        });

        kosong.hidden = hasil.length !== 0;
        total.textContent = baris.length;
        menungguPersetujuan.textContent = hasil.filter(function (tr) {
            return tr.dataset.status === 'Menunggu Persetujuan';
        }).length;
        terlihat.textContent = hasil.length;
        infoHasil.textContent = 'Menampilkan ' + hasil.length + ' permohonan perpanjangan';
        infoHalaman.textContent = hasil.length
            ? 'Menampilkan ' + (awal + 1) + '–' + Math.min(awal + perHalaman, hasil.length) + ' dari ' + hasil.length + ' data'
            : 'Menampilkan 0 data';

        nomorHalaman.textContent = halaman + ' / ' + jumlahHalaman;
        tombolSebelumnya.disabled = halaman <= 1;
        tombolBerikutnya.disabled = halaman >= jumlahHalaman;
    }

    pencarian.addEventListener('input', function () {
        halaman = 1;
        perbaruiTabel();
    });

    filterStatus.addEventListener('change', function () {
        halaman = 1;
        perbaruiTabel();
    });

    tombolSebelumnya.addEventListener('click', function () {
        if (halaman > 1) {
            halaman--;
            perbaruiTabel();
        }
    });

    tombolBerikutnya.addEventListener('click', function () {
        halaman++;
        perbaruiTabel();
    });

    function tutupDetail() {
        modal.classList.remove('show');
    }

    document.querySelectorAll('[data-sw-detail]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const tr = tombol.closest('tr');
            if (!tr) return;

            document.getElementById('swModalName').textContent = tr.dataset.nama || '-';
            document.getElementById('swModalCode').textContent = 'Kode: ' + (tr.dataset.kode || '-');
            document.getElementById('swModalRoom').textContent = tr.dataset.kamar || '-';
            document.getElementById('swModalStatus').textContent = tr.dataset.status || '-';
            document.getElementById('swModalDate').textContent = tr.dataset.tanggal || '-';
            document.getElementById('swModalInfo').textContent = (tr.dataset.informasi || '-') + ' — ' + (tr.dataset.keterangan || '-');

            modal.classList.add('show');
            document.getElementById('swModalClose').focus();
        });
    });

    document.getElementById('swModalClose').addEventListener('click', tutupDetail);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) tutupDetail();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') tutupDetail();
    });

    // Navigasi sidebar untuk layar kecil.
    const tombolMenu = document.getElementById('mobileMenu');
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function tutupSidebar() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('show');
    }

    tombolMenu?.addEventListener('click', function () {
        sidebar?.classList.toggle('open');
        overlay?.classList.toggle('show');
    });

    overlay?.addEventListener('click', tutupSidebar);

    // Pencarian menu pada topbar.
    const pencarianMenu = document.getElementById('menuSearch');

    pencarianMenu?.addEventListener('keydown', function (event) {
        if (event.key !== 'Enter') return;

        const kata = this.value.trim().toLowerCase();
        if (!kata) return;

        const tautan = Array.from(
            document.querySelectorAll('#sideNavigation .nav-link')
        );

        const cocok = tautan.find(function (link) {
            return link.textContent.toLowerCase().includes(kata);
        });

        if (cocok) {
            window.location.href = cocok.href;
        } else {
            alert('Menu atau halaman tidak ditemukan.');
        }
    });

    perbaruiTabel();
});
</script>
@endpush
@endsection