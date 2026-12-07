@extends('layouts.admin')

@section('judul', 'Dashboard Admin')

@push('styles')
<style>
.admin-content{max-width:1600px;padding:23px 27px 30px}
.dash-search{height:34px;width:min(290px,30vw);border:1px solid #e7ebe6;border-radius:7px;padding:0 11px;font-size:10px;outline:none;background:#fafbf9}
.dash-search:focus{border-color:#6eaa88;box-shadow:0 0 0 3px #4d9b6a16}
.dash-heading{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:17px}
.dash-heading h1{font-size:25px;letter-spacing:-.8px;margin:0;font-weight:800}
.dash-heading p{font-size:10px;color:#879188;margin:6px 0 0}
.dash-actions{display:flex;gap:8px;align-items:center}
.dash-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:10px 13px;border-radius:7px;font-size:9px;font-weight:800;border:1px solid #e6ebe5;background:#fff;color:#425448;cursor:pointer;transition:.2s}
.dash-btn:hover{transform:translateY(-2px);box-shadow:0 5px 14px #183b2512}
.dash-btn.primary{background:#18543e;color:#fff;border-color:#18543e}
.dash-banner{position:relative;overflow:hidden;display:flex;justify-content:space-between;align-items:center;gap:15px;padding:17px 19px;margin-bottom:18px;border-radius:10px;background:linear-gradient(105deg,#164c39,#287457);color:white}
.dash-banner:after{content:"";position:absolute;width:180px;height:180px;border:1px solid #ffffff17;border-radius:50%;right:70px;top:-110px;box-shadow:0 0 0 22px #ffffff08,0 0 0 44px #ffffff06}
.dash-banner h2{font-size:16px;margin:0;font-weight:800;letter-spacing:-.3px}
.dash-banner p{font-size:10px;color:#d5e6dc;margin:6px 0 0}
.dash-banner .dash-btn{position:relative;z-index:1;background:#fff;color:#18543e;border:0;white-space:nowrap}
.dash-section{margin-top:20px}
.dash-section-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px}
.dash-section-head h2{font-size:13px;font-weight:800;margin:0}
.dash-section-head p{font-size:9px;color:#8a938b;margin:4px 0 0}
.dash-section-head a{font-size:9px;color:#287456;font-weight:800}
.dash-section-head .muted{font-size:9px;color:#8a938b}
.dash-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.dash-stat{background:#fff;border:1px solid #e9ede8;border-radius:9px;padding:13px;min-width:0;display:flex;align-items:center;gap:11px;transition:.22s;animation:dashUp .45s both}
.dash-stat:hover{transform:translateY(-3px);box-shadow:0 8px 20px #173c2610}
.dash-stat:nth-child(2){animation-delay:.04s}.dash-stat:nth-child(3){animation-delay:.08s}.dash-stat:nth-child(4){animation-delay:.12s}.dash-stat:nth-child(5){animation-delay:.16s}.dash-stat:nth-child(6){animation-delay:.2s}
.dash-stat-icon{width:37px;height:37px;flex:none;border-radius:9px;display:grid;place-items:center}
.dash-stat-icon svg{width:18px;height:18px}
.dash-stat-icon.hijau{background:#e8f3eb;color:#38805a}.dash-stat-icon.biru{background:#eaf1fb;color:#5077b1}.dash-stat-icon.emas{background:#fbf3e3;color:#b58a3d}.dash-stat-icon.merah{background:#faece9;color:#c86d58}.dash-stat-icon.ungu{background:#f1edfa;color:#806bb2}.dash-stat-icon.jingga{background:#fff0e5;color:#d28b4a}
.dash-stat-label{font-size:9px;color:#7e8980}
.dash-stat-value{font-size:19px;font-weight:800;letter-spacing:-.6px;margin-top:4px;overflow-wrap:anywhere}
.dash-stat-note{font-size:8px;color:#929b92;margin-top:4px}
.dash-finance{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:9px}
.dash-finance-card{background:#fff;border:1px solid #e9ede8;border-radius:9px;padding:12px;min-width:0;transition:.2s}
.dash-finance-card:hover{transform:translateY(-2px);box-shadow:0 7px 16px #183b2510}
.dash-finance-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
.dash-finance-top .dash-stat-icon{width:30px;height:30px}
.dash-finance-top .dash-stat-icon svg{width:15px;height:15px}
.dash-finance-card .dash-stat-value{font-size:15px}
.dash-grid-two{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(270px,1fr);gap:12px}
.dash-panel{background:#fff;border:1px solid #e9ede8;border-radius:9px;min-width:0;overflow:hidden;box-shadow:0 2px 7px #1b362605}
.dash-panel-head{padding:14px 15px 0;display:flex;justify-content:space-between;align-items:center;gap:10px}
.dash-panel-head h3{font-size:11px;font-weight:800;margin:0}
.dash-panel-head p{font-size:8px;color:#89938b;margin:4px 0 0}
.dash-periods{display:flex;gap:3px;padding:3px;border-radius:6px;background:#f2f5f1}
.dash-period{border:0;background:transparent;padding:6px 8px;font-size:8px;color:#78837a;border-radius:4px;cursor:pointer}
.dash-period.active{background:#fff;color:#225d42;font-weight:800;box-shadow:0 1px 4px #0000000c}
.dash-chart-summary{padding:12px 15px 0}
.dash-chart-summary small{font-size:8px;color:#89938b}
.dash-chart-summary strong{display:block;font-size:20px;letter-spacing:-.5px;margin-top:3px}
.dash-chart-wrap{height:185px;padding:7px 13px 0}
#pendapatanChart{width:100%;height:100%;overflow:visible}
#pendapatanChart .grid{stroke:#edf0eb;stroke-width:1}
#pendapatanChart .axis{fill:#929b92;font-size:9px}
#pendapatanChart .line{fill:none;stroke:#328461;stroke-width:2.6;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:1000;stroke-dashoffset:1000;animation:dashDraw 1.4s ease forwards}
#pendapatanChart .area{fill:url(#dashFill);opacity:.8}
#pendapatanChart .point{fill:#fff;stroke:#328461;stroke-width:2}
.dash-chart-foot{display:flex;align-items:center;justify-content:space-between;padding:5px 15px 12px;font-size:8px;color:#8a948b}
.dash-chart-foot span:first-child:before{content:"";display:inline-block;width:7px;height:7px;border-radius:50%;background:#328461;margin-right:6px}
.dash-occupancy{padding:14px 15px 15px}
.dash-occupancy-top{display:flex;align-items:center;gap:15px;padding:13px 0 17px}
.dash-donut{width:125px;height:125px;flex:none;border-radius:50%;position:relative;display:grid;place-items:center;animation:dashDonut .8s ease both}
.dash-donut:after{content:"";position:absolute;inset:15px;background:white;border-radius:50%}
.dash-donut-center{position:relative;z-index:1;text-align:center}
.dash-donut-center strong{font-size:23px;display:block}
.dash-donut-center small{font-size:8px;color:#89938b}
.dash-occupancy-legend{flex:1;display:grid;gap:12px}
.dash-occupancy-legend div{display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:9px;color:#78837a}
.dash-occupancy-legend span{display:flex;align-items:center;gap:7px}
.dash-occupancy-legend i{width:8px;height:8px;border-radius:50%;display:inline-block}
.dash-occupancy-legend b{color:#39483d}
.dash-progress{height:7px;border-radius:10px;background:#edf1eb;overflow:hidden;display:flex}
.dash-progress span{height:100%;transition:width .8s}
.dash-occupancy-caption{font-size:8px;color:#89938b;margin-top:8px}
.dash-table-panel{margin-top:12px}
.dash-table-tools{display:flex;align-items:center;gap:7px}
.dash-table-tools input,.dash-table-tools select{height:30px;border:1px solid #e8ede7;border-radius:6px;padding:0 8px;font-size:9px;background:white;outline:none;color:#556258}
.dash-table-tools input{width:190px}
.dash-table-tools input:focus,.dash-table-tools select:focus{border-color:#6eaa88}
.dash-table-scroll{overflow-x:auto;margin-top:12px}
.dash-table{width:100%;border-collapse:collapse;min-width:700px}
.dash-table th{background:#f7f9f6;color:#7f8a80;font-size:8px;text-align:left;font-weight:700;padding:10px 13px;white-space:nowrap}
.dash-table td{border-top:1px solid #eef1ed;padding:10px 13px;font-size:9px;color:#47544a;white-space:nowrap}
.dash-table tbody tr{transition:background .15s}
.dash-table tbody tr:hover{background:#f8fbf8}
.dash-code{font-weight:800;color:#2c6849}
.dash-person{display:flex;align-items:center;gap:8px}
.dash-person-avatar{width:27px;height:27px;border-radius:50%;display:grid;place-items:center;background:#edf2e9;color:#526b4e;font-size:8px;font-weight:800;flex:none}
.dash-person b{display:block;font-size:9px}
.dash-person small{display:block;color:#909990;font-size:8px;margin-top:2px}
.dash-status{display:inline-flex;padding:5px 7px;border-radius:5px;font-size:8px;font-weight:700}
.dash-status.wait{background:#fff4df;color:#a77928}.dash-status.review{background:#eaf2fc;color:#5279ad}.dash-status.good{background:#e8f4eb;color:#397b50}.dash-status.bad{background:#fbece8;color:#bd6856}
.dash-mini-btn{border:0;background:#edf4ee;color:#34734f;border-radius:5px;padding:6px 8px;font-size:8px;font-weight:800;cursor:pointer}
.dash-bottom-grid{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(270px,1fr);gap:12px;margin-top:12px}
.dash-attention-row{display:flex;align-items:center;gap:9px;padding:11px 13px;border-top:1px solid #eff2ed}
.dash-attention-row:first-child{border-top:0}
.dash-attention-row .dash-person-avatar{width:30px;height:30px}
.dash-attention-copy{flex:1;min-width:0}
.dash-attention-copy b{font-size:9px;display:block}
.dash-attention-copy small{font-size:8px;color:#8b958c;display:block;margin-top:3px}
.dash-attention-amount{text-align:right;font-size:9px;font-weight:800;white-space:nowrap}
.dash-attention-amount small{display:block;font-size:8px;color:#b27d36;margin-top:4px}
.dash-reminder-list{padding:4px 13px 10px}
.dash-reminder{display:flex;align-items:center;gap:9px;padding:9px 0;border-bottom:1px solid #eff2ed}
.dash-reminder:last-child{border-bottom:0}
.dash-reminder-icon{width:29px;height:29px;border-radius:7px;display:grid;place-items:center;flex:none}
.dash-reminder-icon svg{width:14px;height:14px}
.dash-reminder-icon.emas{background:#fbf3e2;color:#ae8438}.dash-reminder-icon.merah{background:#faece8;color:#bd6b58}.dash-reminder-icon.biru{background:#eaf1fb;color:#5479b1}.dash-reminder-icon.jingga{background:#fff0e5;color:#cb8b4c}
.dash-reminder-copy{flex:1;min-width:0}
.dash-reminder-copy b{font-size:9px;display:block}
.dash-reminder-copy small{font-size:8px;color:#8a948b;display:block;margin-top:3px}
.dash-reminder-seen{border:0;background:transparent;color:#36805b;font-size:8px;font-weight:800;cursor:pointer}
.dash-activity{padding:4px 14px 10px}
.dash-activity-row{display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid #eff2ed}
.dash-activity-row:last-child{border:0}
.dash-activity-icon{width:30px;height:30px;border-radius:8px;display:grid;place-items:center;flex:none}
.dash-activity-icon svg{width:14px;height:14px}
.dash-activity-icon.hijau{background:#e8f3eb;color:#43805a}.dash-activity-icon.biru{background:#eaf1fb;color:#5279ae}.dash-activity-icon.ungu{background:#f0ecf8;color:#806eae}.dash-activity-icon.emas{background:#fbf2df;color:#ae8439}.dash-activity-icon.merah{background:#faece8;color:#bd6b58}
.dash-activity-copy{flex:1;min-width:0}
.dash-activity-copy b{font-size:9px;display:block}
.dash-activity-copy small{font-size:8px;color:#8c968d;display:block;margin-top:3px}
.dash-activity-meta{text-align:right;white-space:nowrap}
.dash-activity-meta small{display:block;font-size:8px;color:#929a92}
.dash-activity-meta span{font-size:8px;color:#4a795a;font-weight:700}
.dash-empty{padding:20px;text-align:center;color:#929a92;font-size:9px}
.dash-footer{display:flex;justify-content:space-between;gap:10px;margin-top:20px;padding-top:13px;border-top:1px solid #e8ede7;color:#909990;font-size:8px}
.dash-toast{position:fixed;right:20px;bottom:20px;z-index:100;background:#174b3b;color:white;padding:11px 15px;border-radius:8px;font-size:10px;box-shadow:0 8px 24px #102a1e33;opacity:0;transform:translateY(10px);pointer-events:none;transition:.25s}
.dash-toast.show{opacity:1;transform:translateY(0)}
@keyframes dashUp{from{opacity:0;transform:translateY(9px)}to{opacity:1;transform:translateY(0)}}
@keyframes dashDraw{to{stroke-dashoffset:0}}
@keyframes dashDonut{from{opacity:.2;transform:scale(.85) rotate(-30deg)}to{opacity:1;transform:scale(1) rotate(0)}}
@media(min-width:1400px){.dash-stats{grid-template-columns:repeat(6,minmax(0,1fr))}.dash-finance-card{padding:14px}.dash-chart-wrap{height:205px}}
@media(max-width:1150px){.dash-finance{grid-template-columns:repeat(3,minmax(0,1fr))}.dash-stats{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:900px){.dash-grid-two,.dash-bottom-grid{grid-template-columns:1fr}.dash-search{width:190px}}
@media(max-width:650px){.admin-content{padding:16px 12px}.dash-heading{align-items:flex-start;flex-direction:column}.dash-actions{width:100%}.dash-actions .dash-btn{flex:1}.dash-search{width:100%;max-width:none}.topbar{gap:8px}.dash-banner{align-items:flex-start;flex-direction:column}.dash-banner .dash-btn{width:100%}.dash-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.dash-finance{grid-template-columns:repeat(2,minmax(0,1fr))}.dash-panel-head{align-items:flex-start;flex-direction:column}.dash-table-tools{width:100%;flex-wrap:wrap}.dash-table-tools input{flex:1;min-width:130px}.dash-footer{flex-direction:column}}
@media(max-width:370px){.dash-stat{padding:9px;gap:7px}.dash-stat-icon{width:31px;height:31px}.dash-stat-value{font-size:16px}.dash-finance-card .dash-stat-value{font-size:13px}.dash-period{padding:6px 5px}}
@media(prefers-reduced-motion:reduce){.dash-stat,.dash-line,.dash-donut,.dash-chart-wrap *{animation:none!important;transition:none!important}}

/* PENYEMPURNAAN PENCARIAN MENU ADMIN */
.global-search-wrap {
    position: relative;
    display: block;
    width: min(290px, 30vw);
    flex: 0 1 290px;
    z-index: 100;
}

.global-search-wrap .dash-search {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    padding-right: 32px;
}

.global-search-wrap .global-search-icon {
    position: absolute;
    right: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #89958b;
    font-size: 14px;
    pointer-events: none;
}

.global-search-results {
    position: absolute;
    top: calc(100% + 9px);
    left: 0;
    right: 0;
    min-width: 260px;
    max-height: 340px;
    overflow-y: auto;
    padding: 7px;
    background: #fff;
    border: 1px solid #e7ebe6;
    border-radius: 10px;
    box-shadow: 0 12px 32px rgba(22, 54, 36, .14);
    z-index: 9999;
    display: none;
}

.global-search-results.show {
    display: block;
    animation: globalSearchAppear .15s ease-out;
}

.global-search-caption {
    padding: 7px 9px 8px;
    color: #89958b;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .8px;
    text-transform: uppercase;
}

.global-search-item {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 10px;
    border-radius: 7px;
    color: #405448;
    text-decoration: none;
    font-size: 11px;
    font-weight: 650;
    transition: background .15s ease, color .15s ease;
}

.global-search-item:hover,
.global-search-item:focus,
.global-search-item.selected {
    background: #edf5ef;
    color: #145b46;
    outline: none;
}

.global-search-item-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    flex: 0 0 28px;
    border-radius: 7px;
    background: #f1f5f1;
    color: #527461;
    font-size: 12px;
}

.global-search-item-text {
    min-width: 0;
    flex: 1;
}

.global-search-item-text small {
    display: block;
    margin-top: 3px;
    color: #929b93;
    font-size: 9px;
    font-weight: 400;
}

.global-search-empty {
    padding: 18px 10px;
    text-align: center;
    color: #89958b;
    font-size: 11px;
    line-height: 1.6;
}

.global-search-hint {
    padding: 8px 9px 4px;
    margin-top: 5px;
    border-top: 1px solid #edf0ec;
    color: #9aa39b;
    font-size: 9px;
}

@keyframes globalSearchAppear {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}

@media(max-width: 900px) {
    .global-search-wrap {
        width: min(220px, 28vw);
        flex-basis: 220px;
    }
}

@media(max-width: 650px) {
    .global-search-wrap {
        width: 100%;
        flex: 1 1 100%;
        order: 3;
    }

    .global-search-results {
        min-width: 0;
        width: 100%;
    }
}
</style>
@endpush

@section('konten')
@php
    $data = require resource_path('data/data_contoh_admin.php');
    $komposisi = $data['komposisi_kamar'];
    $persenTerisi = round(($komposisi['terisi'] / max(1,$komposisi['total'])) * 100);
    $chartAwal = $data['grafik']['periode']['30hari'];
@endphp

<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="brand">
            <span class="brand-logo">
                <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
            </span>
            <div><div class="brand-name">KosManager</div><div class="brand-sub">Admin Panel</div></div>
        </div>
        <nav class="side-nav" id="sideNavigation">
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

            @foreach($menus as $kelompok)
                <div class="nav-group">
                    <div class="nav-title">{{ $kelompok['judul'] }}</div>
                    @foreach($kelompok['items'] as [$label,$icon,$slug])
                        @php
                            $aktif = $slug === null
                                ? request()->routeIs('admin.dashboard')
                                : ($slug === 'data-kamar'
                                    ? request()->routeIs('admin.dashboard.kamar')
                                    : request()->route('slug') === $slug);

                            $alamat = $slug === null
                                ? route('admin.dashboard')
                                : ($slug === 'data-kamar'
                                    ? route('admin.dashboard.kamar')
                                    : ($slug === 'pengajuan-sewa'
                                        ? route('admin.dashboard.pengajuan-sewa')
                                        : route('admin.dashboard.modul', ['slug' => $slug])));
                        @endphp
                        <a href="{{ $alamat }}"
                           class="nav-link {{ $aktif ? 'active' : '' }}"
                           data-menu="{{ strtolower($label) }}">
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
        @include('admin.dashboard.partials.topbar', ['judulTopbar' => 'Dasbor', 'identitasTopbar' => $data['identitas']])

        <main class="admin-content">
            <div class="dash-heading">
                <div>
                    <div class="eyebrow">RUANG KERJA PENGELOLA</div>
                    <h1>Dasbor</h1>
                    <p>Selamat pagi, {{ $data['identitas']['pengelola'] }}. Semua kabar kos Anda, dalam satu pandangan.</p>
                </div>
                <div class="dash-actions">
                    <span class="date-pill">{{ now()->translatedFormat('d F Y') }}</span>
                    <button class="dash-btn" id="downloadReport" type="button">↓ Unduh Laporan</button>
                </div>
            </div>

            <section class="dash-banner">
                <div>
                    <h2>Pengelolaan rapi, bisnis kos lebih pasti.</h2>
                    <p>Ada 4 pengajuan menunggu dan 2 tagihan yang perlu perhatian Anda.</p>
                </div>
                <a href="{{ route('admin.dashboard.pengajuan-sewa') }}" class="dash-btn">Tinjau Pengajuan →</a>
            </section>

            <section class="dash-section">
                <div class="dash-section-head">
                    <div><h2>Ringkasan Operasional</h2><p>Kondisi kamar dan penyewa saat ini</p></div>
                    <span class="muted">6 indikator utama</span>
                </div>
                <div class="dash-stats">
                    @foreach($data['statistik_kamar'] as $item)
                        <article class="dash-stat">
                            <span class="dash-stat-icon {{ $item['warna'] }}">
                                @include('admin.dashboard.partials.ikon',['nama'=>$item['ikon']])
                            </span>
                            <div style="min-width:0">
                                <div class="dash-stat-label">{{ $item['judul'] }}</div>
                                <div class="dash-stat-value">{{ $item['nilai'] }}</div>
                                <div class="dash-stat-note">{{ $item['keterangan'] }}</div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="dash-section">
                <div class="dash-section-head">
                    <div><h2>Ringkasan Keuangan</h2><p>Hanya pembayaran terverifikasi</p></div>
                    <span class="muted">Desember 2026</span>
                </div>
                <div class="dash-finance">
                    @foreach($data['keuangan'] as $item)
                        <article class="dash-finance-card">
                            <div class="dash-finance-top">
                                <span class="dash-stat-icon {{ $item['warna'] }}">
                                    @include('admin.dashboard.partials.ikon',['nama'=>$item['ikon']])
                                </span>
                                <span style="font-size:8px;color:#9aa39a">●</span>
                            </div>
                            <div class="dash-stat-label">{{ $item['judul'] }}</div>
                            <div class="dash-stat-value">{{ $item['nilai'] }}</div>
                            <div class="dash-stat-note">{{ $item['keterangan'] }}</div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="dash-section">
                <div class="dash-grid-two">
                    <article class="dash-panel">
                        <div class="dash-panel-head">
                            <div><h3>Perkembangan Pendapatan</h3><p>Penerimaan terverifikasi, termasuk denda</p></div>
                            <div class="dash-periods" role="group" aria-label="Periode grafik">
                                <button class="dash-period" data-period="7hari">7 hari</button>
                                <button class="dash-period active" data-period="30hari">30 hari</button>
                                <button class="dash-period" data-period="12bulan">12 bulan</button>
                            </div>
                        </div>
                        <div class="dash-chart-summary">
                            <small>Total pada periode terpilih</small>
                            <strong id="chartTotal">{{ $chartAwal['total'] }}</strong>
                        </div>
                        <div class="dash-chart-wrap">
                            <svg id="pendapatanChart" viewBox="0 0 700 190" preserveAspectRatio="none" role="img" aria-label="Grafik perkembangan pendapatan">
                                <defs><linearGradient id="dashFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0%" stop-color="#4b9b77" stop-opacity=".32"/><stop offset="100%" stop-color="#4b9b77" stop-opacity=".02"/></linearGradient></defs>
                                <g id="chartGrid">
                                    <line class="grid" x1="38" y1="20" x2="690" y2="20"/><line class="grid" x1="38" y1="60" x2="690" y2="60"/><line class="grid" x1="38" y1="100" x2="690" y2="100"/><line class="grid" x1="38" y1="140" x2="690" y2="140"/>
                                    <text class="axis" x="0" y="23">1,7 jt</text><text class="axis" x="0" y="63">1,2 jt</text><text class="axis" x="0" y="103">0,6 jt</text><text class="axis" x="0" y="143">0 jt</text>
                                </g>
                                <polygon id="chartArea" class="area" points="38,140 38,105 146,88 254,112 362,48 470,70 578,55 690,30 690,140"/>
                                <polyline id="chartLine" class="line" points="38,105 146,88 254,112 362,48 470,70 578,55 690,30"/>
                                <g id="chartPoints"></g><g id="chartLabels"></g>
                            </svg>
                        </div>
                        <div class="dash-chart-foot"><span>Pendapatan terverifikasi</span><span>Arahkan, tab, atau ketuk titik grafik untuk rincian</span></div>
                    </article>

                    <article class="dash-panel">
                        <div class="dash-panel-head">
                            <div><h3>Komposisi Kamar</h3><p>{{ $komposisi['total'] }} kamar di {{ $data['identitas']['nama_kos'] }}</p></div>
                        </div>
                        <div class="dash-occupancy">
                            <div class="dash-occupancy-top">
                                <div class="dash-donut" style="background:conic-gradient(#55a66c 0 {{ $komposisi['terisi'] / $komposisi['total'] * 100 }}%,#d6ad58 {{ $komposisi['terisi'] / $komposisi['total'] * 100 }}% {{ ($komposisi['terisi'] + $komposisi['kosong']) / $komposisi['total'] * 100 }}%,#6496c7 {{ ($komposisi['terisi'] + $komposisi['kosong']) / $komposisi['total'] * 100 }}% {{ ($komposisi['terisi'] + $komposisi['kosong'] + $komposisi['dipesan']) / $komposisi['total'] * 100 }}%,#d77d69 0 100%)">
                                    <div class="dash-donut-center"><strong>{{ $persenTerisi }}%</strong><small>Tingkat hunian</small></div>
                                </div>
                                <div class="dash-occupancy-legend">
                                    <div><span><i style="background:#55a66c"></i>Terisi</span><b>{{ $komposisi['terisi'] }} kamar</b></div>
                                    <div><span><i style="background:#d6ad58"></i>Kosong</span><b>{{ $komposisi['kosong'] }} kamar</b></div>
                                    <div><span><i style="background:#6496c7"></i>Dipesan</span><b>{{ $komposisi['dipesan'] }} kamar</b></div>
                                    <div><span><i style="background:#d77d69"></i>Perawatan</span><b>{{ $komposisi['perawatan'] }} kamar</b></div>
                                </div>
                            </div>
                            <div class="dash-progress">
                                <span style="width:{{ $komposisi['terisi'] / $komposisi['total'] * 100 }}%;background:#55a66c"></span>
                                <span style="width:{{ $komposisi['kosong'] / $komposisi['total'] * 100 }}%;background:#d6ad58"></span>
                                <span style="width:{{ $komposisi['dipesan'] / $komposisi['total'] * 100 }}%;background:#6496c7"></span>
                                <span style="width:{{ $komposisi['perawatan'] / $komposisi['total'] * 100 }}%;background:#d77d69"></span>
                            </div>
                            <div class="dash-occupancy-caption">Ringkasan status seluruh kamar yang terdaftar.</div>
                        </div>
                    </article>
                </div>
            </section>

            <section class="dash-section" id="pengajuan">
                <article class="dash-panel dash-table-panel">
                    <div class="dash-panel-head">
                        <div><h3>Pengajuan Sewa Terbaru</h3><p>Pantau calon penghuni dan proses pemeriksaannya</p></div>
                        <a href="{{ route('admin.dashboard.pengajuan-sewa') }}" class="dash-mini-btn">Lihat semua →</a>
                    </div>
                    <div class="dash-panel-head" style="padding-top:12px">
                        <div class="dash-table-tools">
                            <input type="search" id="applicationSearch" placeholder="Cari nama, kode, atau kamar..." aria-label="Cari pengajuan">
                            <select id="applicationFilter" aria-label="Filter status">
                                <option value="">Semua status</option>
                                <option value="Menunggu pemeriksaan">Menunggu pemeriksaan</option>
                                <option value="Sedang diperiksa">Sedang diperiksa</option>
                            </select>
                        </div>
                        <span class="muted" style="font-size:8px">5 pengajuan terbaru</span>
                    </div>
                    <div class="dash-table-scroll">
                        <table class="dash-table">
                            <thead><tr><th>Kode Pengajuan</th><th>Calon Penyewa</th><th>Kamar</th><th>Jenis Sewa</th><th>Tanggal</th><th>Status</th><th>Tindakan</th></tr></thead>
                            <tbody id="applicationRows">
                            @foreach($data['pengajuan'] as $item)
                                <tr data-search="{{ strtolower($item['kode'].' '.$item['nama'].' '.$item['kamar']) }}" data-status="{{ $item['status'] }}">
                                    <td class="dash-code">{{ $item['kode'] }}</td>
                                    <td><div class="dash-person"><span class="dash-person-avatar">{{ $item['inisial'] }}</span><b>{{ $item['nama'] }}</b></div></td>
                                    <td>{{ $item['kamar'] }}</td><td>{{ $item['jenis'] }}</td><td>{{ $item['tanggal'] }}</td>
                                    <td><span class="dash-status {{ $item['status'] === 'Sedang diperiksa' ? 'review' : 'wait' }}">{{ $item['status'] }}</span></td>
                                    <td><button class="dash-mini-btn" type="button" data-toast="Detail {{ $item['kode'] }} akan tersedia setelah modul pengajuan aktif.">Lihat</button></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        <div id="applicationEmpty" class="dash-empty" hidden>Tidak ada pengajuan yang sesuai dengan pencarian.</div>
                    </div>
                </article>
            </section>

            <section class="dash-bottom-grid">
                <article class="dash-panel">
                    <div class="dash-panel-head">
                        <div><h3>Tagihan Perlu Perhatian</h3><p>Jatuh tempo, belum lunas, dan pembayaran sebagian</p></div>
                        <a href="{{ route('admin.dashboard.pengajuan-sewa') }}" class="dash-mini-btn">Lihat semua →</a>
                    </div>
                    @foreach($data['tagihan'] as $item)
                        <div class="dash-attention-row">
                            <span class="dash-person-avatar">{{ $item['inisial'] }}</span>
                            <div class="dash-attention-copy"><b>{{ $item['nama'] }}</b><small>Kamar {{ $item['kamar'] }} · {{ $item['keterangan'] }}</small></div>
                            <div class="dash-attention-amount">{{ $item['jumlah'] }}<small>{{ $item['tanggal'] }} · {{ $item['status'] }}</small></div>
                        </div>
                    @endforeach
                </article>

                <article class="dash-panel" id="pengingat">
                    <div class="dash-panel-head">
                        <div><h3>Pengingat Penting</h3><p>Hal yang membutuhkan perhatian pengelola</p></div>
                        <button type="button" class="dash-reminder-seen" id="markReminders">Tandai dilihat</button>
                    </div>
                    <div class="dash-reminder-list" id="reminderList">
                        @foreach($data['pengingat'] as $item)
                            <div class="dash-reminder">
                                <span class="dash-reminder-icon {{ $item['warna'] }}">
                                    @include('admin.dashboard.partials.ikon',['nama'=>$item['ikon']])
                                </span>
                                <div class="dash-reminder-copy"><b>{{ $item['judul'] }}</b><small>{{ $item['keterangan'] }}</small></div>
                            </div>
                        @endforeach
                    </div>
                </article>
            </section>

            <section class="dash-section">
                <article class="dash-panel">
                    <div class="dash-panel-head">
                        <div><h3>Aktivitas Terbaru</h3><p>Jejak pengelolaan kos, tercatat dengan rapi</p></div>
                        <a href="{{ route('admin.dashboard.pengajuan-sewa') }}" class="dash-mini-btn">Lihat semua →</a>
                    </div>
                    <div class="dash-activity">
                        @foreach($data['aktivitas'] as $item)
                            <div class="dash-activity-row">
                                <span class="dash-activity-icon {{ $item['warna'] }}">
                                    @include('admin.dashboard.partials.ikon',['nama'=>$item['ikon']])
                                </span>
                                <div class="dash-activity-copy"><b>{{ $item['judul'] }}</b><small>{{ $item['nama'] }}</small></div>
                                <div class="dash-activity-meta"><span>{{ $item['status'] }}</span><small>{{ $item['waktu'] }}</small></div>
                            </div>
                        @endforeach
                    </div>
                </article>
            </section>

            <footer class="dash-footer">
                <span>© {{ now()->year }} KosManager. Dikelola dengan tenang.</span>
                <span>Data contoh · Perubahan hanya selama sesi · Tanpa backend</span>
            </footer>
        </main>
    </div>
</div>
<div class="dash-toast" id="dashToast" role="status" aria-live="polite"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const menuButton = document.getElementById('mobileMenu');
    const toast = document.getElementById('dashToast');

    function showToast(message) {
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(window.dashToastTimeout);
        window.dashToastTimeout = setTimeout(() => toast.classList.remove('show'), 2800);
    }

    function closeMenu() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('show');
    }

    menuButton?.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    });
    overlay?.addEventListener('click', closeMenu);
    window.addEventListener('resize', () => { if (innerWidth > 800) closeMenu(); });

    // Pencarian menu sidebar
    document.getElementById('menuSearch')?.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        document.querySelectorAll('#sideNavigation .nav-link').forEach(link => {
            link.style.display = link.dataset.menu.includes(keyword) ? 'flex' : 'none';
        });
        document.querySelectorAll('#sideNavigation .nav-group').forEach(group => {
            const visible = [...group.querySelectorAll('.nav-link')].some(link => link.style.display !== 'none');
            group.style.display = visible ? '' : 'none';
        });
    });

    // Filter pengajuan
    const search = document.getElementById('applicationSearch');
    const filter = document.getElementById('applicationFilter');
    const rows = [...document.querySelectorAll('#applicationRows tr')];
    const empty = document.getElementById('applicationEmpty');

    function filterApplications() {
        let shown = 0;
        rows.forEach(row => {
            const matchText = row.dataset.search.includes((search.value || '').toLowerCase().trim());
            const matchStatus = !filter.value || row.dataset.status === filter.value;
            row.hidden = !(matchText && matchStatus);
            if (!row.hidden) shown++;
        });
        empty.hidden = shown !== 0;
    }
    search?.addEventListener('input', filterApplications);
    filter?.addEventListener('change', filterApplications);

    // Grafik pendapatan: data contoh dipisahkan di file PHP
    const chartData = @json($data['grafik']['periode']);
    const line = document.getElementById('chartLine');
    const area = document.getElementById('chartArea');
    const points = document.getElementById('chartPoints');
    const labels = document.getElementById('chartLabels');
    const total = document.getElementById('chartTotal');

    function drawChart(period) {
        const item = chartData[period];
        const values = item.nilai;
        const max = Math.max(...values, 1);
        const min = 38, maxX = 690, top = 18, bottom = 140;
        const coords = values.map((value, index) => {
            const x = min + (maxX - min) * index / Math.max(1, values.length - 1);
            const y = bottom - (value / max) * (bottom - top) * .88;
            return [x, y];
        });
        const poly = coords.map(p => p.map(n => n.toFixed(1)).join(',')).join(' ');
        line.setAttribute('points', poly);
        area.setAttribute('points', `${min},${bottom} ${poly} ${maxX},${bottom}`);
        points.innerHTML = coords.map((p, i) =>
            `<circle class="point" cx="${p[0]}" cy="${p[1]}" r="4" tabindex="0" role="img" aria-label="${item.label[i]}: Rp${values[i].toLocaleString('id-ID')}"><title>${item.label[i]}: Rp${values[i].toLocaleString('id-ID')}</title></circle>`
        ).join('');
        labels.innerHTML = coords.map((p, i) =>
            `<text class="axis" x="${p[0]}" y="166" text-anchor="middle">${item.label[i]}</text>`
        ).join('');
        total.textContent = item.total;
        line.style.animation = 'none';
        line.getBoundingClientRect();
        line.style.animation = '';
    }

    document.querySelectorAll('.dash-period').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.dash-period').forEach(b => b.classList.remove('active'));
            button.classList.add('active');
            drawChart(button.dataset.period);
        });
    });
    drawChart('30hari');

    // Tandai pengingat dilihat
    document.getElementById('markReminders')?.addEventListener('click', function () {
        document.getElementById('reminderList').style.opacity = '.48';
        this.textContent = 'Sudah dilihat';
        this.disabled = true;
        showToast('Pengingat ditandai telah dilihat pada tampilan ini.');
    });

    // Unduh laporan ringkasan contoh dalam CSV
    document.getElementById('downloadReport')?.addEventListener('click', function () {
        const rows = [
            ['Ringkasan Dashboard KosManager'],
            ['Tanggal', new Date().toLocaleDateString('id-ID')],
            [],
            ['Indikator','Nilai'],
            ['Total kamar',48],
            ['Kamar terisi',36],
            ['Kamar kosong',6],
            ['Dalam perawatan',2],
            ['Penyewa aktif',36],
            ['Pengajuan menunggu',4],
            ['Pendapatan hari ini','Rp1.500.000'],
            ['Pendapatan bulan ini','Rp6.000.000'],
            ['Tagihan belum lunas','Rp8.500.000'],
            ['Total tunggakan','Rp3.000.000'],
            ['Denda diterima','Rp50.000'],
            [],
            ['Catatan','Data contoh, bukan laporan transaksi sebenarnya']
        ];
        const csv = rows.map(row => row.map(value => `"${String(value ?? '').replaceAll('"','""')}"`).join(';')).join('\r\n');
        const blob = new Blob(['\uFEFF' + csv], {type:'text/csv;charset=utf-8;'});
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'ringkasan-dashboard-kosmanager.csv';
        link.click();
        URL.revokeObjectURL(url);
        showToast('Laporan contoh berhasil diunduh.');
    });

    document.querySelectorAll('[data-toast]').forEach(button => {
        button.addEventListener('click', () => showToast(button.dataset.toast));
    });
});

// PENYEMPURNAAN PENCARIAN MENU ADMIN
(function () {
    const input = document.getElementById('menuSearch');
    const sidebar = document.getElementById('sideNavigation');

    if (!input || !sidebar || input.dataset.searchEnhanced === 'true') {
        return;
    }

    input.dataset.searchEnhanced = 'true';

    const wrapper = document.createElement('div');
    wrapper.className = 'global-search-wrap';

    input.parentNode.insertBefore(wrapper, input);
    wrapper.appendChild(input);

    const icon = document.createElement('span');
    icon.className = 'global-search-icon';
    icon.textContent = '⌕';
    wrapper.appendChild(icon);

    const results = document.createElement('div');
    results.className = 'global-search-results';
    results.setAttribute('role', 'listbox');
    results.setAttribute('aria-label', 'Hasil pencarian menu');
    wrapper.appendChild(results);

    const semuaMenu = Array.from(
        sidebar.querySelectorAll('.nav-link')
    ).map(function (link) {
        return {
            nama: link.querySelector('span:last-child')?.textContent.trim()
                || link.textContent.trim(),
            url: link.href,
            kategori: link.closest('.nav-group')
                ?.querySelector('.nav-title')?.textContent.trim()
                || 'Menu Admin'
        };
    }).filter(function (item) {
        return item.nama && item.url;
    });

    let pilihanAktif = -1;
    let hasilSaatIni = [];

    function tutupHasil() {
        results.classList.remove('show');
        pilihanAktif = -1;
    }

    function tampilkanHasil(keyword) {
        results.replaceChildren();
        pilihanAktif = -1;

        if (!keyword) {
            tutupHasil();
            return;
        }

        const kata = keyword.toLocaleLowerCase('id-ID');

        hasilSaatIni = semuaMenu.filter(function (item) {
            return item.nama.toLocaleLowerCase('id-ID').includes(kata)
                || item.kategori.toLocaleLowerCase('id-ID').includes(kata);
        });

        if (hasilSaatIni.length === 0) {
            const kosong = document.createElement('div');
            kosong.className = 'global-search-empty';
            kosong.textContent = 'Menu "' + keyword + '" tidak ditemukan.';
            results.appendChild(kosong);
            results.classList.add('show');
            return;
        }

        const caption = document.createElement('div');
        caption.className = 'global-search-caption';
        caption.textContent = 'Halaman ditemukan (' + hasilSaatIni.length + ')';
        results.appendChild(caption);

        hasilSaatIni.slice(0, 8).forEach(function (item, index) {
            const link = document.createElement('a');
            link.className = 'global-search-item';
            link.href = item.url;
            link.setAttribute('role', 'option');
            link.dataset.index = String(index);

            const simbol = document.createElement('span');
            simbol.className = 'global-search-item-icon';
            simbol.textContent = '↗';

            const teks = document.createElement('span');
            teks.className = 'global-search-item-text';

            const nama = document.createElement('span');
            nama.textContent = item.nama;

            const kategori = document.createElement('small');
            kategori.textContent = item.kategori;

            teks.append(nama, kategori);
            link.append(simbol, teks);

            link.addEventListener('mouseenter', function () {
                pilih(index);
            });

            results.appendChild(link);
        });

        const petunjuk = document.createElement('div');
        petunjuk.className = 'global-search-hint';
        petunjuk.textContent = 'Gunakan ↑ ↓ untuk memilih, Enter untuk membuka, Esc untuk menutup.';
        results.appendChild(petunjuk);

        results.classList.add('show');
    }

    function pilih(index) {
        const item = results.querySelector(
            '.global-search-item[data-index="' + index + '"]'
        );

        if (!item) return;

        results.querySelectorAll('.global-search-item').forEach(function (link) {
            link.classList.remove('selected');
            link.setAttribute('aria-selected', 'false');
        });

        item.classList.add('selected');
        item.setAttribute('aria-selected', 'true');
        pilihanAktif = index;
    }

    input.addEventListener('input', function () {
        const keyword = input.value.trim();

        // Filter menu sidebar yang sudah tersedia.
        sidebar.querySelectorAll('.nav-link').forEach(function (link) {
            const cocok = link.textContent.toLocaleLowerCase('id-ID')
                .includes(keyword.toLocaleLowerCase('id-ID'));

            link.style.display = !keyword || cocok ? 'flex' : 'none';
        });

        sidebar.querySelectorAll('.nav-group').forEach(function (group) {
            const terlihat = Array.from(
                group.querySelectorAll('.nav-link')
            ).some(function (link) {
                return link.style.display !== 'none';
            });

            group.style.display = !keyword || terlihat ? '' : 'none';
        });

        tampilkanHasil(keyword);
    });

    input.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowDown') {
            if (!hasilSaatIni.length) return;
            event.preventDefault();
            pilih(Math.min(pilihanAktif + 1, Math.min(hasilSaatIni.length, 8) - 1));
        }

        if (event.key === 'ArrowUp') {
            if (!hasilSaatIni.length) return;
            event.preventDefault();
            pilih(Math.max(pilihanAktif - 1, 0));
        }

        if (event.key === 'Enter') {
            const item = results.querySelector(
                '.global-search-item[data-index="' + pilihanAktif + '"]'
            );

            if (item && results.classList.contains('show')) {
                event.preventDefault();
                window.location.href = item.href;
            } else if (hasilSaatIni.length === 1) {
                window.location.href = hasilSaatIni[0].url;
            }
        }

        if (event.key === 'Escape') {
            tutupHasil();
            input.blur();
        }
    });

    document.addEventListener('click', function (event) {
        if (!wrapper.contains(event.target)) {
            tutupHasil();
        }
    });

    input.addEventListener('focus', function () {
        if (input.value.trim()) {
            tampilkanHasil(input.value.trim());
        }
    });

    // Pulihkan seluruh menu jika pencarian dikosongkan.
    input.addEventListener('search', function () {
        if (!input.value) {
            sidebar.querySelectorAll('.nav-link').forEach(function (link) {
                link.style.display = 'flex';
            });

            sidebar.querySelectorAll('.nav-group').forEach(function (group) {
                group.style.display = '';
            });

            tutupHasil();
        }
    });
})();
</script>
@endsection
