@extends('layouts.penyewa')

@section('judul', 'Dasbor Penyewa')
@section('breadcrumb', 'Dasbor')

@php
    $data = require resource_path('data/data_contoh_penyewa.php');
@endphp

@push('styles')
<style>
.pen-dashboard { padding-top: 27px; }

.pen-heading {
    margin-bottom: 19px;
    animation: penFadeUp .55s ease both;
}

.pen-eyebrow {
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.25px;
    color: #64836d;
}

.pen-heading h1 {
    font-size: 24px;
    letter-spacing: -.8px;
    margin: 7px 0 0;
    font-weight: 800;
    color: #25382c;
}

.pen-heading p {
    font-size: 10px;
    color: #89948b;
    margin: 6px 0 0;
}

.pen-date {
    font-size: 9px;
    color: #879187;
    background: white;
    border: 1px solid #e9eee8;
    padding: 9px 12px;
    border-radius: 8px;
    white-space: nowrap;
}

.pen-welcome-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(270px, .9fr);
    gap: 14px;
    margin-bottom: 17px;
}

.pen-welcome {
    min-height: 190px;
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    background: linear-gradient(115deg, #174b39, #287353);
    border-radius: 12px;
    padding: 25px 26px;
    color: white;
    animation: penFadeUp .55s .05s ease both;
}

.pen-welcome::before,
.pen-welcome::after {
    content: "";
    position: absolute;
    border: 1px solid #ffffff17;
    border-radius: 50%;
    pointer-events: none;
}

.pen-welcome::before {
    width: 230px;
    height: 230px;
    right: -40px;
    top: -150px;
    box-shadow: 0 0 0 25px #ffffff08, 0 0 0 50px #ffffff06;
}

.pen-welcome::after {
    width: 100px;
    height: 100px;
    right: 100px;
    bottom: -75px;
}

.pen-welcome-copy { position: relative; z-index: 2; }

.pen-welcome-label {
    font-size: 8px;
    font-weight: 800;
    letter-spacing: 1.2px;
    color: #b9d7c4;
}

.pen-welcome h2 {
    font-size: clamp(17px, 2vw, 22px);
    margin: 11px 0 0;
    letter-spacing: -.7px;
    font-weight: 800;
}

.pen-welcome p {
    max-width: 350px;
    font-size: 10px;
    line-height: 1.8;
    color: #d6e6dc;
    margin: 9px 0 0;
}

.pen-welcome-decoration {
    width: 62px;
    height: 62px;
    flex: none;
    border-radius: 18px;
    background: #ffffff18;
    border: 1px solid #ffffff18;
    display: grid;
    place-items: center;
    font-size: 27px;
    color: #f1d9a6;
    position: relative;
    z-index: 2;
}

.pen-room-mini {
    overflow: hidden;
    animation: penFadeUp .55s .12s ease both;
}

.pen-room-mini-visual {
    height: 112px;
    background:
        linear-gradient(135deg, #dce8dc 0%, #c5d8c8 50%, #a9c5b0 100%);
    position: relative;
    overflow: hidden;
    display: grid;
    place-items: center;
}

.pen-room-mini-visual::before {
    content: "";
    position: absolute;
    width: 140px;
    height: 140px;
    border-radius: 50%;
    background: #ffffff40;
    right: -35px;
    top: -80px;
}

.pen-room-mini-art {
    position: relative;
    z-index: 1;
    font-size: 39px;
    color: #537b60;
    opacity: .9;
}

.pen-room-mini-badge {
    position: absolute;
    top: 11px;
    right: 11px;
    background: #e8f5e9;
    color: #32734b;
    padding: 5px 8px;
    border-radius: 6px;
    font-size: 8px;
    font-weight: 800;
    z-index: 2;
}

.pen-room-mini-body { padding: 13px 15px 14px; }

.pen-room-mini-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.pen-room-mini-top h3 {
    font-size: 13px;
    font-weight: 800;
    margin: 0;
}

.pen-room-mini-top span {
    font-size: 8px;
    color: #34734e;
    font-weight: 800;
}

.pen-room-mini-body p {
    font-size: 9px;
    color: #89948b;
    margin: 5px 0 0;
}

.pen-room-mini-footer {
    border-top: 1px solid #edf0eb;
    margin-top: 11px;
    padding-top: 10px;
    display: flex;
    justify-content: space-between;
    gap: 8px;
    font-size: 8px;
    color: #879187;
}

.pen-room-mini-footer b { color: #315c43; }

.pen-card {
    background: white;
    border: 1px solid #e8ede7;
    border-radius: 10px;
    min-width: 0;
    box-shadow: 0 2px 8px #183b2505;
    transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
}

.pen-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 24px #183b2510;
    border-color: #dce8dc;
}

.pen-summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
}

.pen-summary-card {
    min-height: 105px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    animation: penFadeUp .55s ease both;
}

.pen-summary-card:nth-child(2) { animation-delay: .08s; }
.pen-summary-card:nth-child(3) { animation-delay: .16s; }

.pen-summary-icon {
    width: 41px;
    height: 41px;
    border-radius: 11px;
    background: #eaf3ec;
    color: #347b53;
    display: grid;
    place-items: center;
    font-size: 18px;
    flex: none;
}

.pen-summary-icon.blue {
    background: #edf2fa;
    color: #5d7eaf;
}

.pen-summary-icon.gold {
    background: #fbf3e4;
    color: #b38a43;
}

.pen-summary-label {
    font-size: 8px;
    color: #879188;
}

.pen-summary-value {
    font-size: 15px;
    font-weight: 800;
    margin-top: 6px;
    letter-spacing: -.35px;
    color: #2b3b30;
}

.pen-summary-note {
    font-size: 8px;
    color: #929b92;
    margin-top: 4px;
}

.pen-section { margin-top: 23px; }

.pen-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 11px;
}

.pen-section-head h2 {
    font-size: 12px;
    margin: 0;
    font-weight: 800;
    color: #2b3b30;
}

.pen-section-head p {
    font-size: 9px;
    color: #89948b;
    margin: 5px 0 0;
}

.pen-link {
    font-size: 9px;
    font-weight: 800;
    color: #287451;
    white-space: nowrap;
}

.pen-link:hover { color: #174b39; }

.pen-reminder {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px 16px;
    border: 1px solid #f0e4c7;
    background: #fffaf0;
    border-radius: 9px;
    animation: penFadeUp .55s .1s ease both;
}

.pen-reminder-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: #f8ebcf;
    color: #a77b31;
    display: grid;
    place-items: center;
    flex: none;
    font-size: 15px;
}

.pen-reminder-copy { min-width: 0; flex: 1; }

.pen-reminder-copy b {
    display: block;
    font-size: 9px;
    color: #574a2d;
}

.pen-reminder-copy p {
    font-size: 8px;
    color: #8b8069;
    line-height: 1.7;
    margin: 5px 0 0;
}

.pen-reminder-date {
    font-size: 8px;
    color: #a17c3d;
    font-weight: 800;
    white-space: nowrap;
}

.pen-bill-card {
    padding: 18px;
    animation: penFadeUp .55s .15s ease both;
}

.pen-bill-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-bottom: 14px;
    border-bottom: 1px solid #edf0eb;
}

.pen-bill-title {
    display: flex;
    align-items: center;
    gap: 10px;
}

.pen-bill-icon {
    width: 37px;
    height: 37px;
    border-radius: 10px;
    background: #eaf3ec;
    color: #347b53;
    display: grid;
    place-items: center;
    font-size: 16px;
}

.pen-bill-title h3 {
    font-size: 10px;
    margin: 0;
    font-weight: 800;
}

.pen-bill-title p {
    font-size: 8px;
    color: #89948b;
    margin: 4px 0 0;
}

.pen-bill-status {
    padding: 6px 9px;
    border-radius: 6px;
    font-size: 8px;
    font-weight: 800;
    background: #fff3df;
    color: #a77b31;
}

.pen-bill-content {
    display: grid;
    grid-template-columns: 1.1fr 1fr 1fr auto;
    gap: 17px;
    align-items: center;
    padding: 17px 0;
}

.pen-bill-field small {
    display: block;
    font-size: 8px;
    color: #89948b;
    margin-bottom: 6px;
}

.pen-bill-field b {
    font-size: 9px;
    color: #394a3e;
    font-weight: 800;
}

.pen-bill-amount {
    font-size: 17px !important;
    color: #236044 !important;
    letter-spacing: -.5px;
}

.pen-action {
    border: 1px solid #e6ece5;
    background: white;
    color: #43614c;
    border-radius: 7px;
    padding: 10px 13px;
    font-size: 8px;
    font-weight: 800;
    cursor: pointer;
    text-align: center;
    transition: .2s ease;
    white-space: nowrap;
}

.pen-action:hover {
    border-color: #70a481;
    background: #f3f8f3;
}

.pen-action.primary {
    background: #1b5b41;
    color: white;
    border-color: #1b5b41;
}

.pen-action.primary:hover {
    background: #287451;
    transform: translateY(-1px);
}

.pen-footer {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-top: 27px;
    padding-top: 14px;
    border-top: 1px solid #e7ede6;
    font-size: 8px;
    color: #909990;
}

.pen-toast {
    position: fixed;
    right: 22px;
    bottom: 22px;
    z-index: 100;
    background: #174b39;
    color: white;
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 10px;
    box-shadow: 0 8px 24px #102a1e33;
    opacity: 0;
    transform: translateY(10px);
    pointer-events: none;
    transition: .25s ease;
}

.pen-toast.show {
    opacity: 1;
    transform: translateY(0);
}

@keyframes penFadeUp {
    from { opacity: 0; transform: translateY(11px); }
    to { opacity: 1; transform: translateY(0); }
}

@media(max-width: 1050px) {
    .pen-welcome-grid { grid-template-columns: 1fr 1fr; }
    .pen-bill-content {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 700px) {
    .pen-welcome-grid { grid-template-columns: 1fr; }
    .pen-room-mini-visual { height: 125px; }
    .pen-summary-grid { grid-template-columns: 1fr; }
    .pen-summary-card { min-height: 83px; }
    .pen-bill-content { grid-template-columns: 1fr 1fr; }
    .pen-bill-content .pen-action { grid-column: 1 / -1; }
}

@media(max-width: 480px) {
    .pen-heading h1 { font-size: 21px; }
    .pen-welcome { min-height: 165px; padding: 20px; }
    .pen-welcome-decoration { width: 48px; height: 48px; font-size: 21px; }
    .pen-section-head { align-items: flex-start; }
    .pen-bill-content { gap: 14px 10px; }
    .pen-bill-amount { font-size: 15px !important; }
    .pen-reminder { padding: 12px; }
    .pen-reminder-date { display: none; }
    .pen-footer { flex-direction: column; }
}

@media(prefers-reduced-motion: reduce) {
    .pen-dashboard *, .pen-dashboard *::before, .pen-dashboard *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush

@section('konten')
<main class="pen-content pen-dashboard">

    <div class="pen-heading">
        <div class="pen-eyebrow">RUANG PRIBADI PENYEWA</div>
        <h1>Dasbor Saya</h1>
        <p>Ringkasan informasi hunian dan aktivitas pembayaran Anda.</p>
    </div>

    <section class="pen-welcome-grid">

        <article class="pen-welcome">
            <div class="pen-welcome-copy">
                <div class="pen-welcome-label">SELAMAT DATANG DI KOSMANAGER</div>
                <h2>Selamat datang, {{ $data['penyewa']['nama'] }}.</h2>
                <p>
                    Semua informasi hunian, masa sewa, dan pembayaran
                    Anda kini dapat dipantau dengan lebih mudah.
                </p>
            </div>
            <div class="pen-welcome-decoration">✦</div>
        </article>

        <article class="pen-card pen-room-mini">
            <div class="pen-room-mini-visual">
                <span class="pen-room-mini-badge">● {{ $data['kamar']['status'] }}</span>
                <div class="pen-room-mini-art">⌂</div>
            </div>
            <div class="pen-room-mini-body">
                <div class="pen-room-mini-top">
                    <h3>Kamar {{ $data['kamar']['nomor'] }}</h3>
                    <span>HUNIAN SAYA</span>
                </div>
                <p>{{ $data['kos']['nama'] }} · {{ $data['kamar']['tipe'] }}</p>
                <div class="pen-room-mini-footer">
                    <span>Harga sewa</span>
                    <b>{{ $data['kamar']['harga'] }} / bulan</b>
                </div>
            </div>
        </article>

    </section>

    <section class="pen-summary-grid">

        <article class="pen-card pen-summary-card">
            <div class="pen-summary-icon">◷</div>
            <div>
                <div class="pen-summary-label">Masa Sewa</div>
                <div class="pen-summary-value">{{ $data['sewa']['durasi'] }}</div>
                <div class="pen-summary-note">{{ $data['sewa']['status'] }} · {{ $data['sewa']['jenis'] }}</div>
            </div>
        </article>

        <article class="pen-card pen-summary-card">
            <div class="pen-summary-icon gold">▤</div>
            <div>
                <div class="pen-summary-label">Tagihan Aktif</div>
                <div class="pen-summary-value">{{ $data['tagihan']['jumlah'] }}</div>
                <div class="pen-summary-note">{{ $data['tagihan']['status'] }}</div>
            </div>
        </article>

        <article class="pen-card pen-summary-card">
            <div class="pen-summary-icon blue">✓</div>
            <div>
                <div class="pen-summary-label">Pembayaran Terakhir</div>
                <div class="pen-summary-value">{{ $data['pembayaran_terakhir']['jumlah'] }}</div>
                <div class="pen-summary-note">{{ $data['pembayaran_terakhir']['status'] }}</div>
            </div>
        </article>

    </section>

    <section class="pen-section">
        <div class="pen-section-head">
            <div>
                <h2>Informasi Penting</h2>
                <p>Pemberitahuan yang perlu Anda perhatikan.</p>
            </div>
        </div>

        <div class="pen-reminder">
            <div class="pen-reminder-icon">!</div>
            <div class="pen-reminder-copy">
                <b>{{ $data['pengingat'][0]['judul'] }}</b>
                <p>{{ $data['pengingat'][0]['keterangan'] }}</p>
            </div>
            <div class="pen-reminder-date">{{ $data['tagihan']['jatuh_tempo'] }}</div>
        </div>
    </section>

    <section class="pen-section">
        <div class="pen-section-head">
            <div>
                <h2>Tagihan Saya</h2>
                <p>Informasi tagihan sewa yang perlu Anda perhatikan.</p>
            </div>
            <a href="{{ route('penyewa.modul', ['slug' => 'tagihan']) }}"
               class="pen-link">
                Lihat semua →
            </a>
        </div>

        <article class="pen-card pen-bill-card">

            <div class="pen-bill-top">
                <div class="pen-bill-title">
                    <div class="pen-bill-icon">▤</div>
                    <div>
                        <h3>Tagihan Sewa {{ $data['tagihan']['periode'] }}</h3>
                        <p>{{ $data['tagihan']['nomor'] }}</p>
                    </div>
                </div>

                <span class="pen-bill-status">{{ $data['tagihan']['status'] }}</span>
            </div>

            <div class="pen-bill-content">

                <div class="pen-bill-field">
                    <small>Periode Tagihan</small>
                    <b>{{ $data['tagihan']['periode'] }}</b>
                </div>

                <div class="pen-bill-field">
                    <small>Metode Pembayaran</small>
                    <b>{{ $data['tagihan']['metode'] }}</b>
                </div>

                <div class="pen-bill-field">
                    <small>Total Tagihan</small>
                    <b class="pen-bill-amount">{{ $data['tagihan']['jumlah'] }}</b>
                </div>

                <button type="button"
                        class="pen-action primary">
                    Lihat Tagihan →
                </button>

            </div>
        </article>
    </section>

    <footer class="pen-footer">
        <span>© {{ now()->year }} KosManager. Dikelola dengan tenang.</span>
        <span>Data pratinjau · Belum terhubung dengan database</span>
    </footer>

</main>

<div class="pen-toast" id="penToast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toast = document.getElementById('penToast');
    let timer;

    document.querySelectorAll('[data-pen-toast]').forEach(function (element) {
        element.addEventListener('click', function () {
            if (!toast) return;

            toast.textContent = this.dataset.penToast;
            toast.classList.add('show');

            clearTimeout(timer);

            timer = setTimeout(function () {
                toast.classList.remove('show');
            }, 3000);
        });
    });
});
</script>
@endpush
