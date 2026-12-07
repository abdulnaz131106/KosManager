<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kamar | KosManager</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --hijau: #145b46;
            --sidebar: #123e32;
            --latar: #f7f7f3;
            --teks: #242d2a;
            --abu: #647065;
            --garis: #edf0e8;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--latar);
            color: var(--teks);
            font-family: "Plus Jakarta Sans", "Inter", Arial, sans-serif;
        }

        .km-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 30;
            display: flex;
            width: 252px;
            flex-direction: column;
            background: var(--sidebar);
            color: white;
        }

        .km-brand {
            display: flex;
            height: 86px;
            align-items: center;
            gap: 12px;
            padding: 0 20px;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }

        .km-brand-icon {
            display: grid;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            place-items: center;
            border-radius: 12px;
            background: rgba(255,255,255,.12);
            font-size: 21px;
        }

        .km-brand-name {
            font-size: 20px;
            font-weight: 750;
            letter-spacing: -.8px;
        }

        .km-brand-sub {
            margin-top: 4px;
            color: #c0d4ca;
            font-size: 11px;
        }

        .km-kos {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 20px 16px 22px;
            padding: 12px;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 10px;
            background: rgba(255,255,255,.05);
        }

        .km-kos-icon {
            display: grid;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            place-items: center;
            border-radius: 9px;
            background: #efe7d2;
            color: #325540;
        }

        .km-kos-name { font-size: 13px; font-weight: 700; }
        .km-kos-address { margin-top: 4px; color: #c0d4ca; font-size: 11px; }

        .km-nav {
            flex: 1;
            overflow-y: auto;
            padding: 0 12px 18px;
            scrollbar-width: thin;
        }

        .km-group { margin-bottom: 20px; }

        .km-group-title {
            margin: 0 0 8px;
            padding: 0 11px;
            color: #b2c8bb;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .km-link {
            display: flex;
            min-height: 42px;
            align-items: center;
            gap: 11px;
            margin-bottom: 3px;
            padding: 0 11px;
            border-radius: 8px;
            color: #d9e6dc;
            font-size: 12px;
            text-decoration: none;
            transition: .18s ease;
        }

        .km-link:hover { background: rgba(255,255,255,.10); }

        .km-link.active {
            background: #34785c;
            color: white;
            font-weight: 700;
            box-shadow: 0 2px 5px rgba(0,0,0,.08);
        }

        .km-link-icon {
            width: 19px;
            flex-shrink: 0;
            text-align: center;
            font-size: 15px;
        }

        .km-sidebar-footer {
            padding: 15px 18px;
            border-top: 1px solid rgba(255,255,255,.13);
            color: #c0d4ca;
            font-size: 11px;
        }

        .km-main {
            min-height: 100vh;
            margin-left: 252px;
        }

        .km-topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 0 34px;
            border-bottom: 1px solid #e9ece5;
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(12px);
        }

        .km-top-label { color: #647065; font-size: 12px; }
        .km-top-right { display: flex; align-items: center; gap: 12px; }

        .km-avatar {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 50%;
            background: #e9eee3;
            color: #315b42;
            font-size: 12px;
            font-weight: 800;
        }

        .km-profile-name { font-size: 12px; font-weight: 700; }
        .km-profile-role { margin-top: 3px; color: var(--abu); font-size: 10px; }

        .km-content {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px 34px 40px;
        }

        .km-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .km-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 9px;
            color: #62715f;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .6px;
        }

        .km-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #54875c;
        }

        .km-title {
            margin: 0;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .km-description {
            margin: 9px 0 0;
            color: var(--abu);
            font-size: 13px;
            line-height: 1.7;
        }

        .km-date {
            display: flex;
            min-height: 42px;
            align-items: center;
            gap: 9px;
            padding: 0 13px;
            border: 1px solid #e0e5dc;
            border-radius: 9px;
            background: white;
            color: #526158;
            font-size: 12px;
            white-space: nowrap;
        }

        .km-info {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 23px;
            padding: 16px 18px;
            border: 1px solid #dfe7d8;
            border-radius: 11px;
            background: #edf1e8;
            color: #52674d;
            font-size: 12px;
            line-height: 1.8;
        }

        .km-info-icon {
            flex-shrink: 0;
            font-size: 17px;
        }

        .km-card {
            overflow: hidden;
            border: 1px solid #e9ece5;
            border-radius: 13px;
            background: white;
            box-shadow: 0 2px 8px rgba(30,50,35,.025);
        }

        .km-card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 21px 24px;
        }

        .km-card-title { margin: 0; font-size: 15px; font-weight: 800; }
        .km-card-subtitle { margin: 6px 0 0; color: var(--abu); font-size: 11px; }

        .km-tools {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 20px;
            border-top: 1px solid var(--garis);
            border-bottom: 1px solid var(--garis);
        }

        .km-filters { display: flex; flex-wrap: wrap; gap: 10px; }

        .km-search {
            display: flex;
            min-height: 42px;
            align-items: center;
            gap: 9px;
            padding: 0 12px;
            border: 1px solid #e0e5dc;
            border-radius: 8px;
            background: white;
        }

        .km-search input {
            width: 230px;
            min-height: 40px;
            border: 0;
            outline: none;
            color: var(--teks);
            font: inherit;
            font-size: 12px;
        }

        .km-select {
            min-height: 42px;
            padding: 0 32px 0 12px;
            border: 1px solid #e0e5dc;
            border-radius: 8px;
            background: white;
            color: #526158;
            font: inherit;
            font-size: 12px;
            outline: none;
        }

        .km-table-wrap { width: 100%; overflow-x: auto; }

        .km-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            white-space: nowrap;
            font-size: 12px;
        }

        .km-table th {
            padding: 15px 20px;
            background: #fafbf8;
            color: #647065;
            font-weight: 650;
        }

        .km-table td {
            padding: 16px 20px;
            border-top: 1px solid var(--garis);
            vertical-align: middle;
        }

        .km-table tbody tr:hover { background: #fcfdfb; }

        .km-code { color: #647065; font-weight: 650; }
        .km-room-name { font-weight: 750; }
        .km-room-desc { margin-top: 5px; color: #7b8579; font-size: 11px; }

        .km-status {
            display: inline-flex;
            min-height: 27px;
            align-items: center;
            gap: 6px;
            padding: 0 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 750;
        }

        .km-status::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .status-terisi { background: #e8f2e9; color: #39724a; }
        .status-kosong { background: #eff3e8; color: #71834d; }
        .status-dipesan { background: #fbf2df; color: #9b742f; }
        .status-perawatan { background: #f5eae5; color: #a45d43; }

        .km-detail-btn {
            min-height: 37px;
            padding: 0 10px;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: #145b46;
            cursor: pointer;
            font: inherit;
            font-size: 11px;
            font-weight: 750;
        }

        .km-detail-btn:hover { background: #edf4ed; }

        .km-pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 20px;
            border-top: 1px solid var(--garis);
            color: var(--abu);
            font-size: 11px;
        }

        .km-page-buttons { display: flex; align-items: center; gap: 8px; }

        .km-page-btn {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border: 1px solid #e0e5dc;
            border-radius: 8px;
            background: white;
            color: #526158;
            cursor: pointer;
            font-size: 16px;
        }

        .km-page-btn:disabled { cursor: not-allowed; opacity: .35; }

        .km-page-number {
            min-width: 45px;
            text-align: center;
            color: #526158;
        }

        .km-empty {
            padding: 55px 20px;
            color: var(--abu);
            text-align: center;
            font-size: 12px;
        }

        .km-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(16,39,29,.48);
            backdrop-filter: blur(4px);
        }

        .km-modal-backdrop.show { display: flex; }

        .km-modal {
            width: 100%;
            max-width: 480px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 25px;
            border-radius: 16px;
            background: white;
            box-shadow: 0 20px 70px rgba(0,0,0,.18);
        }

        .km-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .km-modal-title { margin: 0; font-size: 18px; font-weight: 800; }

        .km-close {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border: 0;
            border-radius: 8px;
            background: #f4f5f1;
            cursor: pointer;
            font-size: 19px;
        }

        .km-detail-list { margin: 0 0 20px; }

        .km-detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid var(--garis);
            font-size: 12px;
        }

        .km-detail-row dt { color: var(--abu); }
        .km-detail-row dd { margin: 0; font-weight: 700; text-align: right; }

        .km-modal-note {
            padding: 13px;
            border-radius: 8px;
            background: #f0f4eb;
            color: #536b51;
            font-size: 11px;
            line-height: 1.8;
        }

        .km-modal-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .km-button {
            min-height: 40px;
            padding: 0 17px;
            border: 1px solid #e0e5dc;
            border-radius: 8px;
            background: white;
            color: #526158;
            cursor: pointer;
            font: inherit;
            font-size: 12px;
            font-weight: 700;
        }

        .km-button-primary {
            border-color: var(--hijau);
            background: var(--hijau);
            color: white;
        }

        .km-footer {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 10px;
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #e1e6dc;
            color: #647065;
            font-size: 10px;
        }

        @media(max-width: 1050px) {
            .km-sidebar { width: 220px; }
            .km-main { margin-left: 220px; }
            .km-content { padding: 25px 22px 35px; }
            .km-topbar { padding: 0 22px; }
        }

        @media(max-width: 760px) {
            .km-sidebar { display: none; }
            .km-main { margin-left: 0; }
            .km-topbar { height: 64px; padding: 0 17px; }
            .km-content { padding: 23px 15px 30px; }
            .km-heading { flex-direction: column; }
            .km-title { font-size: 25px; }
            .km-card-heading { padding: 18px; }
            .km-tools { padding: 13px; }
            .km-filters { width: 100%; }
            .km-search { flex: 1; }
            .km-search input { width: 100%; }
            .km-select { flex: 1; }
            .km-table th, .km-table td { padding: 14px 15px; }
        }
    </style>
</head>

<body>
@php
    $kelompokIkon = [
        'RUANG KERJA' => '⌂',
        'RINGKASAN' => '▦',
        'MANAJEMEN HUNIAN' => '⌂',
        'KEUANGAN' => '▤',
        'LAYANAN' => '✧',
        'PENGATURAN' => '⚙',
        'SISTEM' => '◷',
    ];
@endphp

<aside class="km-sidebar">
    <div class="km-brand">
        <div class="km-brand-icon">⌂</div>
        <div>
            <div class="km-brand-name">KosManager<span style="color:#d1dcb2">.</span></div>
            <div class="km-brand-sub">Manajemen kos, lebih mudah</div>
        </div>
    </div>

    <div class="km-kos">
        <div class="km-kos-icon">⌂</div>
        <div>
            <div class="km-kos-name">Kos Melati Indah</div>
            <div class="km-kos-address">Pengelolaan hunian</div>
        </div>
    </div>

    <nav class="km-nav">
        @foreach($menuAdmin as $kelompok)
            <div class="km-group">
                <p class="km-group-title">{{ $kelompok['judul'] }}</p>

                @foreach($kelompok['items'] as $item)
                    @php
                        $namaMenu = $item[0];
                        $slugMenu = $item[2] ?? null;
                        $urlMenu = $slugMenu
                            ? route('admin.dashboard.modul', ['slug' => $slugMenu])
                            : route('admin.dashboard');
                        $aktifMenu = $slugMenu === 'data-kamar' || $namaMenu === 'Data Kamar';
                    @endphp

                    <a href="{{ $urlMenu }}"
                       class="km-link {{ $aktifMenu ? 'active' : '' }}">
                        <span class="km-link-icon">
                            {{ $kelompokIkon[$kelompok['judul']] ?? '◦' }}
                        </span>
                        <span>{{ $namaMenu }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="km-sidebar-footer">
        KosManager · Ruang kerja pengelola
    </div>
</aside>

<div class="km-main">
    <header class="km-topbar">
        <div class="km-top-label">Ruang kerja / Manajemen hunian / Data Kamar</div>

        <div class="km-top-right">
            <div class="km-avatar">AR</div>
            <div>
                <div class="km-profile-name">Aditya Ramadhan</div>
                <div class="km-profile-role">Pengelola Kos</div>
            </div>
        </div>
    </header>

    <main class="km-content">
        <div class="km-heading">
            <div>
                <div class="km-eyebrow">
                    <span class="km-dot"></span>
                    RUANG KERJA PENGELOLA
                </div>
                <h1 class="km-title">Data Kamar</h1>
                <p class="km-description">
                    Kelola informasi kamar, pantau ketersediaan, dan lihat kondisi setiap kamar kos.
                </p>
            </div>

            <div class="km-date">
                <span>▦</span>
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </div>
        </div>

        <div class="km-info">
            <span class="km-info-icon">ⓘ</span>
            <div>
                Daftar kamar menampilkan informasi kode, nama, status ketersediaan,
                dan keterangan kamar. Gunakan pencarian dan filter untuk menemukan
                kamar yang ingin diperiksa.
            </div>
        </div>

        @php
            $daftarKamar = [];

            for ($i = 0; $i < 48; $i++) {
                $huruf = chr(65 + intdiv($i, 12));
                $nomor = ($i % 12) + 1;
                $kode = $huruf . $nomor;

                if ($i < 36) {
                    $status = 'Terisi';
                    $keterangan = 'Kamar sedang ditempati penyewa';
                } elseif ($i < 42) {
                    $status = 'Kosong';
                    $keterangan = 'Kamar tersedia untuk disewa';
                } elseif ($i < 46) {
                    $status = 'Dipesan';
                    $keterangan = 'Kamar memiliki pemesanan';
                } else {
                    $status = 'Perawatan';
                    $keterangan = 'Kamar sedang dalam perawatan';
                }

                $daftarKamar[] = [
                    'kode' => $kode,
                    'nama' => 'Kamar ' . $kode,
                    'kamar' => $kode,
                    'status' => $status,
                    'keterangan' => $keterangan,
                    'fasilitas' => 'Kamar berfasilitas lengkap',
                    'kapasitas' => '1 orang',
                ];
            }

            $jumlahKamar = count($daftarKamar);
        @endphp

        <section class="km-card">
            <div class="km-card-heading">
                <div>
                    <h2 class="km-card-title">Daftar Kamar</h2>
                    <p class="km-card-subtitle">
                        {{ $jumlahKamar }} data kamar terdaftar
                    </p>
                </div>
            </div>

            <div class="km-tools">
                <div class="km-filters">
                    <label class="km-search">
                        <span style="color:#647065">⌕</span>
                        <input id="cariKamar"
                               type="search"
                               placeholder="Cari nama, kode, atau kamar..."
                               autocomplete="off">
                    </label>

                    <select id="filterStatus" class="km-select">
                        <option value="">Semua status</option>
                        <option value="Terisi">Terisi</option>
                        <option value="Kosong">Kosong</option>
                        <option value="Dipesan">Dipesan</option>
                        <option value="Perawatan">Perawatan</option>
                    </select>
                </div>
            </div>

            <div class="km-table-wrap">
                <table class="km-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama / Keterangan</th>
                            <th>Kamar</th>
                            <th>Status</th>
                            <th>Informasi</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody id="tabelKamar">
                        @foreach($daftarKamar as $kamar)
                            <tr
                                data-kode="{{ strtolower($kamar['kode']) }}"
                                data-nama="{{ strtolower($kamar['nama']) }}"
                                data-status="{{ $kamar['status'] }}"
                                data-keterangan="{{ strtolower($kamar['keterangan']) }}"
                            >
                                <td class="km-code">{{ $kamar['kode'] }}</td>

                                <td>
                                    <div class="km-room-name">{{ $kamar['nama'] }}</div>
                                    <div class="km-room-desc">{{ $kamar['fasilitas'] }}</div>
                                </td>

                                <td>{{ $kamar['kamar'] }}</td>

                                <td>
                                    <span class="km-status status-{{ strtolower($kamar['status']) }}">
                                        {{ $kamar['status'] }}
                                    </span>
                                </td>

                                <td>{{ $kamar['keterangan'] }}</td>

                                <td>
                                    <button
                                        type="button"
                                        class="km-detail-btn"
                                        data-detail="{{ base64_encode(json_encode($kamar)) }}"
                                        onclick="lihatDetailKamar(this)">
                                        Lihat Detail →
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div id="tidakAdaData" class="km-empty" style="display:none">
                    Tidak ada kamar yang sesuai dengan pencarian atau filter.
                </div>
            </div>

            <div class="km-pagination">
                <span id="infoPagination">Menampilkan 1–10 dari 48 data</span>

                <div class="km-page-buttons">
                    <button type="button" id="halamanSebelumnya"
                            class="km-page-btn" aria-label="Halaman sebelumnya">
                        ‹
                    </button>

                    <span class="km-page-number" id="nomorHalaman">1 / 5</span>

                    <button type="button" id="halamanBerikutnya"
                            class="km-page-btn" aria-label="Halaman berikutnya">
                        ›
                    </button>
                </div>
            </div>
        </section>

        <footer class="km-footer">
            <span>© {{ date('Y') }} KosManager. Dikelola dengan tenang.</span>
            <span>Data contoh antarmuka · Belum terhubung ke database</span>
        </footer>
    </main>
</div>

<div class="km-modal-backdrop" id="modalKamar" role="dialog"
     aria-modal="true" aria-labelledby="judulModalKamar">
    <div class="km-modal">
        <div class="km-modal-head">
            <h2 class="km-modal-title" id="judulModalKamar">Detail Kamar</h2>
            <button type="button" class="km-close"
                    onclick="tutupDetailKamar()" aria-label="Tutup">×</button>
        </div>

        <dl class="km-detail-list" id="isiDetailKamar"></dl>

        <div class="km-modal-note">
            Informasi ini merupakan data contoh untuk pratinjau antarmuka.
            Perubahan data kamar belum tersimpan ke database.
        </div>

        <div class="km-modal-actions">
            <button type="button" class="km-button km-button-primary"
                    onclick="tutupDetailKamar()">Tutup</button>
        </div>
    </div>
</div>

<script>
(function () {
    const baris = Array.from(document.querySelectorAll('#tabelKamar tr'));
    const inputCari = document.getElementById('cariKamar');
    const filterStatus = document.getElementById('filterStatus');
    const info = document.getElementById('infoPagination');
    const nomor = document.getElementById('nomorHalaman');
    const kosong = document.getElementById('tidakAdaData');
    const tombolSebelumnya = document.getElementById('halamanSebelumnya');
    const tombolBerikutnya = document.getElementById('halamanBerikutnya');

    const perHalaman = 10;
    let halaman = 1;
    let hasil = [...baris];

    function terapkanFilter() {
        const kata = inputCari.value.trim().toLowerCase();
        const status = filterStatus.value;

        hasil = baris.filter(function (row) {
            const cocokKata =
                row.dataset.kode.includes(kata) ||
                row.dataset.nama.includes(kata) ||
                row.dataset.keterangan.includes(kata);

            const cocokStatus =
                status === '' || row.dataset.status === status;

            return cocokKata && cocokStatus;
        });

        halaman = 1;
        tampilkanHalaman();
    }

    function tampilkanHalaman() {
        const total = hasil.length;
        const jumlahHalaman = Math.max(1, Math.ceil(total / perHalaman));
        halaman = Math.min(halaman, jumlahHalaman);

        baris.forEach(function (row) {
            row.style.display = 'none';
        });

        const awal = (halaman - 1) * perHalaman;
        const akhir = Math.min(awal + perHalaman, total);

        hasil.slice(awal, akhir).forEach(function (row) {
            row.style.display = '';
        });

        kosong.style.display = total === 0 ? 'block' : 'none';

        info.textContent = total === 0
            ? 'Tidak ada data untuk ditampilkan'
            : `Menampilkan ${awal + 1}–${akhir} dari ${total} data`;

        nomor.textContent = `${halaman} / ${jumlahHalaman}`;
        tombolSebelumnya.disabled = halaman <= 1;
        tombolBerikutnya.disabled = halaman >= jumlahHalaman;
    }

    inputCari.addEventListener('input', terapkanFilter);
    filterStatus.addEventListener('change', terapkanFilter);

    tombolSebelumnya.addEventListener('click', function () {
        if (halaman > 1) {
            halaman--;
            tampilkanHalaman();
        }
    });

    tombolBerikutnya.addEventListener('click', function () {
        if (halaman < Math.ceil(hasil.length / perHalaman)) {
            halaman++;
            tampilkanHalaman();
        }
    });

    tampilkanHalaman();
})();

function lihatDetailKamar(button) {
    try {
        const data = JSON.parse(atob(button.dataset.detail));

        const rincian = [
            ['Kode Kamar', data.kode],
            ['Nama Kamar', data.nama],
            ['Nomor Kamar', data.kamar],
            ['Status', data.status],
            ['Fasilitas', data.fasilitas],
            ['Kapasitas', data.kapasitas],
            ['Keterangan', data.keterangan]
        ];

        const wadah = document.getElementById('isiDetailKamar');
        wadah.replaceChildren();

        rincian.forEach(function (item) {
            const baris = document.createElement('div');
            baris.className = 'km-detail-row';

            const label = document.createElement('dt');
            label.textContent = item[0];

            const nilai = document.createElement('dd');
            nilai.textContent = item[1];

            baris.append(label, nilai);
            wadah.appendChild(baris);
        });

        document.getElementById('modalKamar').classList.add('show');
    } catch (error) {
        alert('Detail kamar tidak dapat ditampilkan.');
        console.error(error);
    }
}

function tutupDetailKamar() {
    document.getElementById('modalKamar').classList.remove('show');
}

document.getElementById('modalKamar').addEventListener('click', function (event) {
    if (event.target === this) {
        tutupDetailKamar();
    }
});

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        tutupDetailKamar();
    }
});
</script>
</body>
</html>
