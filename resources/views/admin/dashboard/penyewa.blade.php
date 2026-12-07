@extends('layouts.admin')

@php
    $dataIdentitas = require resource_path('data/data_contoh_admin.php');
    $dataPenyewa = require resource_path('data/data_contoh_penyewa.php');

    $penyewa = $dataPenyewa['penyewa'] ?? [];
    $kamar = $dataPenyewa['kamar'] ?? [];
    $sewa = $dataPenyewa['sewa'] ?? [];
    $tagihan = $dataPenyewa['tagihan'] ?? [];
    $pembayaran = $dataPenyewa['pembayaran_terakhir'] ?? [];

    $namaPenyewa = $penyewa['nama'] ?? 'Penyewa';
    $inisialPenyewa = $penyewa['inisial'] ?? 'P';
    $statusSewa = $sewa['status'] ?? 'Tidak diketahui';
    $statusTagihan = $tagihan['status'] ?? 'Tidak diketahui';
    $tanggalMulai = $sewa['tanggal_mulai'] ?? '-';
    $tanggalSelesai = $sewa['tanggal_selesai'] ?? '-';

    $daftarPenyewa = [[
        'nama' => $namaPenyewa,
        'inisial' => $inisialPenyewa,
        'email' => $penyewa['email'] ?? '-',
        'telepon' => $penyewa['telepon'] ?? '-',
        'kamar' => $kamar['nomor'] ?? '-',
        'tipe_kamar' => $kamar['tipe'] ?? '-',
        'tanggal_mulai' => $tanggalMulai,
        'tanggal_selesai' => $tanggalSelesai,
        'status' => $statusSewa,
        'tagihan' => $statusTagihan,
        'jumlah_tagihan' => $tagihan['jumlah'] ?? '-',
    ]];

    $jumlahContoh = count($daftarPenyewa);
    $jumlahAktif = collect($daftarPenyewa)->filter(function ($item) {
        return strtolower($item['status']) === 'aktif';
    })->count();

    $jumlahBelumLunas = collect($daftarPenyewa)->filter(function ($item) {
        return strtolower($item['tagihan']) !== 'lunas';
    })->count();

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

@section('judul', 'Data Penyewa')

@push('styles')
<style>
/* ==========================================================
   KOSMANAGER - HALAMAN DIREKTORI PENYEWA
   Seluruh aturan dibatasi pada halaman ini.
   Sidebar dan topbar global tidak diubah.
   ========================================================== */

.penyewa-page {
    --ps-green: #174b38;
    --ps-green-dark: #103b2c;
    --ps-green-soft: #edf5ef;
    --ps-text: #26372f;
    --ps-muted: #87938b;
    --ps-border: #e8eee9;
    --ps-canvas: #f6f8f6;
    width: 100%;
    min-width: 0;
    min-height: calc(100vh - 61px);
    padding: 27px 30px 34px;
    background: var(--ps-canvas);
    color: var(--ps-text);
    box-sizing: border-box;
}

.penyewa-page *,
.penyewa-page *::before,
.penyewa-page *::after {
    box-sizing: border-box;
}

.penyewa-page button,
.penyewa-page input,
.penyewa-page select {
    font: inherit;
}

.penyewa-page button {
    cursor: pointer;
}

.penyewa-page button:focus-visible,
.penyewa-page input:focus-visible,
.penyewa-page select:focus-visible {
    outline: 3px solid rgba(55, 128, 84, .19);
    outline-offset: 2px;
}

/* Kepala halaman */

.ps-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 22px;
    margin-bottom: 22px;
}

.ps-heading-copy {
    min-width: 0;
}

.ps-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
    color: #98a39b;
    font-size: 10px;
    font-weight: 600;
}

.ps-breadcrumb strong {
    color: #47745a;
    font-weight: 800;
}

.ps-eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 7px;
    color: #548166;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.ps-eyebrow::before {
    width: 19px;
    height: 2px;
    border-radius: 5px;
    background: #5a9670;
    content: "";
}

.ps-title {
    margin: 0;
    color: #173f30;
    font-size: 29px;
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -.9px;
}

.ps-description {
    max-width: 610px;
    margin: 8px 0 0;
    color: #849087;
    font-size: 11px;
    line-height: 1.8;
}

.ps-heading-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 9px;
    flex-wrap: wrap;
}

.ps-preview-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-height: 36px;
    padding: 0 12px;
    border: 1px solid #eadfbe;
    border-radius: 8px;
    background: #fffaf0;
    color: #8b7543;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.ps-preview-label span {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #c69d4d;
}

.ps-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 37px;
    padding: 0 14px;
    border: 1px solid #dce7df;
    border-radius: 8px;
    background: #fff;
    color: #376b4c;
    font-size: 10px;
    font-weight: 800;
    transition: background .2s ease, border-color .2s ease, transform .2s ease;
}

.ps-button:hover {
    transform: translateY(-1px);
    border-color: #b8d0bf;
    background: #f4f8f4;
}

.ps-button svg {
    width: 15px;
    height: 15px;
}

/* Banner pengantar */

.ps-intro {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    min-height: 116px;
    margin-bottom: 17px;
    padding: 21px 25px;
    overflow: hidden;
    border: 1px solid #dce9df;
    border-radius: 12px;
    background: linear-gradient(110deg, #edf5ef 0%, #f7faf6 58%, #edf4ef 100%);
}

.ps-intro::after {
    position: absolute;
    top: -65px;
    right: 9%;
    width: 220px;
    height: 220px;
    border: 1px solid rgba(58, 111, 76, .09);
    border-radius: 50%;
    box-shadow: 0 0 0 25px rgba(58, 111, 76, .025), 0 0 0 50px rgba(58, 111, 76, .02);
    content: "";
    pointer-events: none;
}

.ps-intro-copy {
    position: relative;
    z-index: 1;
    max-width: 600px;
}

.ps-intro-kicker {
    margin-bottom: 6px;
    color: #62836c;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.15px;
    text-transform: uppercase;
}

.ps-intro-title {
    margin: 0;
    color: #204a35;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: -.3px;
}

.ps-intro-text {
    margin: 6px 0 0;
    color: #75877a;
    font-size: 10px;
    line-height: 1.7;
}

.ps-intro-mark {
    position: relative;
    z-index: 1;
    display: grid;
    flex: 0 0 65px;
    width: 65px;
    height: 65px;
    place-items: center;
    border: 1px solid rgba(65, 119, 80, .15);
    border-radius: 19px;
    background: rgba(255, 255, 255, .68);
    color: #39724d;
}

.ps-intro-mark svg {
    width: 29px;
    height: 29px;
}

/* Kartu ringkasan */

.ps-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 20px;
}

.ps-stat {
    position: relative;
    min-width: 0;
    min-height: 112px;
    padding: 15px 16px;
    overflow: hidden;
    border: 1px solid var(--ps-border);
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(29, 59, 39, .025);
}

.ps-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.ps-stat-label {
    color: #89958d;
    font-size: 9px;
    font-weight: 700;
}

.ps-stat-icon {
    display: grid;
    flex: 0 0 31px;
    width: 31px;
    height: 31px;
    place-items: center;
    border-radius: 9px;
    background: #edf5ef;
    color: #39714d;
}

.ps-stat-icon svg {
    width: 15px;
    height: 15px;
}

.ps-stat-icon.gold {
    background: #fbf5e8;
    color: #a17b36;
}

.ps-stat-icon.blue {
    background: #edf3f8;
    color: #527b9a;
}

.ps-stat-icon.rose {
    background: #fbefed;
    color: #b56c5f;
}

.ps-stat-value {
    margin-top: 8px;
    color: #244b35;
    font-size: 25px;
    line-height: 1.1;
    font-weight: 800;
    letter-spacing: -.8px;
}

.ps-stat-value.date {
    font-size: 15px;
    letter-spacing: -.2px;
}

.ps-stat-note {
    margin-top: 6px;
    color: #9aa49d;
    font-size: 9px;
    line-height: 1.5;
}

/* Area kerja utama */

.ps-workspace {
    display: grid;
    grid-template-columns: minmax(0, 1.48fr) minmax(310px, .82fr);
    align-items: start;
    gap: 17px;
}

.ps-panel {
    min-width: 0;
    border: 1px solid var(--ps-border);
    border-radius: 11px;
    background: #fff;
    box-shadow: 0 3px 13px rgba(29, 59, 39, .025);
}

.ps-panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 17px 18px 15px;
    border-bottom: 1px solid #edf1ed;
}

.ps-panel-heading {
    min-width: 0;
}

.ps-panel-title {
    margin: 0;
    color: #294534;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: -.2px;
}

.ps-panel-subtitle {
    margin: 5px 0 0;
    color: #929d95;
    font-size: 9px;
    line-height: 1.5;
}

.ps-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 25px;
    padding: 0 9px;
    border: 1px solid #e5eee7;
    border-radius: 6px;
    background: #f4f8f4;
    color: #548064;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

/* Direktori dan alat pencarian */

.ps-directory-tools {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 13px 17px;
    border-bottom: 1px solid #edf1ed;
}

.ps-search {
    position: relative;
    flex: 1;
    min-width: 120px;
}

.ps-search svg {
    position: absolute;
    top: 50%;
    left: 11px;
    width: 14px;
    height: 14px;
    color: #98a59b;
    transform: translateY(-50%);
    pointer-events: none;
}

.ps-search input {
    width: 100%;
    height: 35px;
    padding: 0 11px 0 33px;
    border: 1px solid #e7ece8;
    border-radius: 7px;
    background: #fbfcfb;
    color: #35483b;
    font-size: 9px;
    outline: none;
}

.ps-search input:focus {
    border-color: #a8c7b0;
    background: #fff;
}

.ps-search input::placeholder {
    color: #a7b0a9;
}

.ps-filter {
    width: 120px;
    height: 35px;
    padding: 0 9px;
    border: 1px solid #e7ece8;
    border-radius: 7px;
    background: #fff;
    color: #627267;
    font-size: 9px;
    outline: none;
}

/* Tabel direktori */

.ps-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.ps-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    white-space: nowrap;
}

.ps-table th {
    padding: 12px 13px;
    border-bottom: 1px solid #edf1ed;
    background: #fafcfb;
    color: #98a39b;
    font-size: 8px;
    font-weight: 800;
    letter-spacing: .55px;
}

.ps-table td {
    padding: 14px 13px;
    border-bottom: 1px solid #f0f3f0;
    color: #526258;
    font-size: 9px;
    vertical-align: middle;
}

.ps-table tbody tr {
    transition: background .15s ease;
}

.ps-table tbody tr:hover {
    background: #f8fbf8;
}

.ps-table tbody tr.selected {
    background: #f1f7f2;
}

.ps-table tbody tr:last-child td {
    border-bottom: 0;
}

.ps-person {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 160px;
}

.ps-avatar {
    display: grid;
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    place-items: center;
    border: 1px solid #dceade;
    border-radius: 10px;
    background: #eaf3ec;
    color: #326849;
    font-size: 10px;
    font-weight: 800;
}

.ps-person-name {
    color: #344b3b;
    font-size: 10px;
    font-weight: 800;
}

.ps-person-contact {
    margin-top: 4px;
    color: #9aa49d;
    font-size: 8px;
}

.ps-room-number {
    color: #365f43;
    font-size: 10px;
    font-weight: 800;
}

.ps-muted {
    margin-top: 4px;
    color: #9aa49d;
    font-size: 8px;
}

.ps-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    min-height: 23px;
    padding: 0 8px;
    border: 1px solid #dcecdf;
    border-radius: 20px;
    background: #f0f7f1;
    color: #47805a;
    font-size: 8px;
    font-weight: 800;
}

.ps-status::before {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: currentColor;
    content: "";
}

.ps-status.warning {
    border-color: #f0e5c9;
    background: #fff8e9;
    color: #a37c32;
}

.ps-status.danger {
    border-color: #f1d9d6;
    background: #fff2f0;
    color: #b66b61;
}

.ps-detail-button {
    min-height: 27px;
    padding: 0 9px;
    border: 1px solid #dfe9e1;
    border-radius: 6px;
    background: #fff;
    color: #477454;
    font-size: 8px;
    font-weight: 800;
}

.ps-detail-button:hover {
    border-color: #b8d0bd;
    background: #f1f7f2;
}

.ps-empty {
    display: none;
    padding: 27px 15px;
    color: #929e95;
    font-size: 10px;
    text-align: center;
}

/* Keterangan di bawah direktori */

.ps-table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 17px;
    border-top: 1px solid #edf1ed;
    color: #9aa49d;
    font-size: 8px;
}

.ps-table-footer strong {
    color: #68816f;
    font-weight: 800;
}

/* Panel profil */

.ps-profile-head {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 19px 18px;
    background: linear-gradient(120deg, #f1f7f2, #fbfdfb);
    border-bottom: 1px solid #e9f0ea;
}

.ps-profile-avatar {
    display: grid;
    flex: 0 0 49px;
    width: 49px;
    height: 49px;
    place-items: center;
    border: 2px solid #fff;
    border-radius: 15px;
    background: #dcece0;
    color: #285c3e;
    box-shadow: 0 2px 7px rgba(32, 79, 47, .08);
    font-size: 15px;
    font-weight: 800;
}

.ps-profile-info {
    min-width: 0;
}

.ps-profile-name {
    overflow: hidden;
    color: #264936;
    font-size: 13px;
    font-weight: 800;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.ps-profile-caption {
    margin-top: 4px;
    color: #8a998e;
    font-size: 9px;
}

.ps-profile-status {
    margin-top: 7px;
}

.ps-profile-body {
    padding: 0 18px;
}

.ps-detail-section {
    padding: 16px 0;
    border-bottom: 1px solid #edf1ed;
}

.ps-detail-section:last-child {
    border-bottom: 0;
}

.ps-section-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 12px;
    color: #48624f;
    font-size: 10px;
    font-weight: 800;
}

.ps-section-title svg {
    width: 14px;
    height: 14px;
    color: #639071;
}

.ps-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px 15px;
}

.ps-detail-item {
    min-width: 0;
}

.ps-detail-label {
    margin-bottom: 5px;
    color: #9aa49d;
    font-size: 8px;
    font-weight: 600;
}

.ps-detail-value {
    overflow-wrap: anywhere;
    color: #42584a;
    font-size: 9px;
    line-height: 1.55;
    font-weight: 700;
}

.ps-room-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px;
    border: 1px solid #e4ede5;
    border-radius: 8px;
    background: #f8fbf8;
}

.ps-room-card small {
    display: block;
    margin-bottom: 4px;
    color: #8c9a8f;
    font-size: 8px;
}

.ps-room-card strong {
    color: #285a3b;
    font-size: 20px;
    font-weight: 800;
}

.ps-room-card-side {
    color: #6c8071;
    font-size: 8px;
    line-height: 1.7;
    text-align: right;
}

.ps-facilities {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 10px;
}

.ps-facility {
    padding: 5px 7px;
    border: 1px solid #e6eee7;
    border-radius: 5px;
    background: #fff;
    color: #718277;
    font-size: 8px;
}

/* Tagihan dan pembayaran */

.ps-bill-card {
    padding: 12px;
    border: 1px solid #efe8d8;
    border-radius: 8px;
    background: #fffcf5;
}

.ps-bill-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.ps-bill-title {
    color: #796b4e;
    font-size: 9px;
    font-weight: 800;
}

.ps-bill-amount {
    margin-top: 10px;
    color: #4c543b;
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -.5px;
}

.ps-bill-note {
    margin-top: 5px;
    color: #9b927e;
    font-size: 8px;
    line-height: 1.6;
}

.ps-payment-list {
    margin-top: 12px;
}

.ps-payment-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding: 7px 0;
    border-bottom: 1px dashed #edf0ed;
    font-size: 8px;
}

.ps-payment-row:last-child {
    border-bottom: 0;
}

.ps-payment-row span {
    color: #929d95;
}

.ps-payment-row strong {
    color: #53665a;
    font-size: 8px;
    text-align: right;
}

/* Catatan dan footer */

.ps-notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 17px;
    padding: 13px 15px;
    border: 1px solid #e9e5d7;
    border-radius: 8px;
    background: #fffdf7;
    color: #8a805f;
    font-size: 9px;
    line-height: 1.7;
}

.ps-notice svg {
    flex: 0 0 15px;
    width: 15px;
    height: 15px;
    margin-top: 1px;
    color: #b08c49;
}

.ps-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 18px;
    padding-top: 12px;
    border-top: 1px solid #e8eee9;
    color: #a0aaa2;
    font-size: 8px;
}

/* Responsif */

@media (max-width: 1250px) {
    .penyewa-page {
        padding-right: 22px;
        padding-left: 22px;
    }

    .ps-workspace {
        grid-template-columns: minmax(0, 1.25fr) minmax(290px, .85fr);
    }

    .ps-table th,
    .ps-table td {
        padding-right: 10px;
        padding-left: 10px;
    }
}

@media (max-width: 1000px) {
    .ps-workspace {
        grid-template-columns: 1fr;
    }

    .ps-profile-body {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 22px;
    }

    .ps-detail-section:last-child {
        grid-column: 1 / -1;
    }
}

@media (max-width: 760px) {
    .penyewa-page {
        padding: 19px 15px 25px;
    }

    .ps-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 13px;
    }

    .ps-heading-actions {
        justify-content: flex-start;
    }

    .ps-title {
        font-size: 25px;
    }

    .ps-intro {
        min-height: 105px;
        padding: 17px;
    }

    .ps-intro-mark {
        flex-basis: 48px;
        width: 48px;
        height: 48px;
        border-radius: 13px;
    }

    .ps-intro-mark svg {
        width: 23px;
        height: 23px;
    }

    .ps-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .ps-stat {
        min-height: 103px;
        padding: 12px;
    }

    .ps-stat-value {
        font-size: 22px;
    }

    .ps-directory-tools {
        flex-wrap: wrap;
    }

    .ps-search {
        flex-basis: 100%;
    }

    .ps-filter {
        flex: 1;
        width: auto;
    }

    .ps-profile-body {
        display: block;
    }
}

@media (max-width: 430px) {
    .penyewa-page {
        padding-right: 12px;
        padding-left: 12px;
    }

    .ps-title {
        font-size: 23px;
    }

    .ps-description {
        font-size: 10px;
    }

    .ps-intro {
        align-items: flex-start;
    }

    .ps-intro-title {
        font-size: 14px;
    }

    .ps-intro-mark {
        display: none;
    }

    .ps-stat-label {
        font-size: 8px;
    }

    .ps-stat-value {
        font-size: 19px;
    }

    .ps-stat-value.date {
        font-size: 12px;
    }

    .ps-panel-header {
        padding-right: 13px;
        padding-left: 13px;
    }

    .ps-directory-tools {
        padding-right: 12px;
        padding-left: 12px;
    }

    .ps-table-footer,
    .ps-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .ps-detail-grid {
        gap: 11px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .penyewa-page *,
    .penyewa-page *::before,
    .penyewa-page *::after {
        scroll-behavior: auto !important;
        animation: none !important;
        transition: none !important;
    }
}

/* ==========================================================
   PENYEMPURNAAN TATA LETAK DATA PENYEWA V2
   Komposisi lebih padat, proporsional, dan mudah dibaca.
   ========================================================== */

.penyewa-page {
    padding: 20px 24px 25px;
}

.ps-heading {
    margin-bottom: 14px;
}

.ps-breadcrumb {
    margin-bottom: 7px;
    font-size: 10px;
}

.ps-eyebrow {
    margin-bottom: 5px;
    font-size: 9px;
}

.ps-title {
    font-size: 25px;
    letter-spacing: -.65px;
}

.ps-description {
    margin-top: 5px;
    font-size: 10px;
    line-height: 1.65;
}

.ps-preview-label,
.ps-button {
    min-height: 34px;
}

.ps-intro {
    min-height: 83px;
    margin-bottom: 13px;
    padding: 14px 19px;
    border-radius: 10px;
}

.ps-intro::after {
    top: -78px;
    width: 190px;
    height: 190px;
}

.ps-intro-kicker {
    margin-bottom: 4px;
    font-size: 8px;
}

.ps-intro-title {
    font-size: 15px;
}

.ps-intro-text {
    margin-top: 4px;
    font-size: 9px;
}

.ps-intro-mark {
    flex-basis: 49px;
    width: 49px;
    height: 49px;
    border-radius: 13px;
}

.ps-intro-mark svg {
    width: 23px;
    height: 23px;
}

.ps-stats {
    gap: 10px;
    margin-bottom: 14px;
}

.ps-stat {
    min-height: 91px;
    padding: 11px 13px;
    border-radius: 9px;
}

.ps-stat-label {
    font-size: 9px;
}

.ps-stat-icon {
    flex-basis: 28px;
    width: 28px;
    height: 28px;
    border-radius: 8px;
}

.ps-stat-icon svg {
    width: 14px;
    height: 14px;
}

.ps-stat-value {
    margin-top: 6px;
    font-size: 22px;
}

.ps-stat-value.date {
    font-size: 14px;
}

.ps-stat-note {
    margin-top: 4px;
    font-size: 8px;
}

.ps-workspace {
    grid-template-columns: minmax(0, 1.5fr) minmax(295px, .82fr);
    gap: 13px;
}

.ps-panel {
    border-radius: 9px;
}

.ps-panel-header {
    padding: 13px 15px 12px;
}

.ps-panel-title {
    font-size: 12px;
}

.ps-panel-subtitle {
    margin-top: 3px;
    font-size: 9px;
}

.ps-count {
    min-height: 23px;
    font-size: 9px;
}

.ps-directory-tools {
    gap: 7px;
    padding: 10px 14px;
}

.ps-search input,
.ps-filter {
    height: 33px;
    font-size: 9px;
}

.ps-table th {
    padding: 10px 11px;
    font-size: 8px;
}

.ps-table td {
    padding: 11px 11px;
    font-size: 9px;
}

.ps-person {
    gap: 8px;
    min-width: 145px;
}

.ps-avatar {
    flex-basis: 30px;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    font-size: 9px;
}

.ps-person-name {
    font-size: 9px;
}

.ps-person-contact,
.ps-muted {
    font-size: 8px;
}

.ps-status {
    min-height: 21px;
    padding: 0 7px;
    font-size: 8px;
}

.ps-detail-button {
    min-height: 25px;
}

.ps-table-footer {
    padding: 10px 14px;
}

.ps-profile-head {
    gap: 10px;
    padding: 14px 15px;
}

.ps-profile-avatar {
    flex-basis: 43px;
    width: 43px;
    height: 43px;
    border-radius: 12px;
    font-size: 13px;
}

.ps-profile-name {
    font-size: 12px;
}

.ps-profile-caption {
    font-size: 8px;
}

.ps-profile-body {
    padding: 0 15px;
}

.ps-detail-section {
    padding: 12px 0;
}

.ps-section-title {
    margin-bottom: 9px;
    font-size: 9px;
}

.ps-detail-grid {
    gap: 10px 12px;
}

.ps-detail-label {
    margin-bottom: 4px;
    font-size: 8px;
}

.ps-detail-value {
    font-size: 9px;
}

.ps-room-card {
    padding: 10px;
}

.ps-room-card strong {
    font-size: 18px;
}

.ps-facilities {
    gap: 4px;
    margin-top: 8px;
}

.ps-facility {
    padding: 4px 6px;
    font-size: 8px;
}

.ps-bill-card {
    padding: 10px;
}

.ps-bill-amount {
    margin-top: 7px;
    font-size: 18px;
}

.ps-payment-list {
    margin-top: 8px;
}

.ps-payment-row {
    padding: 6px 0;
}

.ps-notice {
    gap: 8px;
    margin-top: 12px;
    padding: 10px 12px;
    font-size: 8px;
}

.ps-footer {
    margin-top: 12px;
    padding-top: 9px;
}

@media (max-width: 1250px) {
    .penyewa-page {
        padding-right: 19px;
        padding-left: 19px;
    }

    .ps-workspace {
        grid-template-columns: minmax(0, 1.3fr) minmax(280px, .85fr);
    }
}

@media (max-width: 1000px) {
    .ps-workspace {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 760px) {
    .penyewa-page {
        padding: 17px 14px 22px;
    }

    .ps-heading {
        margin-bottom: 12px;
    }

    .ps-title {
        font-size: 23px;
    }

    .ps-intro {
        min-height: 76px;
        margin-bottom: 11px;
        padding: 13px 15px;
    }

    .ps-stats {
        gap: 8px;
        margin-bottom: 12px;
    }

    .ps-stat {
        min-height: 85px;
        padding: 10px;
    }

    .ps-directory-tools {
        padding: 9px 12px;
    }

    .ps-profile-body {
        display: block;
    }
}

@media (max-width: 430px) {
    .penyewa-page {
        padding-right: 11px;
        padding-left: 11px;
    }

    .ps-title {
        font-size: 21px;
    }

    .ps-intro-title {
        font-size: 13px;
    }

    .ps-stat-value {
        font-size: 19px;
    }
}


/* ==========================================================
   PENYEMPURNAAN DATA PENYEWA V3 - HEADER PROPORSIONAL
   Menyederhanakan area atas tanpa mengubah fungsi halaman.
   ========================================================== */

.penyewa-page {
    padding: 17px 23px 23px;
}

.ps-heading {
    align-items: center;
    gap: 18px;
    margin-bottom: 12px;
}

.ps-heading-copy {
    flex: 1;
}

.ps-breadcrumb {
    gap: 7px;
    margin-bottom: 5px;
    font-size: 9px;
}

.ps-eyebrow {
    display: none;
}

.ps-title {
    font-size: 23px;
    line-height: 1.25;
    letter-spacing: -.55px;
}

.ps-description {
    max-width: 570px;
    margin-top: 4px;
    font-size: 10px;
    line-height: 1.55;
}

.ps-heading-actions {
    flex: 0 0 auto;
    gap: 8px;
}

.ps-preview-label,
.ps-button {
    min-height: 33px;
    padding-right: 11px;
    padding-left: 11px;
    border-radius: 7px;
    font-size: 9px;
}

.ps-intro {
    min-height: 70px;
    margin-bottom: 11px;
    padding: 11px 17px;
    border-radius: 9px;
}

.ps-intro::after {
    top: -85px;
    right: 8%;
    width: 175px;
    height: 175px;
}

.ps-intro-kicker {
    margin-bottom: 3px;
    font-size: 8px;
    letter-spacing: .9px;
}

.ps-intro-title {
    font-size: 14px;
    line-height: 1.35;
}

.ps-intro-text {
    margin-top: 3px;
    font-size: 9px;
    line-height: 1.5;
}

.ps-intro-mark {
    flex-basis: 43px;
    width: 43px;
    height: 43px;
    border-radius: 11px;
}

.ps-intro-mark svg {
    width: 21px;
    height: 21px;
}

.ps-stats {
    gap: 10px;
    margin-bottom: 13px;
}

.ps-stat {
    min-height: 84px;
    padding: 10px 12px;
    border-radius: 8px;
}

.ps-stat-label {
    font-size: 8.5px;
}

.ps-stat-icon {
    flex-basis: 26px;
    width: 26px;
    height: 26px;
    border-radius: 7px;
}

.ps-stat-icon svg {
    width: 13px;
    height: 13px;
}

.ps-stat-value {
    margin-top: 5px;
    font-size: 21px;
}

.ps-stat-value.date {
    font-size: 13px;
}

.ps-stat-note {
    margin-top: 3px;
    font-size: 8px;
}

.ps-workspace {
    gap: 12px;
}

.ps-panel-header {
    padding: 12px 14px 11px;
}

.ps-directory-tools {
    padding: 9px 13px;
}

.ps-profile-head {
    padding: 13px 14px;
}

@media (max-width: 1000px) {
    .ps-workspace {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 760px) {
    .penyewa-page {
        padding: 16px 14px 22px;
    }

    .ps-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 11px;
    }

    .ps-heading-actions {
        width: 100%;
        justify-content: flex-start;
    }

    .ps-title {
        font-size: 22px;
    }

    .ps-intro {
        min-height: 68px;
        padding: 11px 13px;
    }

    .ps-intro-title {
        font-size: 13px;
    }

    .ps-stats {
        gap: 8px;
        margin-bottom: 11px;
    }

    .ps-stat {
        min-height: 81px;
        padding: 9px 10px;
    }
}

@media (max-width: 430px) {
    .penyewa-page {
        padding-right: 11px;
        padding-left: 11px;
    }

    .ps-title {
        font-size: 21px;
    }

    .ps-description {
        font-size: 9px;
    }

    .ps-preview-label,
    .ps-button {
        min-height: 31px;
        font-size: 8px;
    }

    .ps-intro-mark {
        display: none;
    }

    .ps-stat-value {
        font-size: 19px;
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
            'judulTopbar' => 'Data Penyewa',
            'identitasTopbar' => $dataIdentitas['identitas'] ?? []
        ])

        <main class="penyewa-page">
            <header class="ps-heading">
                <div class="ps-heading-copy">
                    <div class="ps-breadcrumb">
                        <span>Ruang Kerja</span>
                        <span>/</span>
                        <strong>Data Penyewa</strong>
                    </div>
                    <div class="ps-eyebrow">Manajemen Penghuni</div>
                    <h1 class="ps-title">Data Penyewa</h1>
                    <p class="ps-description">
                        Kelola informasi penghuni, penempatan kamar, masa sewa, dan pemantauan pembayaran kos dalam satu halaman.
                    </p>
                </div>

                <div class="ps-heading-actions">
                    <span class="ps-preview-label">
                        <span></span>
                        Data pratinjau
                    </span>

                    <button type="button" class="ps-button" id="eksporPenyewa">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3v12m-5-5 5 5 5-5"/>
                            <path d="M5 17v3h14v-3"/>
                        </svg>
                        Ekspor data
                    </button>
                </div>
            </header>

            <section class="ps-intro">
                <div class="ps-intro-copy">
                    <div class="ps-intro-kicker">Pusat informasi penghuni</div>
                    <h2 class="ps-intro-title">Pengelolaan penyewa lebih terarah.</h2>
                    <p class="ps-intro-text">
                        Lihat identitas penghuni, status kamar, periode kontrak, dan kewajiban pembayaran tanpa harus berpindah halaman.
                    </p>
                </div>
                <div class="ps-intro-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="8" r="3.2"/>
                        <path d="M3.5 19c.4-3.2 2.4-5 5.5-5s5.1 1.8 5.5 5"/>
                        <path d="M16 5.5a3 3 0 0 1 0 5.8M17 14c2.1.4 3.3 2 3.6 4"/>
                    </svg>
                </div>
            </section>

            <section class="ps-stats" aria-label="Ringkasan data penyewa">
                <article class="ps-stat">
                    <div class="ps-stat-top">
                        <span class="ps-stat-label">Data ditampilkan</span>
                        <span class="ps-stat-icon">
                            @include('admin.dashboard.partials.ikon', ['nama' => 'users'])
                        </span>
                    </div>
                    <div class="ps-stat-value">{{ $jumlahContoh }}</div>
                    <div class="ps-stat-note">Data contoh pada halaman ini</div>
                </article>

                <article class="ps-stat">
                    <div class="ps-stat-top">
                        <span class="ps-stat-label">Penyewa aktif</span>
                        <span class="ps-stat-icon">
                            @include('admin.dashboard.partials.ikon', ['nama' => 'user'])
                        </span>
                    </div>
                    <div class="ps-stat-value">{{ $jumlahAktif }}</div>
                    <div class="ps-stat-note">Berdasarkan status masa sewa</div>
                </article>

                <article class="ps-stat">
                    <div class="ps-stat-top">
                        <span class="ps-stat-label">Tagihan belum lunas</span>
                        <span class="ps-stat-icon gold">
                            @include('admin.dashboard.partials.ikon', ['nama' => 'receipt'])
                        </span>
                    </div>
                    <div class="ps-stat-value">{{ $jumlahBelumLunas }}</div>
                    <div class="ps-stat-note">Perlu dipantau pengelola</div>
                </article>

                <article class="ps-stat">
                    <div class="ps-stat-top">
                        <span class="ps-stat-label">Akhir masa sewa</span>
                        <span class="ps-stat-icon blue">
                            @include('admin.dashboard.partials.ikon', ['nama' => 'calendar'])
                        </span>
                    </div>
                    <div class="ps-stat-value date">{{ $tanggalSelesai }}</div>
                    <div class="ps-stat-note">Tanggal berakhir pada data terpilih</div>
                </article>
            </section>

            <section class="ps-workspace">
                <div class="ps-panel">
                    <div class="ps-panel-header">
                        <div class="ps-panel-heading">
                            <h2 class="ps-panel-title">Direktori Penyewa</h2>
                            <p class="ps-panel-subtitle">Daftar penghuni dan informasi penempatan kamar</p>
                        </div>
                        <span class="ps-count" id="jumlahHasil">{{ $jumlahContoh }} data</span>
                    </div>

                    <div class="ps-directory-tools">
                        <div class="ps-search">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m16 16 4 4"/>
                            </svg>
                            <input
                                type="search"
                                id="cariPenyewa"
                                placeholder="Cari nama, email, telepon, atau kamar..."
                                autocomplete="off"
                                aria-label="Cari penyewa">
                        </div>

                        <select class="ps-filter" id="filterStatus" aria-label="Filter status sewa">
                            <option value="">Semua status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Tidak aktif</option>
                        </select>

                        <select class="ps-filter" id="filterTagihan" aria-label="Filter status tagihan">
                            <option value="">Semua tagihan</option>
                            <option value="belum">Belum lunas</option>
                            <option value="lunas">Lunas</option>
                        </select>
                    </div>

                    <div class="ps-table-wrap">
                        <table class="ps-table">
                            <thead>
                                <tr>
                                    <th>PENYEWA</th>
                                    <th>KAMAR</th>
                                    <th>PERIODE SEWA</th>
                                    <th>STATUS</th>
                                    <th>TAGIHAN</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="daftarBarisPenyewa">
                                @foreach($daftarPenyewa as $item)
                                    @php
                                        $statusAktif = strtolower($item['status']) === 'aktif';
                                        $tagihanLunas = strtolower($item['tagihan']) === 'lunas';
                                        $kataCari = strtolower(implode(' ', [
                                            $item['nama'],
                                            $item['email'],
                                            $item['telepon'],
                                            $item['kamar'],
                                            $item['tipe_kamar'],
                                        ]));
                                    @endphp

                                    <tr
                                        class="ps-row-penyewa selected"
                                        data-cari="{{ $kataCari }}" data-email="{{ $item['email'] }}"
                                        data-status="{{ $statusAktif ? 'aktif' : 'nonaktif' }}"
                                        data-tagihan="{{ $tagihanLunas ? 'lunas' : 'belum' }}">
                                        <td>
                                            <div class="ps-person">
                                                <span class="ps-avatar">{{ $item['inisial'] }}</span>
                                                <div>
                                                    <div class="ps-person-name">{{ $item['nama'] }}</div>
                                                    <div class="ps-person-contact">{{ $item['telepon'] }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ps-room-number">{{ $item['kamar'] }}</div>
                                            <div class="ps-muted">{{ $item['tipe_kamar'] }}</div>
                                        </td>
                                        <td>
                                            <div>{{ $item['tanggal_mulai'] }}</div>
                                            <div class="ps-muted">s.d. {{ $item['tanggal_selesai'] }}</div>
                                        </td>
                                        <td>
                                            <span class="ps-status {{ $statusAktif ? '' : 'danger' }}">
                                                {{ $item['status'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="ps-status {{ $tagihanLunas ? '' : 'warning' }}">
                                                {{ $item['tagihan'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <button type="button" class="ps-detail-button" data-pilih-penyewa>
                                                Lihat
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="ps-empty" id="hasilKosong">
                            Tidak ada data penyewa yang sesuai dengan pencarian atau filter.
                        </div>
                    </div>

                    <div class="ps-table-footer">
                        <span>Menampilkan <strong id="jumlahFooter">{{ $jumlahContoh }} data contoh</strong></span>
                        <span>Direktori penghuni KosManager</span>
                    </div>
                </div>

                <aside class="ps-panel">
                    <div class="ps-panel-header">
                        <div class="ps-panel-heading">
                            <h2 class="ps-panel-title">Profil Penyewa</h2>
                            <p class="ps-panel-subtitle">Informasi penghuni yang dipilih</p>
                        </div>
                        <span class="ps-count">Detail</span>
                    </div>

                    <div class="ps-profile-head">
                        <div class="ps-profile-avatar">{{ $inisialPenyewa }}</div>
                        <div class="ps-profile-info">
                            <div class="ps-profile-name">{{ $namaPenyewa }}</div>
                            <div class="ps-profile-caption">Penghuni kamar {{ $kamar['nomor'] ?? '-' }}</div>
                            <div class="ps-profile-status">
                                <span class="ps-status {{ strtolower($statusSewa) === 'aktif' ? '' : 'danger' }}">
                                    {{ $statusSewa }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="ps-profile-body">
                        <section class="ps-detail-section">
                            <h3 class="ps-section-title">
                                @include('admin.dashboard.partials.ikon', ['nama' => 'user'])
                                Identitas penghuni
                            </h3>
                            <div class="ps-detail-grid">
                                <div class="ps-detail-item">
                                    <div class="ps-detail-label">Alamat email</div>
                                    <div class="ps-detail-value">{{ $penyewa['email'] ?? '-' }}</div>
                                </div>
                                <div class="ps-detail-item">
                                    <div class="ps-detail-label">Nomor telepon</div>
                                    <div class="ps-detail-value">{{ $penyewa['telepon'] ?? '-' }}</div>
                                </div>
                            </div>
                        </section>

                        <section class="ps-detail-section">
                            <h3 class="ps-section-title">
                                @include('admin.dashboard.partials.ikon', ['nama' => 'door'])
                                Penempatan kamar
                            </h3>

                            <div class="ps-room-card">
                                <div>
                                    <small>Nomor kamar</small>
                                    <strong>{{ $kamar['nomor'] ?? '-' }}</strong>
                                </div>
                                <div class="ps-room-card-side">
                                    {{ $kamar['tipe'] ?? '-' }}<br>
                                    {{ $kamar['luas'] ?? '-' }}
                                </div>
                            </div>

                            <div class="ps-detail-grid" style="margin-top:12px">
                                <div class="ps-detail-item">
                                    <div class="ps-detail-label">Harga sewa</div>
                                    <div class="ps-detail-value">{{ $kamar['harga'] ?? '-' }}</div>
                                </div>
                                <div class="ps-detail-item">
                                    <div class="ps-detail-label">Status kamar</div>
                                    <div class="ps-detail-value">{{ $kamar['status'] ?? '-' }}</div>
                                </div>
                            </div>

                            @if(!empty($kamar['fasilitas']))
                                <div class="ps-facilities">
                                    @foreach($kamar['fasilitas'] as $fasilitas)
                                        <span class="ps-facility">{{ $fasilitas }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </section>

                        <section class="ps-detail-section">
                            <h3 class="ps-section-title">
                                @include('admin.dashboard.partials.ikon', ['nama' => 'calendar'])
                                Masa sewa
                            </h3>
                            <div class="ps-detail-grid">
                                <div class="ps-detail-item">
                                    <div class="ps-detail-label">Tanggal mulai</div>
                                    <div class="ps-detail-value">{{ $tanggalMulai }}</div>
                                </div>
                                <div class="ps-detail-item">
                                    <div class="ps-detail-label">Tanggal berakhir</div>
                                    <div class="ps-detail-value">{{ $tanggalSelesai }}</div>
                                </div>
                                <div class="ps-detail-item">
                                    <div class="ps-detail-label">Jenis sewa</div>
                                    <div class="ps-detail-value">{{ $sewa['jenis'] ?? '-' }}</div>
                                </div>
                                <div class="ps-detail-item">
                                    <div class="ps-detail-label">Durasi</div>
                                    <div class="ps-detail-value">{{ $sewa['durasi'] ?? '-' }}</div>
                                </div>
                            </div>
                        </section>

                        <section class="ps-detail-section">
                            <h3 class="ps-section-title">
                                @include('admin.dashboard.partials.ikon', ['nama' => 'receipt'])
                                Tagihan dan pembayaran
                            </h3>

                            <div class="ps-bill-card">
                                <div class="ps-bill-top">
                                    <span class="ps-bill-title">Tagihan {{ $tagihan['periode'] ?? '' }}</span>
                                    <span class="ps-status {{ strtolower($statusTagihan) === 'lunas' ? '' : 'warning' }}">
                                        {{ $statusTagihan }}
                                    </span>
                                </div>
                                <div class="ps-bill-amount">{{ $tagihan['jumlah'] ?? '-' }}</div>
                                <div class="ps-bill-note">
                                    {{ $tagihan['nomor'] ?? '-' }}
                                    · Jatuh tempo {{ $tagihan['jatuh_tempo'] ?? '-' }}
                                </div>
                            </div>

                            <div class="ps-payment-list">
                                <div class="ps-payment-row">
                                    <span>Pembayaran terakhir</span>
                                    <strong>{{ $pembayaran['tanggal'] ?? '-' }}</strong>
                                </div>
                                <div class="ps-payment-row">
                                    <span>Jumlah dibayarkan</span>
                                    <strong>{{ $pembayaran['jumlah'] ?? '-' }}</strong>
                                </div>
                                <div class="ps-payment-row">
                                    <span>Metode pembayaran</span>
                                    <strong>{{ $pembayaran['metode'] ?? '-' }}</strong>
                                </div>
                                <div class="ps-payment-row">
                                    <span>Status verifikasi</span>
                                    <strong>{{ $pembayaran['status'] ?? '-' }}</strong>
                                </div>
                            </div>
                        </section>
                    </div>
                </aside>
            </section>

            <div class="ps-notice">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5m0-8h.01"/>
                </svg>
                <span>
                    Halaman ini masih menggunakan data contoh untuk pratinjau antarmuka. Informasi belum terhubung dengan database dan tidak mewakili jumlah penyewa sebenarnya. Pengelolaan tambah, ubah, dan hapus data akan diintegrasikan setelah alur data penyewa disiapkan.
                </span>
            </div>

            <footer class="ps-footer">
                <span>KosManager · Manajemen Data Penyewa</span>
                <span>Antarmuka pratinjau</span>
            </footer>
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pencarian = document.getElementById('cariPenyewa');
    const filterStatus = document.getElementById('filterStatus');
    const filterTagihan = document.getElementById('filterTagihan');
    const baris = Array.from(document.querySelectorAll('.ps-row-penyewa'));
    const hasilKosong = document.getElementById('hasilKosong');
    const jumlahHasil = document.getElementById('jumlahHasil');
    const jumlahFooter = document.getElementById('jumlahFooter');

    function saringPenyewa() {
        const kata = (pencarian?.value || '').trim().toLowerCase();
        const status = (filterStatus?.value || '').toLowerCase();
        const tagihan = (filterTagihan?.value || '').toLowerCase();
        let jumlahTampil = 0;

        baris.forEach(function (item) {
            const cocokKata = (item.dataset.cari || '').includes(kata);
            const cocokStatus = !status || item.dataset.status === status;
            const cocokTagihan = !tagihan || item.dataset.tagihan === tagihan;
            const tampil = cocokKata && cocokStatus && cocokTagihan;

            item.style.display = tampil ? '' : 'none';

            if (tampil) jumlahTampil++;
        });

        if (hasilKosong) {
            hasilKosong.style.display = jumlahTampil === 0 ? 'block' : 'none';
        }

        if (jumlahHasil) {
            jumlahHasil.textContent = jumlahTampil + ' data';
        }

        if (jumlahFooter) {
            jumlahFooter.textContent = jumlahTampil + ' data contoh';
        }
    }

    pencarian?.addEventListener('input', saringPenyewa);
    filterStatus?.addEventListener('change', saringPenyewa);
    filterTagihan?.addEventListener('change', saringPenyewa);

    // Ekspor hanya baris yang sedang terlihat.
    const tombolEkspor = document.getElementById('eksporPenyewa');

    tombolEkspor?.addEventListener('click', function () {
        const dataTerlihat = baris.filter(function (item) {
            return item.style.display !== 'none';
        });

        if (dataTerlihat.length === 0) {
            alert('Tidak ada data yang dapat diekspor.');
            return;
        }

        const kepala = [
            'Nama Penyewa',
            'Nomor Telepon',
            'Email',
            'Kamar',
            'Periode Mulai',
            'Periode Selesai',
            'Status Sewa',
            'Status Tagihan'
        ];

        const isi = dataTerlihat.map(function (item) {
            const sel = item.querySelectorAll('td');
            const periode = sel[2]?.innerText || '';
            const bagianPeriode = periode.split('s.d.');

            return [
                sel[0]?.querySelector('.ps-person-name')?.textContent.trim() || '',
                sel[0]?.querySelector('.ps-person-contact')?.textContent.trim() || '',
                item.dataset.email || '',
                sel[1]?.querySelector('.ps-room-number')?.textContent.trim() || '',
                bagianPeriode[0]?.trim() || '',
                bagianPeriode[1]?.trim() || '',
                sel[3]?.innerText.trim() || '',
                sel[4]?.innerText.trim() || ''
            ];
        });

        function amanCSV(nilai) {
            let teks = String(nilai ?? '');

            if (/^[=+\-@\t\r]/.test(teks)) {
                teks = "'" + teks;
            }

            return '"' + teks.replace(/"/g, '""') + '"';
        }

        const csv = [kepala, ...isi]
            .map(function (barisCSV) {
                return barisCSV.map(amanCSV).join(';');
            })
            .join('\r\n');

        const blob = new Blob(['\uFEFF' + csv], {
            type: 'text/csv;charset=utf-8;'
        });

        const url = URL.createObjectURL(blob);
        const tautan = document.createElement('a');

        tautan.href = url;
        tautan.download = 'data-penyewa-kosmanager.csv';
        document.body.appendChild(tautan);
        tautan.click();
        tautan.remove();

        setTimeout(function () {
            URL.revokeObjectURL(url);
        }, 1000);
    });

    // Memilih baris direktori.
    document.querySelectorAll('[data-pilih-penyewa]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const target = tombol.closest('tr');

            baris.forEach(function (item) {
                item.classList.remove('selected');
            });

            target?.classList.add('selected');
        });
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
});
</script>
@endpush