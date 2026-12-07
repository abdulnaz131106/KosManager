@extends('layouts.penyewa')

@section('judul', $modul['judul'])
@section('breadcrumb', $modul['judul'])

@section('konten')
<main class="pen-content">
    <div class="pen-module-heading">
        <div>
            <div class="pen-module-eyebrow">{{ $modul['kategori'] }} / PORTAL PENYEWA</div>
            <h1>{{ $modul['judul'] }}</h1>
            <p>{{ $modul['deskripsi'] }}</p>
        </div>
        <span class="pen-module-label">Pratinjau Modul</span>
    </div>

    <section class="pen-module-notice">
        <div class="pen-module-notice-icon">✦</div>
        <div>
            <b>Halaman {{ $modul['judul'] }} telah tersedia</b>
            <p>Anda sudah dapat membuka halaman ini melalui navigasi portal penyewa.</p>
        </div>
    </section>

    <section class="pen-module-card">
        <div class="pen-module-card-head">
            <div>
                <h2>Informasi yang akan tersedia</h2>
                <p>Ruang lingkup fitur pada modul ini.</p>
            </div>
            <span>{{ count($modul['fitur']) }} bagian</span>
        </div>

        <div class="pen-module-list">
            @foreach($modul['fitur'] as $index => $fitur)
                <div class="pen-module-row">
                    <span class="pen-module-number">{{ sprintf('%02d', $index + 1) }}</span>
                    <span>{{ $fitur }}</span>
                    <span class="pen-module-planned">Direncanakan</span>
                </div>
            @endforeach
        </div>
    </section>

    <div class="pen-module-footnote">
        <b>Tahap pengembangan</b>
        <p>Halaman ini masih berupa pratinjau. Informasi akun, data sewa, pembayaran, dan pengiriman formulir akan dihubungkan ke basis data setelah backend dan autentikasi selesai dibangun.</p>
    </div>
</main>
@endsection

@push('styles')
<style>
.pen-module-heading{display:flex;justify-content:space-between;align-items:flex-end;gap:15px;margin-bottom:19px}
.pen-module-eyebrow{font-size:9px;font-weight:800;letter-spacing:1px;color:#849185;margin-bottom:7px}
.pen-module-heading h1{font-size:25px;letter-spacing:-.8px;margin:0;font-weight:800}
.pen-module-heading p{font-size:11px;color:#89948b;line-height:1.7;margin:7px 0 0;max-width:650px}
.pen-module-label{font-size:9px;font-weight:700;color:#397452;background:#eaf3eb;border:1px solid #dce9dd;padding:8px 11px;border-radius:7px;white-space:nowrap}
.pen-module-notice{display:flex;align-items:center;gap:12px;padding:15px 17px;background:linear-gradient(110deg,#edf5ed,#f6f8f2);border:1px solid #dce9dd;border-radius:10px;margin-bottom:16px}
.pen-module-notice-icon{width:35px;height:35px;border-radius:50%;display:grid;place-items:center;background:white;color:#4c8059;flex:none}
.pen-module-notice b{font-size:11px;color:#315c3d}
.pen-module-notice p{font-size:9px;color:#788879;margin:4px 0 0}
.pen-module-card{background:#fff;border:1px solid #e9eee8;border-radius:10px;overflow:hidden;box-shadow:0 3px 12px #233b2705}
.pen-module-card-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:17px;border-bottom:1px solid #edf0eb}
.pen-module-card-head h2{font-size:13px;margin:0;font-weight:800}
.pen-module-card-head p{font-size:9px;color:#89948b;margin:5px 0 0}
.pen-module-card-head>span{font-size:9px;color:#718274;background:#f1f5f0;padding:6px 9px;border-radius:20px}
.pen-module-list{padding:3px 17px}
.pen-module-row{display:flex;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid #f0f2ee;font-size:10px}
.pen-module-row:last-child{border:0}
.pen-module-number{width:30px;height:30px;display:grid;place-items:center;background:#edf4ed;color:#347956;border-radius:8px;font-size:9px;font-weight:800;flex:none}
.pen-module-row>span:nth-child(2){flex:1}
.pen-module-planned{font-size:8px;color:#9a8050;background:#faf4e8;border-radius:20px;padding:5px 8px;white-space:nowrap}
.pen-module-footnote{margin-top:14px;padding:14px 16px;border:1px solid #eee9dc;background:#fbfaf5;border-radius:9px}
.pen-module-footnote b{font-size:10px;color:#75633d}
.pen-module-footnote p{font-size:9px;color:#88816e;line-height:1.7;margin:5px 0 0}
@media(max-width:600px){.pen-module-heading{align-items:flex-start;flex-direction:column}.pen-module-heading h1{font-size:22px}.pen-module-row{align-items:flex-start}.pen-module-planned{margin-left:auto}}
</style>
@endpush