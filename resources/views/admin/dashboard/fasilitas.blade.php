@extends('layouts.admin')

@php
    $dataIdentitas = require resource_path('data/data_contoh_admin.php');
    $fasilitasAwal = require resource_path('data/data_contoh_fasilitas.php');
@endphp

@section('judul', 'Fasilitas')

@push('styles')
<style>
.fasilitas-page{padding:27px 30px 38px;max-width:1500px;margin:auto;color:#25352d}
.fasilitas-page *{box-sizing:border-box}
.fasilitas-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:20px;margin-bottom:25px}
.fasilitas-eyebrow{font-size:10px;font-weight:800;letter-spacing:1.3px;color:#789084;display:flex;align-items:center;gap:8px}
.fasilitas-eyebrow:before{content:"";width:7px;height:7px;border-radius:50%;background:#3b9b70}
.fasilitas-title{font-size:25px;line-height:1.3;font-weight:800;letter-spacing:-.7px;margin:8px 0 6px;color:#183e30}
.fasilitas-description{font-size:12px;color:#849087;line-height:1.7;margin:0}
.fasilitas-primary{border:0;background:#145b46;color:white;border-radius:9px;padding:11px 16px;font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:8px;cursor:pointer;box-shadow:0 4px 10px #145b4620;white-space:nowrap}
.fasilitas-primary:hover{background:#104b3a;transform:translateY(-1px)}
.fasilitas-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:22px}
.fasilitas-stat{background:#fff;border:1px solid #edf0eb;border-radius:12px;padding:17px 18px;min-height:105px;box-shadow:0 2px 8px #243c2b05}
.fasilitas-stat-top{display:flex;justify-content:space-between;align-items:center}
.fasilitas-stat-label{font-size:10px;color:#89948c;font-weight:600}
.fasilitas-stat-icon{width:30px;height:30px;border-radius:9px;background:#edf6f0;color:#287454;display:grid;place-items:center;font-size:15px}
.fasilitas-stat-value{font-size:25px;font-weight:800;color:#234535;margin-top:9px;letter-spacing:-.5px}
.fasilitas-stat-note{font-size:9px;color:#9aa39c;margin-top:3px}
.fasilitas-panel{background:#fff;border:1px solid #edf0eb;border-radius:13px;overflow:hidden;box-shadow:0 2px 9px #243c2b05}
.fasilitas-panel-head{padding:19px 20px 15px;display:flex;justify-content:space-between;align-items:center;gap:15px}
.fasilitas-panel-title{font-size:13px;font-weight:800;color:#294737}
.fasilitas-panel-subtitle{font-size:10px;color:#9aa39c;margin-top:4px}
.fasilitas-tools{display:flex;align-items:center;gap:9px;flex-wrap:wrap}
.fasilitas-search{height:35px;width:220px;border:1px solid #e8ede8;border-radius:8px;padding:0 11px;font-size:10px;outline:none;background:#fbfcfa;color:#34473b}
.fasilitas-search:focus,.fasilitas-select:focus{border-color:#76aa8a;box-shadow:0 0 0 3px #4d9b6a12}
.fasilitas-select{height:35px;border:1px solid #e8ede8;border-radius:8px;padding:0 10px;font-size:10px;color:#66766c;background:#fbfcfa;outline:none}
.fasilitas-table-wrap{width:100%;overflow-x:auto}
.fasilitas-table{width:100%;border-collapse:collapse;min-width:760px}
.fasilitas-table th{padding:12px 17px;text-align:left;background:#f8faf7;color:#89958c;font-size:9px;font-weight:800;letter-spacing:.45px;border-top:1px solid #f0f2ee;border-bottom:1px solid #edf0eb}
.fasilitas-table td{padding:13px 17px;border-bottom:1px solid #f0f2ee;font-size:10px;color:#617067;vertical-align:middle}
.fasilitas-table tbody tr:hover{background:#fbfcfa}
.fasilitas-name{display:flex;align-items:center;gap:11px;min-width:190px}
.fasilitas-symbol{width:35px;height:35px;flex:0 0 35px;border-radius:10px;background:#edf5ef;color:#27694c;display:grid;place-items:center;font-size:16px}
.fasilitas-name strong{display:block;font-size:10px;color:#304b3c;font-weight:750}
.fasilitas-name small{display:block;font-size:9px;color:#a0aaa2;margin-top:4px}
.fasilitas-category{display:inline-block;padding:5px 8px;border-radius:6px;background:#f2f5f1;color:#708075;font-size:9px;font-weight:700}
.fasilitas-status{display:inline-flex;align-items:center;gap:5px;padding:5px 8px;border-radius:20px;font-size:9px;font-weight:700}
.fasilitas-status:before{content:"";width:5px;height:5px;border-radius:50%;background:currentColor}
.fasilitas-status.aktif{background:#eaf6ee;color:#36865b}
.fasilitas-status.perawatan{background:#fff5e5;color:#c28a2c}
.fasilitas-actions{display:flex;gap:6px;align-items:center}
.fasilitas-action{width:29px;height:29px;border:1px solid #e9eee9;border-radius:7px;background:#fff;color:#718177;cursor:pointer;font-size:12px}
.fasilitas-action:hover{background:#edf5ef;color:#145b46;border-color:#d5e6d9}
.fasilitas-action.hapus:hover{background:#fff0ee;color:#c65b4d;border-color:#f4d7d2}
.fasilitas-empty{padding:35px!important;text-align:center!important;color:#98a39a!important}
.fasilitas-footer{display:flex;align-items:center;justify-content:space-between;padding:13px 19px;color:#9aa39c;font-size:9px}
.fasilitas-modal-backdrop{position:fixed;inset:0;background:#14271dcc;z-index:9998;display:none;align-items:center;justify-content:center;padding:18px}
.fasilitas-modal-backdrop.show{display:flex}
.fasilitas-modal{background:#fff;width:min(100%,510px);border-radius:15px;box-shadow:0 20px 70px #10251d40;overflow:hidden;max-height:90vh;overflow-y:auto}
.fasilitas-modal-head{padding:20px 22px;border-bottom:1px solid #edf0eb;display:flex;justify-content:space-between;align-items:center}
.fasilitas-modal-head h3{font-size:15px;color:#234535;margin:0;font-weight:800}
.fasilitas-modal-head p{font-size:10px;color:#929d94;margin:5px 0 0}
.fasilitas-modal-close{border:0;background:#f3f6f2;width:29px;height:29px;border-radius:8px;color:#68766d;cursor:pointer;font-size:17px}
.fasilitas-form{padding:20px 22px}
.fasilitas-field{margin-bottom:14px}
.fasilitas-field label{display:block;font-size:10px;color:#526459;font-weight:700;margin-bottom:7px}
.fasilitas-field input,.fasilitas-field select,.fasilitas-field textarea{width:100%;border:1px solid #e5ebe5;border-radius:8px;padding:10px 11px;font-size:11px;color:#34473b;outline:none;background:#fcfdfb}
.fasilitas-field textarea{min-height:75px;resize:vertical}
.fasilitas-field input:focus,.fasilitas-field select:focus,.fasilitas-field textarea:focus{border-color:#76aa8a;box-shadow:0 0 0 3px #4d9b6a12}
.fasilitas-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.fasilitas-modal-actions{display:flex;justify-content:flex-end;gap:8px;padding-top:8px}
.fasilitas-secondary{border:1px solid #e5ebe5;background:#fff;color:#68766d;border-radius:8px;padding:10px 14px;font-size:10px;font-weight:700;cursor:pointer}
.fasilitas-notice{position:fixed;right:22px;bottom:22px;z-index:10000;background:#214d3a;color:#fff;border-radius:9px;padding:12px 16px;font-size:11px;box-shadow:0 8px 25px #14271d25;display:none}
.fasilitas-notice.show{display:block}
@media(max-width:900px){.fasilitas-page{padding:22px 19px}.fasilitas-stats{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.fasilitas-page{padding:18px 13px}.fasilitas-heading{flex-direction:column}.fasilitas-title{font-size:22px}.fasilitas-stats{gap:9px}.fasilitas-stat{padding:13px;min-height:95px}.fasilitas-stat-value{font-size:22px}.fasilitas-panel-head{align-items:flex-start;flex-direction:column}.fasilitas-tools{width:100%}.fasilitas-search{width:100%;flex:1}.fasilitas-form-grid{grid-template-columns:1fr}.fasilitas-footer{gap:8px;flex-wrap:wrap}}

/* =====================================================
   PENYELARASAN VISUAL FASILITAS - STANDAR KOSMANAGER
   Mengikuti ukuran konten Data Kamar dan Dashboard
   ===================================================== */

.fasilitas-page {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    margin: 0;
    padding: 20px 24px 24px;
    box-sizing: border-box;
}

.fasilitas-heading {
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 17px;
}

.fasilitas-title {
    font-size: clamp(22px, 2vw, 27px);
    line-height: 1.25;
    letter-spacing: -.7px;
    margin: 5px 0 7px;
}

.fasilitas-description {
    font-size: 12.5px;
    line-height: 1.6;
    max-width: 650px;
}

.fasilitas-primary {
    border-radius: 7px;
    padding: 10px 13px;
    font-size: 10px;
    transition: .2s ease;
}

.fasilitas-stats {
    gap: 10px;
    margin-bottom: 18px;
}

.fasilitas-stat {
    min-width: 0;
    border-radius: 9px;
    padding: 14px;
    box-shadow: 0 2px 8px #243a2604;
    transition: .22s ease;
}

.fasilitas-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 18px #173c2610;
}

.fasilitas-stat-label {
    font-size: 10px;
}

.fasilitas-stat-value {
    font-size: 21px;
}

.fasilitas-panel {
    width: 100%;
    min-width: 0;
    border-radius: 12px;
    box-shadow: 0 2px 8px #243a2604;
}

.fasilitas-panel-head {
    padding: 15px 17px;
    gap: 12px;
}

.fasilitas-panel-title {
    font-size: 15px;
}

.fasilitas-panel-subtitle {
    font-size: 11px;
}

.fasilitas-tools {
    gap: 9px;
}

.fasilitas-search,
.fasilitas-select {
    height: 36px;
    font-size: 11.5px;
}

.fasilitas-search {
    width: 220px;
}

.fasilitas-table {
    min-width: 760px;
    font-size: 11.5px;
}

.fasilitas-table th {
    padding: 11px 12px;
    font-size: 10px;
    background: #fafbf8;
    color: #647065;
}

.fasilitas-table td {
    padding: 11px 12px;
    font-size: 11px;
    line-height: 1.5;
}

.fasilitas-name strong {
    font-size: 11px;
}

.fasilitas-name small {
    font-size: 10px;
}

.fasilitas-category,
.fasilitas-status {
    font-size: 10px;
}

.fasilitas-footer {
    padding: 12px 17px;
    font-size: 9px;
}

.fasilitas-modal {
    border-radius: 13px;
}

.fasilitas-modal-head {
    padding: 17px 19px;
}

.fasilitas-form {
    padding: 18px 19px;
}

.fasilitas-notice {
    border-radius: 8px;
}

@media (max-width: 1050px) {
    .fasilitas-page {
        padding: 18px 18px 22px;
    }

    .fasilitas-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 800px) {
    .fasilitas-page {
        padding: 19px 15px 22px;
    }

    .fasilitas-heading {
        flex-direction: column;
        gap: 10px;
    }

    .fasilitas-heading > div,
    .fasilitas-heading .fasilitas-primary {
        max-width: 100%;
    }

    .fasilitas-panel-head {
        align-items: flex-start;
        flex-direction: column;
    }

    .fasilitas-tools {
        width: 100%;
    }

    .fasilitas-search {
        flex: 1;
        min-width: 150px;
    }
}

@media (max-width: 620px) {
    .fasilitas-page {
        padding: 15px 12px 20px;
    }

    .fasilitas-title {
        font-size: 22px;
    }

    .fasilitas-stats {
        gap: 9px;
    }

    .fasilitas-stat {
        padding: 11px;
    }

    .fasilitas-stat-value {
        font-size: 19px;
    }

    .fasilitas-panel-head {
        padding: 13px;
    }

    .fasilitas-tools {
        flex-direction: column;
        align-items: stretch;
    }

    .fasilitas-search,
    .fasilitas-select {
        width: 100%;
        min-width: 0;
    }

    .fasilitas-footer {
        gap: 7px;
        flex-wrap: wrap;
        padding: 11px 13px;
    }

    .fasilitas-form-grid {
        grid-template-columns: 1fr;
    }
}

@media (prefers-reduced-motion: reduce) {
    .fasilitas-stat,
    .fasilitas-primary,
    .fasilitas-action {
        transition: none !important;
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
                            $aktif = $slug === null
                                ? request()->routeIs('admin.dashboard')
                                : ($slug === 'data-kamar'
                                    ? request()->routeIs('admin.dashboard.kamar')
                                    : ($slug === 'fasilitas'
                                        ? request()->routeIs('admin.dashboard.fasilitas')
                                        : ($slug === 'kalender-kamar'
                                            ? request()->routeIs('admin.dashboard.kalender')
                                            : request()->route('slug') === $slug)));

                            $alamat = $slug === null
                                ? route('admin.dashboard')
                                : ($slug === 'data-kamar'
                                    ? route('admin.dashboard.kamar')
                                    : ($slug === 'fasilitas'
                                        ? route('admin.dashboard.fasilitas')
                                        : ($slug === 'kalender-kamar'
                                            ? route('admin.dashboard.kalender')
                                            : route('admin.dashboard.modul',['slug'=>$slug]))));
                        @endphp
                        <a href="{{ $alamat }}" class="nav-link {{ $aktif ? 'active' : '' }}" data-menu="{{ strtolower($label) }}">
                            @include('admin.dashboard.partials.ikon',['nama'=>$icon])
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <div class="nav-bottom">
            <a href="{{ url('/') }}" class="nav-link">
                @include('admin.dashboard.partials.ikon',['nama'=>'house'])
                <span>Lihat Website Publik</span>
            </a>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="admin-main">
        @include('admin.dashboard.partials.topbar', ['judulTopbar' => 'Fasilitas', 'identitasTopbar' => $dataIdentitas['identitas']])

        <main class="fasilitas-page">
            <div class="fasilitas-heading">
                <div>
                    <div class="fasilitas-eyebrow">RUANG KERJA PENGELOLA</div>
                    <h1 class="fasilitas-title">Fasilitas</h1>
                    <p class="fasilitas-description">Kelola fasilitas kos, kategori, lokasi, dan kondisi fasilitas yang tersedia bagi penghuni.</p>
                </div>
                <button type="button" class="fasilitas-primary" id="tambahFasilitas">
                    <span style="font-size:16px;line-height:10px">+</span> Tambah Fasilitas
                </button>
            </div>

            <div class="fasilitas-stats">
                <div class="fasilitas-stat">
                    <div class="fasilitas-stat-top"><span class="fasilitas-stat-label">Total Fasilitas</span><span class="fasilitas-stat-icon">▦</span></div>
                    <div class="fasilitas-stat-value" id="statTotal">12</div>
                    <div class="fasilitas-stat-note">Seluruh fasilitas terdaftar</div>
                </div>
                <div class="fasilitas-stat">
                    <div class="fasilitas-stat-top"><span class="fasilitas-stat-label">Fasilitas Aktif</span><span class="fasilitas-stat-icon">✓</span></div>
                    <div class="fasilitas-stat-value" id="statAktif">11</div>
                    <div class="fasilitas-stat-note">Siap digunakan penghuni</div>
                </div>
                <div class="fasilitas-stat">
                    <div class="fasilitas-stat-top"><span class="fasilitas-stat-label">Dalam Perawatan</span><span class="fasilitas-stat-icon">⌁</span></div>
                    <div class="fasilitas-stat-value" id="statPerawatan">1</div>
                    <div class="fasilitas-stat-note">Memerlukan tindak lanjut</div>
                </div>
                <div class="fasilitas-stat">
                    <div class="fasilitas-stat-top"><span class="fasilitas-stat-label">Kategori</span><span class="fasilitas-stat-icon">◇</span></div>
                    <div class="fasilitas-stat-value" id="statKategori">4</div>
                    <div class="fasilitas-stat-note">Kelompok fasilitas kos</div>
                </div>
            </div>

            <section class="fasilitas-panel">
                <div class="fasilitas-panel-head">
                    <div>
                        <div class="fasilitas-panel-title">Daftar Fasilitas Kos</div>
                        <div class="fasilitas-panel-subtitle">Informasi fasilitas yang tersedia di lingkungan kos</div>
                    </div>
                    <div class="fasilitas-tools">
                        <input type="search" class="fasilitas-search" id="cariFasilitas" placeholder="Cari nama fasilitas...">
                        <select class="fasilitas-select" id="filterKategori">
                            <option value="">Semua Kategori</option>
                            <option value="Kamar">Kamar</option>
                            <option value="Umum">Umum</option>
                            <option value="Keamanan">Keamanan</option>
                            <option value="Internet">Internet</option>
                        </select>
                        <select class="fasilitas-select" id="filterStatus">
                            <option value="">Semua Status</option>
                            <option value="Aktif">Aktif</option>
                            <option value="Perawatan">Perawatan</option>
                        </select>
                    </div>
                </div>

                <div class="fasilitas-table-wrap">
                    <table class="fasilitas-table">
                        <thead>
                            <tr>
                                <th>FASILITAS</th>
                                <th>KATEGORI</th>
                                <th>LOKASI</th>
                                <th>STATUS</th>
                                <th style="text-align:right">TINDAKAN</th>
                            </tr>
                        </thead>
                        <tbody id="daftarFasilitas"></tbody>
                    </table>
                </div>
                <div class="fasilitas-footer">
                    <span id="jumlahHasil">Menampilkan 12 fasilitas</span>
                    <span>Data contoh prototipe KosManager</span>
                </div>
            </section>
        </main>
    </div>
</div>

<div class="fasilitas-modal-backdrop" id="modalFasilitas" aria-hidden="true">
    <div class="fasilitas-modal" role="dialog" aria-modal="true" aria-labelledby="judulModalFasilitas">
        <div class="fasilitas-modal-head">
            <div>
                <h3 id="judulModalFasilitas">Tambah Fasilitas</h3>
                <p>Lengkapi informasi fasilitas kos.</p>
            </div>
            <button type="button" class="fasilitas-modal-close" id="tutupModalFasilitas" aria-label="Tutup">×</button>
        </div>
        <form class="fasilitas-form" id="formFasilitas">
            <input type="hidden" id="fasilitasId">
            <div class="fasilitas-field">
                <label for="namaFasilitas">Nama Fasilitas</label>
                <input id="namaFasilitas" type="text" maxlength="80" placeholder="Contoh: Wi-Fi" required>
            </div>
            <div class="fasilitas-form-grid">
                <div class="fasilitas-field">
                    <label for="kategoriFasilitas">Kategori</label>
                    <select id="kategoriFasilitas" required>
                        <option value="">Pilih kategori</option>
                        <option>Kamar</option>
                        <option>Umum</option>
                        <option>Keamanan</option>
                        <option>Internet</option>
                    </select>
                </div>
                <div class="fasilitas-field">
                    <label for="statusFasilitas">Status</label>
                    <select id="statusFasilitas" required>
                        <option>Aktif</option>
                        <option>Perawatan</option>
                    </select>
                </div>
            </div>
            <div class="fasilitas-field">
                <label for="lokasiFasilitas">Lokasi</label>
                <input id="lokasiFasilitas" type="text" maxlength="100" placeholder="Contoh: Lantai dasar" required>
            </div>
            <div class="fasilitas-field">
                <label for="deskripsiFasilitas">Keterangan</label>
                <textarea id="deskripsiFasilitas" maxlength="300" placeholder="Tuliskan keterangan fasilitas..."></textarea>
            </div>
            <div class="fasilitas-modal-actions">
                <button type="button" class="fasilitas-secondary" id="batalModalFasilitas">Batal</button>
                <button type="submit" class="fasilitas-primary">Simpan Fasilitas</button>
            </div>
        </form>
    </div>
</div>

<div class="fasilitas-notice" id="notifikasiFasilitas" role="status"></div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let fasilitas = @json($fasilitasAwal);
    let idBerikutnya = Math.max(0, ...fasilitas.map(item => Number(item.id))) + 1;

    const tbody = document.getElementById('daftarFasilitas');
    const modal = document.getElementById('modalFasilitas');
    const form = document.getElementById('formFasilitas');
    const inputCari = document.getElementById('cariFasilitas');
    const filterKategori = document.getElementById('filterKategori');
    const filterStatus = document.getElementById('filterStatus');

    const elemen = id => document.getElementById(id);

    function aman(teks) {
        return String(teks ?? '').replace(/[&<>"']/g, karakter => ({
            '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;'
        })[karakter]);
    }

    function tampilNotifikasi(pesan) {
        const kotak = elemen('notifikasiFasilitas');
        kotak.textContent = pesan;
        kotak.classList.add('show');
        window.clearTimeout(tampilNotifikasi.timer);
        tampilNotifikasi.timer = window.setTimeout(() => kotak.classList.remove('show'), 2600);
    }

    function perbaruiStatistik() {
        elemen('statTotal').textContent = fasilitas.length;
        elemen('statAktif').textContent = fasilitas.filter(item => item.status === 'Aktif').length;
        elemen('statPerawatan').textContent = fasilitas.filter(item => item.status === 'Perawatan').length;
        elemen('statKategori').textContent = new Set(fasilitas.map(item => item.kategori)).size;
    }

    function render() {
        const kata = inputCari.value.trim().toLowerCase();
        const kategori = filterKategori.value;
        const status = filterStatus.value;

        const hasil = fasilitas.filter(item =>
            (item.nama + ' ' + item.deskripsi + ' ' + item.lokasi).toLowerCase().includes(kata) &&
            (!kategori || item.kategori === kategori) &&
            (!status || item.status === status)
        );

        tbody.innerHTML = hasil.length ? hasil.map(item => `
            <tr>
                <td>
                    <div class="fasilitas-name">
                        <span class="fasilitas-symbol">◇</span>
                        <span><strong>${aman(item.nama)}</strong><small>${aman(item.deskripsi || 'Tidak ada keterangan')}</small></span>
                    </div>
                </td>
                <td><span class="fasilitas-category">${aman(item.kategori)}</span></td>
                <td>${aman(item.lokasi)}</td>
                <td><span class="fasilitas-status ${item.status === 'Aktif' ? 'aktif' : 'perawatan'}">${aman(item.status)}</span></td>
                <td>
                    <div class="fasilitas-actions" style="justify-content:flex-end">
                        <button type="button" class="fasilitas-action" data-aksi="ubah" data-id="${Number(item.id)}" title="Ubah fasilitas" aria-label="Ubah ${aman(item.nama)}">✎</button>
                        <button type="button" class="fasilitas-action hapus" data-aksi="hapus" data-id="${Number(item.id)}" title="Hapus fasilitas" aria-label="Hapus ${aman(item.nama)}">×</button>
                    </div>
                </td>
            </tr>
        `).join('') : '<tr><td colspan="5" class="fasilitas-empty">Fasilitas tidak ditemukan. Coba ubah kata kunci atau filter.</td></tr>';

        elemen('jumlahHasil').textContent = `Menampilkan ${hasil.length} dari ${fasilitas.length} fasilitas`;
        perbaruiStatistik();
    }

    function bukaModal(item = null) {
        form.reset();
        elemen('fasilitasId').value = item ? item.id : '';
        elemen('namaFasilitas').value = item?.nama ?? '';
        elemen('kategoriFasilitas').value = item?.kategori ?? '';
        elemen('statusFasilitas').value = item?.status ?? 'Aktif';
        elemen('lokasiFasilitas').value = item?.lokasi ?? '';
        elemen('deskripsiFasilitas').value = item?.deskripsi ?? '';
        elemen('judulModalFasilitas').textContent = item ? 'Ubah Fasilitas' : 'Tambah Fasilitas';
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        window.setTimeout(() => elemen('namaFasilitas').focus(), 50);
    }

    function tutupModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
    }

    elemen('tambahFasilitas').addEventListener('click', () => bukaModal());
    elemen('tutupModalFasilitas').addEventListener('click', tutupModal);
    elemen('batalModalFasilitas').addEventListener('click', tutupModal);

    modal.addEventListener('click', event => {
        if (event.target === modal) tutupModal();
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') tutupModal();
    });

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const id = elemen('fasilitasId').value;
        const item = {
            id: id ? Number(id) : idBerikutnya++,
            nama: elemen('namaFasilitas').value.trim(),
            kategori: elemen('kategoriFasilitas').value,
            status: elemen('statusFasilitas').value,
            lokasi: elemen('lokasiFasilitas').value.trim(),
            deskripsi: elemen('deskripsiFasilitas').value.trim(),
            ikon: 'sparkles'
        };

        if (!item.nama || !item.kategori || !item.lokasi) {
            tampilNotifikasi('Lengkapi nama, kategori, dan lokasi fasilitas.');
            return;
        }

        if (id) {
            fasilitas = fasilitas.map(data => Number(data.id) === Number(id) ? item : data);
            tampilNotifikasi('Perubahan fasilitas diterapkan pada tampilan.');
        } else {
            fasilitas.unshift(item);
            tampilNotifikasi('Fasilitas baru ditambahkan pada tampilan.');
        }

        tutupModal();
        render();
    });

    tbody.addEventListener('click', function (event) {
        const tombol = event.target.closest('button[data-aksi]');
        if (!tombol) return;

        const id = Number(tombol.dataset.id);
        const item = fasilitas.find(data => Number(data.id) === id);
        if (!item) return;

        if (tombol.dataset.aksi === 'ubah') {
            bukaModal(item);
            return;
        }

        if (tombol.dataset.aksi === 'hapus' &&
            window.confirm(`Hapus fasilitas "${item.nama}" dari tampilan prototipe?`)) {
            fasilitas = fasilitas.filter(data => Number(data.id) !== id);
            render();
            tampilNotifikasi('Fasilitas dihapus dari tampilan prototipe.');
        }
    });

    [inputCari, filterKategori, filterStatus].forEach(kontrol => {
        kontrol.addEventListener('input', render);
        kontrol.addEventListener('change', render);
    });

    render();

    // Pencarian menu pada navigasi samping.
    const pencarianMenu = document.getElementById('menuSearch');
    if (pencarianMenu) {
        pencarianMenu.addEventListener('keydown', function (event) {
            if (event.key !== 'Enter') return;
            const kata = this.value.trim().toLowerCase();
            if (!kata) return;
            const tautan = [...document.querySelectorAll('#sideNavigation .nav-link')];
            const cocok = tautan.find(link => link.textContent.toLowerCase().includes(kata));
            if (cocok) window.location.href = cocok.href;
            else tampilNotifikasi('Menu atau halaman tidak ditemukan.');
        });
    }

    // Navigasi samping pada layar kecil.
    const tombolMenu = document.getElementById('mobileMenu');
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (tombolMenu && sidebar) {
        tombolMenu.addEventListener('click', () => sidebar.classList.toggle('open'));
    }
    if (overlay && sidebar) {
        overlay.addEventListener('click', () => sidebar.classList.remove('open'));
    }
});
</script>
@endpush
