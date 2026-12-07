@extends('layouts.admin')

@php
    $dataIdentitas = require resource_path('data/data_contoh_admin.php');
    $daftarKamar = require resource_path('data/data_contoh_kamar.php');
    $dataPenyewa = require resource_path('data/data_contoh_penyewa.php');

    $namaBulan = [
        'januari' => '01',
        'februari' => '02',
        'maret' => '03',
        'april' => '04',
        'mei' => '05',
        'juni' => '06',
        'juli' => '07',
        'agustus' => '08',
        'september' => '09',
        'oktober' => '10',
        'november' => '11',
        'desember' => '12',
    ];

    $ubahTanggalIndonesia = static function ($tanggal) use ($namaBulan) {
        if (!preg_match('/^(\d{1,2})\s+([a-zA-Z]+)\s+(\d{4})$/u', trim($tanggal), $cocok)) {
            return null;
        }

        $bulan = $namaBulan[strtolower($cocok[2])] ?? null;

        if (!$bulan) {
            return null;
        }

        return sprintf('%04d-%s-%02d', (int) $cocok[3], $bulan, (int) $cocok[1]);
    };

    $tanggalMulai = $ubahTanggalIndonesia($dataPenyewa['sewa']['tanggal_mulai'] ?? '');
    $tanggalSelesai = $ubahTanggalIndonesia($dataPenyewa['sewa']['tanggal_selesai'] ?? '');

    $tanggalHunianAkhir = $tanggalSelesai
        ? date('Y-m-d', strtotime($tanggalSelesai . ' -1 day'))
        : null;

    $jadwalContoh = [];

    if ($tanggalMulai && $tanggalSelesai && $tanggalHunianAkhir) {
        $jadwalContoh[] = [
            'kamar' => $dataPenyewa['kamar']['nomor'] ?? 'A1',
            'penyewa' => $dataPenyewa['penyewa']['nama'] ?? 'Penyewa contoh',
            'mulai' => $tanggalMulai,
            'akhir_hunian' => $tanggalHunianAkhir,
            'check_out' => $tanggalSelesai,
            'status' => 'Simulasi',
        ];
    }

    $jumlahTerisi = count(array_filter($daftarKamar, fn ($kamar) => $kamar['status'] === 'Terisi'));
    $jumlahKosong = count(array_filter($daftarKamar, fn ($kamar) => $kamar['status'] === 'Kosong'));
    $jumlahDipesan = count(array_filter($daftarKamar, fn ($kamar) => $kamar['status'] === 'Dipesan'));
    $jumlahPerawatan = count(array_filter($daftarKamar, fn ($kamar) => $kamar['status'] === 'Perawatan'));
@endphp

@section('judul', 'Kalender Kamar')

@push('styles')
<style>
.kalender-page{width:100%;max-width:100%;min-width:0;margin:0;padding:20px 24px 28px;box-sizing:border-box;color:#25352d}
.kalender-page *{box-sizing:border-box}
.kalender-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:18px;margin-bottom:19px}
.kalender-eyebrow{font-size:10px;font-weight:800;letter-spacing:1.2px;color:#789084}
.kalender-title{font-size:clamp(22px,2vw,27px);line-height:1.25;font-weight:800;letter-spacing:-.7px;margin:7px 0 5px;color:#183e30}
.kalender-description{font-size:11px;color:#849087;line-height:1.7;margin:0}
.kalender-month-actions{display:flex;align-items:center;gap:7px;flex-shrink:0}
.kalender-month-button{height:35px;min-width:35px;padding:0 10px;border:1px solid #e7ece7;border-radius:8px;background:#fff;color:#52685a;font-size:13px;font-weight:700;cursor:pointer}
.kalender-month-button:hover{background:#f1f6f1;border-color:#d8e5d9}
.kalender-month-label{min-width:125px;text-align:center;font-size:12px;font-weight:800;color:#294737}
.kalender-today-button{height:35px;padding:0 12px;border:1px solid #dce9df;border-radius:8px;background:#edf5ef;color:#276448;font-size:10px;font-weight:800;cursor:pointer}
.kalender-stats{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:11px;margin-bottom:17px}
.kalender-stat{background:#fff;border:1px solid #edf0eb;border-radius:11px;padding:14px 15px;min-width:0;box-shadow:0 2px 8px #243c2b05}
.kalender-stat-label{font-size:9px;color:#89948c;font-weight:700}
.kalender-stat-value{font-size:23px;font-weight:800;color:#234535;margin-top:7px;letter-spacing:-.5px}
.kalender-stat-note{font-size:9px;color:#9aa39c;margin-top:2px}
.kalender-layout{display:grid;grid-template-columns:minmax(0,1.75fr) minmax(260px,.85fr);gap:15px;align-items:start}
.kalender-panel{background:#fff;border:1px solid #edf0eb;border-radius:12px;overflow:hidden;box-shadow:0 2px 9px #243c2b05;min-width:0}
.kalender-panel-head{padding:16px 18px;border-bottom:1px solid #edf0eb;display:flex;justify-content:space-between;align-items:center;gap:12px}
.kalender-panel-title{font-size:12px;font-weight:800;color:#294737}
.kalender-panel-subtitle{font-size:9px;color:#9aa39c;margin-top:4px}
.kalender-filter{height:32px;max-width:145px;border:1px solid #e8ede8;border-radius:7px;padding:0 9px;background:#fbfcfa;color:#66766c;font-size:10px;outline:none}
.kalender-weekdays,.kalender-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr))}
.kalender-weekdays{background:#f8faf7;border-bottom:1px solid #edf0eb}
.kalender-weekday{text-align:center;padding:11px 2px;font-size:9px;font-weight:800;color:#89958c}
.kalender-day{position:relative;min-height:91px;padding:8px 6px;border:0;border-right:1px solid #f0f2ee;border-bottom:1px solid #f0f2ee;background:#fff;text-align:left;cursor:pointer;color:#526459;display:flex;flex-direction:column;align-items:flex-start;gap:5px;min-width:0}
.kalender-day:nth-child(7n){border-right:0}
.kalender-day:hover{background:#f8fbf8}
.kalender-day.muted{background:#fbfcfa;color:#c0c8c1}
.kalender-day.selected{background:#eff6f0;box-shadow:inset 0 0 0 1.5px #5c9872}
.kalender-day.today .kalender-day-number{background:#174b3b;color:#fff}
.kalender-day-number{width:23px;height:23px;display:grid;place-items:center;border-radius:7px;font-size:10px;font-weight:800}
.kalender-day-event{max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;border-radius:4px;padding:3px 5px;background:#eaf4ed;color:#33704d;font-size:8px;font-weight:800}
.kalender-day-event.checkout{background:#fff2df;color:#ad772c}
.kalender-day-empty{font-size:8px;color:#d0d6d0}
.kalender-legend{display:flex;align-items:center;gap:14px;flex-wrap:wrap;padding:12px 17px;font-size:9px;color:#839087}
.kalender-legend-item{display:flex;align-items:center;gap:6px}
.kalender-legend-dot{width:7px;height:7px;border-radius:50%;background:#4c9b6b}
.kalender-legend-dot.checkout{background:#d69a43}
.kalender-detail-body{padding:16px 17px}
.kalender-selected-date{font-size:18px;font-weight:800;color:#234535;letter-spacing:-.4px}
.kalender-selected-caption{font-size:9px;color:#9aa39c;margin-top:4px}
.kalender-detail-list{margin-top:15px;display:flex;flex-direction:column;gap:9px}
.kalender-event-card{border:1px solid #e9eee9;border-radius:9px;padding:12px;background:#fbfcfa}
.kalender-event-top{display:flex;justify-content:space-between;align-items:center;gap:8px}
.kalender-event-room{font-size:11px;font-weight:800;color:#294737}
.kalender-event-tag{font-size:8px;font-weight:800;color:#8b6b34;background:#fff4df;border-radius:5px;padding:4px 6px}
.kalender-event-name{font-size:10px;color:#64746a;margin-top:7px}
.kalender-event-period{font-size:9px;color:#96a098;margin-top:5px;line-height:1.6}
.kalender-empty{padding:18px 12px;border:1px dashed #e1e8e1;border-radius:9px;color:#9aa39c;font-size:10px;text-align:center;line-height:1.7}
.kalender-note{margin-top:13px;padding:11px 12px;background:#f5f8f4;border:1px solid #e9efe8;border-radius:8px;color:#829087;font-size:9px;line-height:1.7}
.kalender-status-panel{margin-top:15px}
.kalender-status-list{padding:13px 17px;display:flex;flex-direction:column;gap:11px}
.kalender-status-row{display:flex;justify-content:space-between;align-items:center;font-size:10px;color:#69786e}
.kalender-status-name{display:flex;align-items:center;gap:8px}
.kalender-status-dot{width:7px;height:7px;border-radius:50%;background:#4c9b6b}
.kalender-status-dot.kosong{background:#8aa8c0}
.kalender-status-dot.dipesan{background:#d6a34f}
.kalender-status-dot.perawatan{background:#c77c72}
.kalender-status-count{font-weight:800;color:#304b3c}
.kalender-footnote{padding:11px 17px;border-top:1px solid #edf0eb;color:#9aa39c;font-size:9px;line-height:1.6}
@media(max-width:1050px){.kalender-layout{grid-template-columns:minmax(0,1.4fr) minmax(240px,.8fr)}.kalender-day{min-height:78px}}
@media(max-width:800px){.kalender-page{padding:18px 15px 24px}.kalender-stats{grid-template-columns:repeat(3,minmax(0,1fr))}.kalender-layout{grid-template-columns:1fr}.kalender-side{display:grid;grid-template-columns:1fr 1fr;gap:12px}.kalender-status-panel{margin-top:0}}
@media(max-width:560px){.kalender-page{padding:16px 11px 20px}.kalender-heading{flex-direction:column}.kalender-month-actions{width:100%;justify-content:flex-start}.kalender-month-label{flex:1}.kalender-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.kalender-stat{padding:12px}.kalender-stat-value{font-size:20px}.kalender-panel-head{padding:13px}.kalender-day{min-height:65px;padding:5px 3px;gap:3px}.kalender-day-number{width:21px;height:21px;font-size:9px}.kalender-day-event{font-size:7px;padding:2px 3px}.kalender-weekday{font-size:8px;padding:9px 1px}.kalender-legend{gap:9px;padding:10px 12px}.kalender-side{grid-template-columns:1fr}.kalender-status-panel{margin-top:0}}
@media(prefers-reduced-motion:reduce){.kalender-day,.kalender-month-button{transition:none!important}}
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
                                            : route('admin.dashboard.modul', ['slug'=>$slug]))));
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
        @include('admin.dashboard.partials.topbar', [
            'judulTopbar' => 'Kalender Kamar',
            'identitasTopbar' => $dataIdentitas['identitas']
        ])

        <main class="kalender-page"
              id="kalenderKamar"
              data-initial-month="{{ now()->format('Y-m') }}"
              data-tanggal-hari-ini="{{ now()->format('Y-m-d') }}">

            <div class="kalender-heading">
                <div>
                    <div class="kalender-eyebrow">RUANG KERJA PENGELOLA</div>
                    <h1 class="kalender-title">Kalender Kamar</h1>
                    <p class="kalender-description">Pantau periode hunian, jadwal check-out, dan ringkasan kondisi kamar.</p>
                </div>

                <div class="kalender-month-actions">
                    <button type="button" class="kalender-month-button" id="bulanSebelumnya" aria-label="Bulan sebelumnya">‹</button>
                    <div class="kalender-month-label" id="labelBulan">Desember 2026</div>
                    <button type="button" class="kalender-month-button" id="bulanBerikutnya" aria-label="Bulan berikutnya">›</button>
                    <button type="button" class="kalender-today-button" id="bulanHariIni">Hari ini</button>
                </div>
            </div>

            <section class="kalender-stats" aria-label="Ringkasan kondisi kamar">
                <div class="kalender-stat">
                    <div class="kalender-stat-label">Total Kamar</div>
                    <div class="kalender-stat-value">{{ count($daftarKamar) }}</div>
                    <div class="kalender-stat-note">Data contoh kamar</div>
                </div>
                <div class="kalender-stat">
                    <div class="kalender-stat-label">Terisi</div>
                    <div class="kalender-stat-value">{{ $jumlahTerisi }}</div>
                    <div class="kalender-stat-note">Status pada data contoh</div>
                </div>
                <div class="kalender-stat">
                    <div class="kalender-stat-label">Kosong</div>
                    <div class="kalender-stat-value">{{ $jumlahKosong }}</div>
                    <div class="kalender-stat-note">Status pada data contoh</div>
                </div>
                <div class="kalender-stat">
                    <div class="kalender-stat-label">Dipesan</div>
                    <div class="kalender-stat-value">{{ $jumlahDipesan }}</div>
                    <div class="kalender-stat-note">Status pada data contoh</div>
                </div>
                <div class="kalender-stat">
                    <div class="kalender-stat-label">Perawatan</div>
                    <div class="kalender-stat-value">{{ $jumlahPerawatan }}</div>
                    <div class="kalender-stat-note">Status pada data contoh</div>
                </div>
            </section>

            <div class="kalender-layout">
                <section class="kalender-panel">
                    <div class="kalender-panel-head">
                        <div>
                            <div class="kalender-panel-title">Jadwal Hunian Kamar</div>
                            <div class="kalender-panel-subtitle">Pilih tanggal untuk melihat rincian jadwal</div>
                        </div>

                        <select class="kalender-filter" id="filterKamar" aria-label="Filter kamar">
                            <option value="semua">Semua kamar</option>
                            @foreach($daftarKamar as $kamar)
                                <option value="{{ $kamar['kode'] }}">{{ $kamar['nama'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kalender-weekdays">
                        <div class="kalender-weekday">SEN</div>
                        <div class="kalender-weekday">SEL</div>
                        <div class="kalender-weekday">RAB</div>
                        <div class="kalender-weekday">KAM</div>
                        <div class="kalender-weekday">JUM</div>
                        <div class="kalender-weekday">SAB</div>
                        <div class="kalender-weekday">MIN</div>
                    </div>

                    <div class="kalender-grid" id="gridKalender"></div>

                    <div class="kalender-legend">
                        <span class="kalender-legend-item">
                            <span class="kalender-legend-dot"></span>
                            Masa hunian (simulasi)
                        </span>
                        <span class="kalender-legend-item">
                            <span class="kalender-legend-dot checkout"></span>
                            Tanggal check-out
                        </span>
                    </div>
                </section>

                <div class="kalender-side">
                    <section class="kalender-panel">
                        <div class="kalender-panel-head">
                            <div>
                                <div class="kalender-panel-title">Detail Tanggal</div>
                                <div class="kalender-panel-subtitle">Informasi jadwal pada tanggal terpilih</div>
                            </div>
                        </div>

                        <div class="kalender-detail-body">
                            <div class="kalender-selected-date" id="tanggalTerpilih">-</div>
                            <div class="kalender-selected-caption" id="keteranganTanggal">Jadwal kamar pada tanggal ini</div>
                            <div class="kalender-detail-list" id="daftarJadwal"></div>

                            <div class="kalender-note">
                                Jadwal yang tersedia saat ini berasal dari data contoh penyewa. Informasi ini belum terhubung dengan transaksi database.
                            </div>
                        </div>
                    </section>

                    <section class="kalender-panel kalender-status-panel">
                        <div class="kalender-panel-head">
                            <div>
                                <div class="kalender-panel-title">Kondisi Kamar</div>
                                <div class="kalender-panel-subtitle">Ringkasan status dari sumber data kamar</div>
                            </div>
                        </div>

                        <div class="kalender-status-list">
                            <div class="kalender-status-row">
                                <span class="kalender-status-name"><i class="kalender-status-dot"></i>Terisi</span>
                                <span class="kalender-status-count">{{ $jumlahTerisi }}</span>
                            </div>
                            <div class="kalender-status-row">
                                <span class="kalender-status-name"><i class="kalender-status-dot kosong"></i>Kosong</span>
                                <span class="kalender-status-count">{{ $jumlahKosong }}</span>
                            </div>
                            <div class="kalender-status-row">
                                <span class="kalender-status-name"><i class="kalender-status-dot dipesan"></i>Dipesan</span>
                                <span class="kalender-status-count">{{ $jumlahDipesan }}</span>
                            </div>
                            <div class="kalender-status-row">
                                <span class="kalender-status-name"><i class="kalender-status-dot perawatan"></i>Perawatan</span>
                                <span class="kalender-status-count">{{ $jumlahPerawatan }}</span>
                            </div>
                        </div>

                        <div class="kalender-footnote">
                            Status kamar merupakan ringkasan data contoh, bukan perubahan status otomatis berdasarkan tanggal kalender.
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const halaman = document.getElementById('kalenderKamar');
    if (!halaman) return;

    const jadwal = @json($jadwalContoh);
    const grid = document.getElementById('gridKalender');
    const labelBulan = document.getElementById('labelBulan');
    const filterKamar = document.getElementById('filterKamar');
    const tanggalTerpilih = document.getElementById('tanggalTerpilih');
    const keteranganTanggal = document.getElementById('keteranganTanggal');
    const daftarJadwal = document.getElementById('daftarJadwal');

    const tanggalHariIni = halaman.dataset.tanggalHariIni;
    const bagianBulan = halaman.dataset.initialMonth.split('-').map(Number);

    let tahunTampil = bagianBulan[0];
    let bulanTampil = bagianBulan[1] - 1;
    let tanggalAktif = tanggalHariIni;

    const namaBulan = [
        'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    const formatTanggal = function (tanggal) {
        const [tahun, bulan, hari] = tanggal.split('-').map(Number);
        return new Date(tahun, bulan - 1, hari).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    };

    const formatKunciTanggal = function (tahun, bulan, hari) {
        return tahun + '-' +
            String(bulan + 1).padStart(2, '0') + '-' +
            String(hari).padStart(2, '0');
    };

    function jadwalPadaTanggal(tanggal) {
        const kamarDipilih = filterKamar.value;

        return jadwal.filter(function (item) {
            if (kamarDipilih !== 'semua' && item.kamar !== kamarDipilih) {
                return false;
            }

            return tanggal >= item.mulai && tanggal <= item.check_out;
        });
    }

    function renderDetail() {
        tanggalTerpilih.textContent = formatTanggal(tanggalAktif);

        const daftar = jadwalPadaTanggal(tanggalAktif);

        if (daftar.length === 0) {
            keteranganTanggal.textContent = 'Tidak ada jadwal contoh pada tanggal ini';
            daftarJadwal.innerHTML =
                '<div class="kalender-empty">Belum ada jadwal yang tercatat pada tanggal terpilih.</div>';
            return;
        }

        keteranganTanggal.textContent = daftar.length + ' informasi jadwal contoh';

        daftarJadwal.innerHTML = daftar.map(function (item) {
            const checkOut = tanggalAktif === item.check_out;

            let keterangan = checkOut
                ? 'Tanggal check-out penyewa'
                : 'Masa hunian: ' + formatTanggal(item.mulai) +
                    ' sampai ' + formatTanggal(item.akhir_hunian);

            return `
                <div class="kalender-event-card">
                    <div class="kalender-event-top">
                        <span class="kalender-event-room">Kamar ${item.kamar}</span>
                        <span class="kalender-event-tag">${checkOut ? 'Check-out' : 'Simulasi'}</span>
                    </div>
                    <div class="kalender-event-name">${item.penyewa}</div>
                    <div class="kalender-event-period">${keterangan}</div>
                </div>
            `;
        }).join('');
    }

    function renderKalender() {
        labelBulan.textContent = namaBulan[bulanTampil] + ' ' + tahunTampil;
        grid.innerHTML = '';

        const hariPertama = new Date(tahunTampil, bulanTampil, 1);
        const jumlahHari = new Date(tahunTampil, bulanTampil + 1, 0).getDate();
        const offsetAwal = (hariPertama.getDay() + 6) % 7;
        const jumlahSel = Math.ceil((offsetAwal + jumlahHari) / 7) * 7;

        for (let indeks = 0; indeks < jumlahSel; indeks++) {
            const nomorHari = indeks - offsetAwal + 1;
            const tanggal = new Date(tahunTampil, bulanTampil, nomorHari);
            const tahun = tanggal.getFullYear();
            const bulan = tanggal.getMonth();
            const hari = tanggal.getDate();
            const kunciTanggal = formatKunciTanggal(tahun, bulan, hari);

            const tombol = document.createElement('button');
            tombol.type = 'button';
            tombol.className = 'kalender-day';

            if (bulan !== bulanTampil) {
                tombol.classList.add('muted');
            }

            if (kunciTanggal === tanggalHariIni) {
                tombol.classList.add('today');
            }

            if (kunciTanggal === tanggalAktif) {
                tombol.classList.add('selected');
            }

            const daftar = jadwalPadaTanggal(kunciTanggal);
            const isiJadwal = daftar.map(function (item) {
                const checkOut = kunciTanggal === item.check_out;
                return `<span class="kalender-day-event ${checkOut ? 'checkout' : ''}">${item.kamar} · ${checkOut ? 'Keluar' : 'Dihuni'}</span>`;
            }).join('');

            tombol.innerHTML =
                `<span class="kalender-day-number">${hari}</span>` +
                (isiJadwal || '<span class="kalender-day-empty"></span>');

            tombol.setAttribute('aria-label', formatTanggal(kunciTanggal));

            tombol.addEventListener('click', function () {
                tanggalAktif = kunciTanggal;
                renderKalender();
                renderDetail();
            });

            grid.appendChild(tombol);
        }

        renderDetail();
    }

    document.getElementById('bulanSebelumnya').addEventListener('click', function () {
        bulanTampil--;

        if (bulanTampil < 0) {
            bulanTampil = 11;
            tahunTampil--;
        }

        renderKalender();
    });

    document.getElementById('bulanBerikutnya').addEventListener('click', function () {
        bulanTampil++;

        if (bulanTampil > 11) {
            bulanTampil = 0;
            tahunTampil++;
        }

        renderKalender();
    });

    document.getElementById('bulanHariIni').addEventListener('click', function () {
        const [tahun, bulan] = tanggalHariIni.split('-').map(Number);

        tahunTampil = tahun;
        bulanTampil = bulan - 1;
        tanggalAktif = tanggalHariIni;

        renderKalender();
    });

    filterKamar.addEventListener('change', renderKalender);

    const tombolMenu = document.getElementById('mobileMenu');
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (tombolMenu && sidebar) {
        tombolMenu.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    if (overlay && sidebar) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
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

    renderKalender();
});
</script>
@endsection