@extends('layouts.admin')

@php
    $dataIdentitas = require resource_path('data/data_contoh_admin.php');
    $pengajuan = $dataIdentitas['pengajuan'] ?? [];

    $statusPengajuan = function ($status) {
        $status = strtolower(trim($status));

        if (str_contains($status, 'setuju')) {
            return 'disetujui';
        }

        if (str_contains($status, 'tolak')) {
            return 'ditolak';
        }

        return 'menunggu';
    };

    $totalPengajuan = count($pengajuan);
    $totalMenunggu = collect($pengajuan)->filter(
        fn ($item) => $statusPengajuan($item['status'] ?? '') === 'menunggu'
    )->count();

    $totalDisetujui = collect($pengajuan)->filter(
        fn ($item) => $statusPengajuan($item['status'] ?? '') === 'disetujui'
    )->count();

    $totalDitolak = collect($pengajuan)->filter(
        fn ($item) => $statusPengajuan($item['status'] ?? '') === 'ditolak'
    )->count();
@endphp

@section('judul', 'Pengajuan Sewa')

@push('styles')
<style>
.pengajuan-page {
    width: 100%;
    max-width: 1500px;
    min-height: calc(100vh - 61px);
    margin: auto;
    padding: 25px 28px 35px;
    color: #26372e;
}

.pengajuan-page * {
    box-sizing: border-box;
}

.pengajuan-heading {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 23px;
}

.pengajuan-eyebrow {
    color: #648570;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
}

.pengajuan-title {
    margin: 7px 0 6px;
    color: #183e30;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -.7px;
}

.pengajuan-description {
    margin: 0;
    color: #879188;
    font-size: 12px;
    line-height: 1.7;
}

.pengajuan-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 13px;
    border: 1px solid #e6ece5;
    border-radius: 8px;
    background: #fff;
    color: #78877c;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.pengajuan-label span {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #d1a34e;
}

.pengajuan-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 20px;
}

.pengajuan-stat {
    display: flex;
    align-items: center;
    gap: 13px;
    min-height: 105px;
    padding: 17px;
    background: #fff;
    border: 1px solid #e9eee9;
    border-radius: 11px;
    box-shadow: 0 3px 12px #243c2b07;
}

.pengajuan-stat-icon {
    display: grid;
    place-items: center;
    width: 43px;
    height: 43px;
    flex: none;
    border-radius: 11px;
    background: #eaf3ec;
    color: #347653;
}

.pengajuan-stat-icon.gold {
    background: #fbf2df;
    color: #b27d2f;
}

.pengajuan-stat-icon.blue {
    background: #edf2fa;
    color: #5477a5;
}

.pengajuan-stat-icon.red {
    background: #faece8;
    color: #bd7058;
}

.pengajuan-stat-icon svg {
    width: 20px;
    height: 20px;
}

.pengajuan-stat-label {
    color: #879188;
    font-size: 10px;
    font-weight: 700;
}

.pengajuan-stat-value {
    margin-top: 5px;
    color: #234535;
    font-size: 25px;
    font-weight: 800;
    line-height: 1.2;
}

.pengajuan-stat-note {
    margin-top: 4px;
    color: #9aa39c;
    font-size: 10px;
}

.pengajuan-panel {
    overflow: hidden;
    background: #fff;
    border: 1px solid #e9eee9;
    border-radius: 11px;
    box-shadow: 0 3px 12px #243c2b07;
}

.pengajuan-panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 19px 21px;
    border-bottom: 1px solid #edf0ec;
}

.pengajuan-panel-title {
    color: #294737;
    font-size: 14px;
    font-weight: 800;
}

.pengajuan-panel-subtitle {
    margin-top: 5px;
    color: #929c94;
    font-size: 11px;
}

.pengajuan-total {
    padding: 7px 11px;
    border-radius: 20px;
    background: #edf5ef;
    color: #397451;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.pengajuan-tools {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px 20px;
    border-bottom: 1px solid #edf0ec;
}

.pengajuan-search-wrap {
    position: relative;
    width: 340px;
    max-width: 100%;
}

.pengajuan-search-wrap svg {
    position: absolute;
    top: 50%;
    left: 12px;
    width: 16px;
    height: 16px;
    color: #91a096;
    transform: translateY(-50%);
    pointer-events: none;
}

.pengajuan-search,
.pengajuan-filter {
    height: 40px;
    padding: 0 12px;
    border: 1px solid #e5ebe5;
    border-radius: 8px;
    outline: none;
    background: #fafbf9;
    color: #526459;
    font-family: inherit;
    font-size: 11px;
    transition: border-color .2s, box-shadow .2s;
}

.pengajuan-search {
    width: 100%;
    padding-left: 37px;
}

.pengajuan-filter {
    min-width: 175px;
    cursor: pointer;
}

.pengajuan-search:focus,
.pengajuan-filter:focus {
    border-color: #75a487;
    box-shadow: 0 0 0 3px #41825817;
}

.pengajuan-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.pengajuan-table {
    width: 100%;
    min-width: 790px;
    border-collapse: collapse;
}

.pengajuan-table th {
    padding: 14px 18px;
    background: #f8faf7;
    color: #78877d;
    text-align: left;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .45px;
    white-space: nowrap;
}

.pengajuan-table td {
    padding: 15px 18px;
    border-top: 1px solid #eef1ed;
    color: #52645a;
    font-size: 11px;
    vertical-align: middle;
}

.pengajuan-table tbody tr {
    transition: background .15s;
}

.pengajuan-table tbody tr:hover {
    background: #fbfdfb;
}

.pengajuan-calon {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 165px;
}

.pengajuan-avatar {
    display: grid;
    place-items: center;
    width: 36px;
    height: 36px;
    flex: none;
    border-radius: 10px;
    background: #eaf3ec;
    color: #347653;
    font-size: 11px;
    font-weight: 800;
}

.pengajuan-nama {
    color: #294737;
    font-size: 11px;
    font-weight: 800;
}

.pengajuan-caption {
    margin-top: 4px;
    color: #9aa39c;
    font-size: 10px;
}

.pengajuan-kode {
    color: #47765a;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.pengajuan-kamar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    padding: 6px 9px;
    border-radius: 6px;
    background: #f0f4f0;
    color: #45644f;
    font-size: 10px;
    font-weight: 800;
}

.pengajuan-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.pengajuan-status::before {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    content: "";
}

.pengajuan-status.menunggu {
    background: #fff6e6;
    color: #aa7b2d;
}

.pengajuan-status.disetujui {
    background: #eaf5ed;
    color: #398052;
}

.pengajuan-status.ditolak {
    background: #faece9;
    color: #b85f50;
}

.pengajuan-empty {
    padding: 48px 20px;
    text-align: center;
}

.pengajuan-empty-icon {
    display: grid;
    place-items: center;
    width: 55px;
    height: 55px;
    margin: 0 auto 14px;
    border-radius: 16px;
    background: #edf4ee;
    color: #47845f;
}

.pengajuan-empty-icon svg {
    width: 25px;
    height: 25px;
}

.pengajuan-empty-title {
    color: #315541;
    font-size: 13px;
    font-weight: 800;
}

.pengajuan-empty-description {
    max-width: 390px;
    margin: 7px auto 0;
    color: #8b968e;
    font-size: 11px;
    line-height: 1.8;
}

.pengajuan-no-result {
    display: none;
}

.pengajuan-workflow {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-top: 18px;
}

.pengajuan-step {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 17px;
    background: #fff;
    border: 1px solid #e9eee9;
    border-radius: 10px;
}

.pengajuan-step-number {
    display: grid;
    place-items: center;
    width: 31px;
    height: 31px;
    flex: none;
    border-radius: 9px;
    background: #eaf3ec;
    color: #347653;
    font-size: 10px;
    font-weight: 800;
}

.pengajuan-step-title {
    color: #315541;
    font-size: 11px;
    font-weight: 800;
}

.pengajuan-step-description {
    margin-top: 5px;
    color: #8b968e;
    font-size: 10px;
    line-height: 1.7;
}

.pengajuan-notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 18px;
    padding: 13px 16px;
    border: 1px solid #eee7d7;
    border-radius: 9px;
    background: #fffcf6;
    color: #8b7958;
    font-size: 10px;
    line-height: 1.8;
}

.pengajuan-notice svg {
    width: 17px;
    height: 17px;
    flex: none;
    margin-top: 1px;
}

.pengajuan-notice strong {
    color: #826c43;
}

@media(max-width: 1100px) {
    .pengajuan-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 700px) {
    .pengajuan-page {
        padding: 19px 15px 28px;
    }

    .pengajuan-heading {
        flex-direction: column;
    }

    .pengajuan-title {
        font-size: 23px;
    }

    .pengajuan-workflow {
        grid-template-columns: 1fr;
    }

    .pengajuan-panel-head {
        padding: 15px;
    }

    .pengajuan-tools {
        flex-wrap: wrap;
        padding: 13px;
    }

    .pengajuan-search-wrap {
        width: 100%;
        flex-basis: 100%;
    }

    .pengajuan-filter {
        width: 100%;
    }
}

@media(max-width: 420px) {
    .pengajuan-stats {
        grid-template-columns: 1fr;
        gap: 9px;
    }

    .pengajuan-stat {
        min-height: 85px;
    }

    .pengajuan-label {
        white-space: normal;
    }
}

/* PENYEMPURNAAN TAMPILAN PENGAJUAN SEWA */
.pengajuan-page {
    min-height: 0;
    padding: 19px 23px 25px;
}

.pengajuan-heading {
    gap: 14px;
    margin-bottom: 16px;
}

.pengajuan-eyebrow {
    font-size: 9px;
    letter-spacing: 1px;
}

.pengajuan-title {
    margin: 5px 0 4px;
    font-size: 23px;
    letter-spacing: -.55px;
}

.pengajuan-description {
    font-size: 11px;
    line-height: 1.55;
}

.pengajuan-label {
    gap: 7px;
    padding: 8px 11px;
    font-size: 10px;
}

.pengajuan-stats {
    gap: 11px;
    margin-bottom: 15px;
}

.pengajuan-stat {
    min-height: 84px;
    gap: 11px;
    padding: 12px 14px;
    border-radius: 10px;
}

.pengajuan-stat-icon {
    width: 38px;
    height: 38px;
    border-radius: 9px;
}

.pengajuan-stat-icon svg {
    width: 18px;
    height: 18px;
}

.pengajuan-stat-label {
    font-size: 10px;
}

.pengajuan-stat-value {
    margin-top: 3px;
    font-size: 22px;
}

.pengajuan-stat-note {
    margin-top: 2px;
    font-size: 9px;
}

.pengajuan-panel {
    border-radius: 10px;
}

.pengajuan-panel-head {
    padding: 14px 17px;
}

.pengajuan-panel-title {
    font-size: 13px;
}

.pengajuan-panel-subtitle {
    margin-top: 3px;
    font-size: 10px;
}

.pengajuan-total {
    padding: 6px 9px;
    font-size: 9px;
}

.pengajuan-tools {
    gap: 9px;
    padding: 11px 16px;
}

.pengajuan-search-wrap {
    width: 300px;
}

.pengajuan-search,
.pengajuan-filter {
    height: 36px;
    font-size: 10px;
}

.pengajuan-filter {
    min-width: 160px;
}

.pengajuan-table {
    min-width: 760px;
}

.pengajuan-table th {
    padding: 11px 14px;
    font-size: 9px;
}

.pengajuan-table td {
    padding: 11px 14px;
    font-size: 10px;
}

.pengajuan-calon {
    gap: 8px;
    min-width: 150px;
}

.pengajuan-avatar {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    font-size: 10px;
}

.pengajuan-nama,
.pengajuan-kode {
    font-size: 10px;
}

.pengajuan-caption {
    margin-top: 2px;
    font-size: 9px;
}

.pengajuan-kamar {
    min-width: 31px;
    padding: 5px 8px;
    font-size: 9px;
}

.pengajuan-status {
    gap: 5px;
    padding: 5px 8px;
    font-size: 9px;
}

.pengajuan-empty {
    padding: 35px 16px;
}

.pengajuan-empty-icon {
    width: 47px;
    height: 47px;
    margin-bottom: 11px;
    border-radius: 13px;
}

.pengajuan-empty-icon svg {
    width: 22px;
    height: 22px;
}

.pengajuan-empty-title {
    font-size: 12px;
}

.pengajuan-empty-description {
    margin-top: 5px;
    font-size: 10px;
    line-height: 1.65;
}

.pengajuan-workflow {
    gap: 11px;
    margin-top: 13px;
}

.pengajuan-step {
    gap: 10px;
    padding: 13px;
    border-radius: 9px;
}

.pengajuan-step-number {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    font-size: 9px;
}

.pengajuan-step-title {
    font-size: 10px;
}

.pengajuan-step-description {
    margin-top: 4px;
    font-size: 9px;
    line-height: 1.6;
}

.pengajuan-notice {
    gap: 9px;
    margin-top: 13px;
    padding: 10px 13px;
    font-size: 9px;
    line-height: 1.65;
}

.pengajuan-notice svg {
    width: 15px;
    height: 15px;
}

@media (min-width: 1400px) {
    .pengajuan-page {
        padding-right: 27px;
        padding-left: 27px;
    }
}

@media (max-width: 1100px) {
    .pengajuan-page {
        padding: 18px 18px 23px;
    }

    .pengajuan-stats {
        gap: 10px;
    }

    .pengajuan-stat {
        min-height: 80px;
    }
}

@media (max-width: 700px) {
    .pengajuan-page {
        padding: 16px 13px 22px;
    }

    .pengajuan-heading {
        margin-bottom: 14px;
    }

    .pengajuan-title {
        font-size: 21px;
    }

    .pengajuan-stats {
        gap: 9px;
        margin-bottom: 13px;
    }

    .pengajuan-stat {
        min-height: 76px;
        padding: 11px;
    }

    .pengajuan-panel-head {
        padding: 13px;
    }

    .pengajuan-tools {
        padding: 11px 12px;
    }

    .pengajuan-workflow {
        gap: 9px;
    }

    .pengajuan-step {
        padding: 12px;
    }
}

@media (max-width: 420px) {
    .pengajuan-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .pengajuan-stat {
        gap: 8px;
        min-height: 72px;
        padding: 9px;
    }

    .pengajuan-stat-icon {
        width: 32px;
        height: 32px;
    }

    .pengajuan-stat-value {
        font-size: 20px;
    }

    .pengajuan-stat-note {
        font-size: 8px;
    }

    .pengajuan-label {
        white-space: normal;
    }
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

        @php
            $menus = [
                ['judul'=>'RUANG KERJA','items'=>[
                    ['Dashboard','grid',null],
                    ['Data Kamar','door','data-kamar'],
                    ['Fasilitas','spark','fasilitas'],
                    ['Kalender Kamar','calendar','kalender-kamar'],
                    ['Data Penyewa','users','data-penyewa'],
                    ['Pengajuan Sewa','clipboard','pengajuan-sewa'],
                    ['Data Penyewaan','contract','data-penyewaan'],
                    ['Perpanjangan Sewa','clock','perpanjangan-sewa']
                ]],
                ['judul'=>'KEUANGAN','items'=>[
                    ['Tagihan','receipt','tagihan'],
                    ['Pembayaran','wallet','pembayaran'],
                    ['Riwayat Transaksi','history','riwayat-transaksi'],
                    ['Nota dan Kuitansi','file','nota-kuitansi'],
                    ['Laporan Keuangan','chart','laporan-keuangan']
                ]],
                ['judul'=>'LAYANAN','items'=>[
                    ['Laporan Kerusakan','alert','laporan-kerusakan'],
                    ['Surat Perjanjian','contract','surat-perjanjian'],
                    ['Pengingat WhatsApp','message','pengingat-whatsapp']
                ]],
                ['judul'=>'PENGATURAN','items'=>[
                    ['Pengaturan Kos','spark','pengaturan-kos'],
                    ['Pengaturan Pembayaran','wallet','pengaturan-pembayaran'],
                    ['Pengaturan Denda','receipt','pengaturan-denda'],
                    ['Akun Admin','users','akun-admin']
                ]],
                ['judul'=>'SISTEM','items'=>[
                    ['Riwayat Aktivitas','history','riwayat-aktivitas']
                ]]
            ];
        @endphp

        <nav class="side-nav" id="sideNavigation">
            @foreach($menus as $kelompok)
                <div class="nav-group">
                    <div class="nav-title">{{ $kelompok['judul'] }}</div>

                    @foreach($kelompok['items'] as [$label,$icon,$slug])
                        @php
                            $routeKhusus = [
                                'data-kamar' => 'admin.dashboard.kamar',
                                'fasilitas' => 'admin.dashboard.fasilitas',
                                'kalender-kamar' => 'admin.dashboard.kalender',
                                'data-penyewa' => 'admin.dashboard.penyewa',
                                'pengajuan-sewa' => 'admin.dashboard.pengajuan-sewa',
                            ];

                            $aktif = $slug === null
                                ? request()->routeIs('admin.dashboard')
                                : (isset($routeKhusus[$slug])
                                    ? request()->routeIs($routeKhusus[$slug])
                                    : request()->route('slug') === $slug);

                            $alamat = $slug === null
                                ? route('admin.dashboard')
                                : (isset($routeKhusus[$slug])
                                    ? route($routeKhusus[$slug])
                                    : route('admin.dashboard.modul', ['slug' => $slug]));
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
            'judulTopbar' => 'Pengajuan Sewa',
            'identitasTopbar' => $dataIdentitas['identitas']
        ])

        <main class="pengajuan-page">
            <header class="pengajuan-heading">
                <div>
                    <div class="pengajuan-eyebrow">MANAJEMEN PENYEWAAN</div>
                    <h1 class="pengajuan-title">Pengajuan Sewa</h1>
                    <p class="pengajuan-description">
                        Kelola permohonan calon penyewa sebelum diproses menjadi penyewaan.
                    </p>
                </div>

                <div class="pengajuan-label">
                    <span></span>
                    Tahap penerimaan penyewa
                </div>
            </header>

            <section class="pengajuan-stats">
                <article class="pengajuan-stat">
                    <div class="pengajuan-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="4" y="3" width="16" height="18" rx="2"/>
                            <path d="M8 8h8M8 12h8M8 16h5"/>
                        </svg>
                    </div>
                    <div>
                        <div class="pengajuan-stat-label">Total Pengajuan</div>
                        <div class="pengajuan-stat-value">{{ $totalPengajuan }}</div>
                        <div class="pengajuan-stat-note">Seluruh permohonan tercatat</div>
                    </div>
                </article>

                <article class="pengajuan-stat">
                    <div class="pengajuan-stat-icon gold">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                    <div>
                        <div class="pengajuan-stat-label">Menunggu Pemeriksaan</div>
                        <div class="pengajuan-stat-value">{{ $totalMenunggu }}</div>
                        <div class="pengajuan-stat-note">Perlu ditinjau pengelola</div>
                    </div>
                </article>

                <article class="pengajuan-stat">
                    <div class="pengajuan-stat-icon blue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 2.5 2.5L16 9"/>
                        </svg>
                    </div>
                    <div>
                        <div class="pengajuan-stat-label">Disetujui</div>
                        <div class="pengajuan-stat-value">{{ $totalDisetujui }}</div>
                        <div class="pengajuan-stat-note">Permohonan telah diterima</div>
                    </div>
                </article>

                <article class="pengajuan-stat">
                    <div class="pengajuan-stat-icon red">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m9 9 6 6m0-6-6 6"/>
                        </svg>
                    </div>
                    <div>
                        <div class="pengajuan-stat-label">Ditolak</div>
                        <div class="pengajuan-stat-value">{{ $totalDitolak }}</div>
                        <div class="pengajuan-stat-note">Permohonan tidak diterima</div>
                    </div>
                </article>
            </section>

            <section class="pengajuan-panel">
                <div class="pengajuan-panel-head">
                    <div>
                        <div class="pengajuan-panel-title">Daftar Pengajuan Sewa</div>
                        <div class="pengajuan-panel-subtitle">
                            Pantau permohonan dan proses pemeriksaan calon penyewa
                        </div>
                    </div>

                    <span class="pengajuan-total">
                        {{ $totalPengajuan }} pengajuan
                    </span>
                </div>

                <div class="pengajuan-tools">
                    <div class="pengajuan-search-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="10.8" cy="10.8" r="6.8"/>
                            <path d="m16 16 4.5 4.5"/>
                        </svg>
                        <input
                            type="search"
                            class="pengajuan-search"
                            id="cariPengajuan"
                            placeholder="Cari nama atau nomor pengajuan..."
                            aria-label="Cari pengajuan"
                        >
                    </div>

                    <select class="pengajuan-filter" id="filterPengajuan" aria-label="Filter status pengajuan">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu Pemeriksaan</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>

                <div class="pengajuan-table-wrap">
                    <table class="pengajuan-table">
                        <thead>
                            <tr>
                                <th>CALON PENYEWA</th>
                                <th>NOMOR PENGAJUAN</th>
                                <th>KAMAR</th>
                                <th>JENIS SEWA</th>
                                <th>TANGGAL PENGAJUAN</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>

                        <tbody id="daftarPengajuan">
                            @forelse($pengajuan as $item)
                                @php
                                    $statusAsli = $item['status'] ?? 'Menunggu pemeriksaan';
                                    $statusKunci = $statusPengajuan($statusAsli);
                                @endphp

                                <tr
                                    class="baris-pengajuan"
                                    data-status="{{ $statusKunci }}"
                                    data-search="{{ strtolower(($item['nama'] ?? '') . ' ' . ($item['kode'] ?? '') . ' ' . ($item['kamar'] ?? '') . ' ' . ($item['jenis'] ?? '') . ' ' . $statusAsli) }}"
                                >
                                    <td>
                                        <div class="pengajuan-calon">
                                            <div class="pengajuan-avatar">
                                                {{ $item['inisial'] ?? 'PS' }}
                                            </div>
                                            <div>
                                                <div class="pengajuan-nama">
                                                    {{ $item['nama'] ?? 'Nama tidak tersedia' }}
                                                </div>
                                                <div class="pengajuan-caption">
                                                    Calon penyewa
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="pengajuan-kode">
                                            {{ $item['kode'] ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="pengajuan-kamar">
                                            {{ $item['kamar'] ?? '-' }}
                                        </span>
                                    </td>

                                    <td>{{ $item['jenis'] ?? '-' }}</td>

                                    <td>{{ $item['tanggal'] ?? '-' }}</td>

                                    <td>
                                        <span class="pengajuan-status {{ $statusKunci }}">
                                            {{ $statusAsli }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="pengajuan-empty">
                                            <div class="pengajuan-empty-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <rect x="4" y="3" width="16" height="18" rx="2"/>
                                                    <path d="M8 8h8M8 12h8M8 16h5"/>
                                                </svg>
                                            </div>
                                            <div class="pengajuan-empty-title">
                                                Belum Ada Pengajuan Sewa
                                            </div>
                                            <p class="pengajuan-empty-description">
                                                Pengajuan calon penyewa akan ditampilkan di sini setelah tersedia.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                            <tr class="pengajuan-no-result" id="hasilKosong">
                                <td colspan="6">
                                    <div class="pengajuan-empty">
                                        <div class="pengajuan-empty-title">
                                            Pengajuan Tidak Ditemukan
                                        </div>
                                        <p class="pengajuan-empty-description">
                                            Coba ubah kata pencarian atau pilih status yang berbeda.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="pengajuan-workflow">
                <article class="pengajuan-step">
                    <div class="pengajuan-step-number">01</div>
                    <div>
                        <div class="pengajuan-step-title">Pemeriksaan Identitas</div>
                        <div class="pengajuan-step-description">
                            Periksa identitas, kontak, dan informasi calon penyewa.
                        </div>
                    </div>
                </article>

                <article class="pengajuan-step">
                    <div class="pengajuan-step-number">02</div>
                    <div>
                        <div class="pengajuan-step-title">Pemeriksaan Kamar</div>
                        <div class="pengajuan-step-description">
                            Pastikan kamar tersedia dan periode sewa tidak berbenturan.
                        </div>
                    </div>
                </article>

                <article class="pengajuan-step">
                    <div class="pengajuan-step-number">03</div>
                    <div>
                        <div class="pengajuan-step-title">Keputusan Pengelola</div>
                        <div class="pengajuan-step-description">
                            Setujui atau tolak permohonan berdasarkan hasil pemeriksaan.
                        </div>
                    </div>
                </article>
            </section>

            <div class="pengajuan-notice">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5m0-8h.01"/>
                </svg>
                <div>
                    <strong>Informasi pratinjau:</strong>
                    Data pada halaman ini masih bersumber dari berkas data contoh untuk pengembangan tampilan. Proses pemeriksaan, persetujuan, penolakan, dan penyimpanan pengajuan ke database belum diaktifkan.
                </div>
            </div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tombolMenu = document.getElementById('mobileMenu');
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (tombolMenu && sidebar) {
        tombolMenu.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            overlay?.classList.toggle('show');
        });
    }

    if (overlay && sidebar) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });
    }

    const pencarianMenu = document.getElementById('menuSearch');

    if (pencarianMenu) {
        pencarianMenu.addEventListener('keydown', function (event) {
            if (event.key !== 'Enter') return;

            const kata = this.value.trim().toLowerCase();
            if (!kata) return;

            const tautan = [...document.querySelectorAll('#sideNavigation .nav-link')];
            const cocok = tautan.find(link =>
                link.textContent.toLowerCase().includes(kata)
            );

            if (cocok) {
                window.location.href = cocok.href;
            } else {
                alert('Menu atau halaman tidak ditemukan.');
            }
        });
    }

    const pencarian = document.getElementById('cariPengajuan');
    const filter = document.getElementById('filterPengajuan');
    const baris = [...document.querySelectorAll('.baris-pengajuan')];
    const hasilKosong = document.getElementById('hasilKosong');

    function saringPengajuan() {
        const kata = (pencarian?.value || '').trim().toLowerCase();
        const status = filter?.value || '';
        let jumlahTampil = 0;

        baris.forEach(function (item) {
            const cocokKata = (item.dataset.search || '').includes(kata);
            const cocokStatus = !status || item.dataset.status === status;
            const tampil = cocokKata && cocokStatus;

            item.style.display = tampil ? '' : 'none';

            if (tampil) jumlahTampil++;
        });

        if (hasilKosong) {
            hasilKosong.style.display = jumlahTampil === 0 ? 'table-row' : 'none';
        }
    }

    pencarian?.addEventListener('input', saringPengajuan);
    filter?.addEventListener('change', saringPengajuan);
});
</script>
@endpush