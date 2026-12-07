@extends('layouts.admin')

@php
    $slug = request()->route('slug');

    $identitas = require resource_path('data/data_contoh_admin.php');

    $halamanModul = [
        'tagihan' => [
            'judul' => 'Tagihan',
            'kategori' => 'KEUANGAN',
            'deskripsi' => 'Pantau tagihan sewa, jatuh tempo, dan kewajiban pembayaran penyewa.',
            'statistik' => [['Total Tagihan','24'],['Belum Lunas','8'],['Jatuh Tempo','3'],['Sudah Lunas','16']],
            'kolom' => ['Nomor Tagihan','Penyewa','Periode','Jumlah','Status'],
            'baris' => [
                ['TGH-001','Andi Pratama','Desember 2026','Rp1.200.000','Belum Lunas'],
                ['TGH-002','Budi Santoso','Desember 2026','Rp950.000','Lunas'],
                ['TGH-003','Citra Lestari','Desember 2026','Rp1.100.000','Jatuh Tempo'],
                ['TGH-004','Dewi Anggraini','Desember 2026','Rp850.000','Lunas']
            ]
        ],
        'pembayaran' => [
            'judul' => 'Pembayaran',
            'kategori' => 'KEUANGAN',
            'deskripsi' => 'Kelola pencatatan pembayaran sewa dan verifikasi transaksi penyewa.',
            'statistik' => [['Transaksi Hari Ini','5'],['Menunggu Verifikasi','2'],['Terverifikasi','18'],['Total Simulasi','Rp12,5 jt']],
            'kolom' => ['Kode Pembayaran','Penyewa','Metode','Nominal','Status'],
            'baris' => [
                ['BYR-001','Andi Pratama','Transfer Bank','Rp1.200.000','Menunggu'],
                ['BYR-002','Budi Santoso','Tunai','Rp950.000','Terverifikasi'],
                ['BYR-003','Citra Lestari','QRIS','Rp1.100.000','Menunggu'],
                ['BYR-004','Dewi Anggraini','Transfer Bank','Rp850.000','Terverifikasi']
            ]
        ],
        'riwayat-transaksi' => [
            'judul' => 'Riwayat Transaksi',
            'kategori' => 'KEUANGAN',
            'deskripsi' => 'Telusuri catatan transaksi pembayaran dan perubahan status keuangan.',
            'statistik' => [['Total Transaksi','42'],['Transaksi Berhasil','36'],['Menunggu','4'],['Dibatalkan','2']],
            'kolom' => ['Kode Transaksi','Tanggal','Penyewa','Nominal','Keterangan'],
            'baris' => [
                ['TRX-001','07 Des 2026','Andi Pratama','Rp1.200.000','Pembayaran sewa'],
                ['TRX-002','06 Des 2026','Budi Santoso','Rp950.000','Pembayaran sewa'],
                ['TRX-003','05 Des 2026','Citra Lestari','Rp1.100.000','Pembayaran sewa'],
                ['TRX-004','04 Des 2026','Dewi Anggraini','Rp850.000','Pembayaran sewa']
            ]
        ],
        'nota-kuitansi' => [
            'judul' => 'Nota dan Kuitansi',
            'kategori' => 'KEUANGAN',
            'deskripsi' => 'Kelola bukti pembayaran dan dokumen transaksi penyewaan.',
            'statistik' => [['Total Dokumen','36'],['Nota','20'],['Kuitansi','16'],['Perlu Diproses','2']],
            'kolom' => ['Nomor Dokumen','Penyewa','Tanggal','Nominal','Jenis'],
            'baris' => [
                ['NKT-001','Andi Pratama','07 Des 2026','Rp1.200.000','Kuitansi'],
                ['NKT-002','Budi Santoso','06 Des 2026','Rp950.000','Nota'],
                ['NKT-003','Citra Lestari','05 Des 2026','Rp1.100.000','Kuitansi'],
                ['NKT-004','Dewi Anggraini','04 Des 2026','Rp850.000','Nota']
            ]
        ],
        'laporan-keuangan' => [
            'judul' => 'Laporan Keuangan',
            'kategori' => 'KEUANGAN',
            'deskripsi' => 'Ringkasan pemasukan, pengeluaran, dan kondisi keuangan usaha kos.',
            'statistik' => [['Pemasukan','Rp18,5 jt'],['Pengeluaran','Rp3,2 jt'],['Saldo Bersih','Rp15,3 jt'],['Transaksi','42']],
            'kolom' => ['Tanggal','Uraian','Kategori','Nominal','Jenis'],
            'baris' => [
                ['07 Des 2026','Pembayaran sewa kamar','Pendapatan','Rp1.200.000','Masuk'],
                ['06 Des 2026','Pembayaran listrik','Operasional','Rp750.000','Keluar'],
                ['05 Des 2026','Pembayaran sewa kamar','Pendapatan','Rp950.000','Masuk'],
                ['04 Des 2026','Perbaikan fasilitas','Perawatan','Rp350.000','Keluar']
            ]
        ],
        'laporan-kerusakan' => [
            'judul' => 'Laporan Kerusakan',
            'kategori' => 'LAYANAN',
            'deskripsi' => 'Pantau laporan kerusakan fasilitas dan tindak lanjut perbaikannya.',
            'statistik' => [['Total Laporan','12'],['Menunggu','3'],['Diproses','4'],['Selesai','5']],
            'kolom' => ['Kode Laporan','Pelapor','Lokasi','Tanggal','Status'],
            'baris' => [
                ['RKS-001','Andi Pratama','Kamar A01','07 Des 2026','Menunggu'],
                ['RKS-002','Budi Santoso','Kamar B02','06 Des 2026','Diproses'],
                ['RKS-003','Citra Lestari','Kamar A03','05 Des 2026','Selesai'],
                ['RKS-004','Dewi Anggraini','Kamar C01','04 Des 2026','Diproses']
            ]
        ],
        'surat-perjanjian' => [
            'judul' => 'Surat Perjanjian',
            'kategori' => 'LAYANAN',
            'deskripsi' => 'Kelola dokumen perjanjian sewa dan masa berlaku kontrak penyewa.',
            'statistik' => [['Total Dokumen','20'],['Aktif','15'],['Segera Berakhir','3'],['Berakhir','2']],
            'kolom' => ['Nomor Dokumen','Penyewa','Kamar','Tanggal Mulai','Status'],
            'baris' => [
                ['SP-001','Andi Pratama','A01','01 Des 2026','Aktif'],
                ['SP-002','Budi Santoso','B02','15 Nov 2026','Aktif'],
                ['SP-003','Citra Lestari','A03','01 Okt 2026','Segera Berakhir'],
                ['SP-004','Dewi Anggraini','C01','10 Sep 2026','Berakhir']
            ]
        ],
        'pengingat-whatsapp' => [
            'judul' => 'Pengingat WhatsApp',
            'kategori' => 'LAYANAN',
            'deskripsi' => 'Pantau daftar pengingat pembayaran dan pemberitahuan kepada penyewa.',
            'statistik' => [['Jadwal Pengingat','8'],['Terkirim','5'],['Menunggu','2'],['Gagal','1']],
            'kolom' => ['Penyewa','Nomor Tujuan','Jenis Pengingat','Jadwal','Status'],
            'baris' => [
                ['Andi Pratama','08xxxxxxxxxx','Pengingat Tagihan','07 Des 2026','Menunggu'],
                ['Budi Santoso','08xxxxxxxxxx','Konfirmasi Pembayaran','06 Des 2026','Terkirim'],
                ['Citra Lestari','08xxxxxxxxxx','Jatuh Tempo','05 Des 2026','Terkirim'],
                ['Dewi Anggraini','08xxxxxxxxxx','Pengingat Sewa','04 Des 2026','Gagal']
            ]
        ],
        'pengaturan-kos' => [
            'judul' => 'Pengaturan Kos',
            'kategori' => 'PENGATURAN',
            'deskripsi' => 'Kelola identitas, informasi, dan ketentuan umum properti kos.',
            'statistik' => [['Identitas','1'],['Informasi','Tersedia'],['Profil Kos','Pratinjau'],['Status','Simulasi']],
            'kolom' => ['Pengaturan','Nilai Contoh','Keterangan','Status',''],
            'baris' => [
                ['Nama Kos','KosManager Residence','Identitas properti','Pratinjau',''],
                ['Nama Pengelola','Pengelola Kos','Penanggung jawab','Pratinjau',''],
                ['Alamat Kos','Karanganyar','Alamat properti','Pratinjau',''],
                ['Kontak','08xxxxxxxxxx','Nomor pengelola','Pratinjau','']
            ]
        ],
        'pengaturan-pembayaran' => [
            'judul' => 'Pengaturan Pembayaran',
            'kategori' => 'PENGATURAN',
            'deskripsi' => 'Atur ketentuan pembayaran, metode transaksi, dan batas waktu pelunasan.',
            'statistik' => [['Metode','3'],['Jatuh Tempo','Tgl 5'],['Konfirmasi','Manual'],['Status','Pratinjau']],
            'kolom' => ['Pengaturan','Nilai Contoh','Keterangan','Status',''],
            'baris' => [
                ['Metode Pembayaran','Transfer Bank','Pembayaran melalui rekening','Pratinjau',''],
                ['QRIS','Diaktifkan','Metode pembayaran digital','Pratinjau',''],
                ['Pembayaran Tunai','Diaktifkan','Pembayaran langsung','Pratinjau',''],
                ['Batas Pembayaran','Tanggal 5','Batas pelunasan bulanan','Pratinjau','']
            ]
        ],
        'pengaturan-denda' => [
            'judul' => 'Pengaturan Denda',
            'kategori' => 'PENGATURAN',
            'deskripsi' => 'Atur aturan denda keterlambatan dan perhitungan kewajiban penyewa.',
            'statistik' => [['Denda','Aktif'],['Perhitungan','Harian'],['Jenis','Nominal Tetap'],['Status','Pratinjau']],
            'kolom' => ['Pengaturan','Nilai Contoh','Keterangan','Status',''],
            'baris' => [
                ['Penerapan Denda','Aktif','Denda setelah jatuh tempo','Pratinjau',''],
                ['Metode Perhitungan','Harian','Dihitung per hari keterlambatan','Pratinjau',''],
                ['Jenis Denda','Nominal Tetap','Dapat disesuaikan pengelola','Pratinjau',''],
                ['Masa Tenggang','0 Hari','Sesuai ketentuan pengelola','Pratinjau','']
            ]
        ],
        'akun-admin' => [
            'judul' => 'Akun Admin',
            'kategori' => 'PENGATURAN',
            'deskripsi' => 'Informasi akun pengelola dan gambaran pengaturan akses administrasi.',
            'statistik' => [['Akun Admin','1'],['Peran','Administrator'],['Akses','Penuh'],['Status','Pratinjau']],
            'kolom' => ['Nama','Alamat Email','Peran','Status','Keterangan'],
            'baris' => [
                ['Administrator','admin@kosmanager.test','Administrator','Aktif','Data contoh'],
                ['Pengelola','pengelola@kosmanager.test','Pengelola','Pratinjau','Data contoh']
            ]
        ],
        'riwayat-aktivitas' => [
            'judul' => 'Riwayat Aktivitas',
            'kategori' => 'SISTEM',
            'deskripsi' => 'Pantau catatan aktivitas pengguna dan perubahan pada sistem.',
            'statistik' => [['Aktivitas','48'],['Hari Ini','8'],['Pengguna','2'],['Jenis Aktivitas','5']],
            'kolom' => ['Waktu','Pengguna','Aktivitas','Modul','Keterangan'],
            'baris' => [
                ['07 Des 2026 10:15','Administrator','Membuka halaman','Tagihan','Data contoh'],
                ['07 Des 2026 09:45','Administrator','Memeriksa transaksi','Pembayaran','Data contoh'],
                ['06 Des 2026 15:30','Pengelola','Melihat penyewa','Data Penyewa','Data contoh'],
                ['06 Des 2026 13:20','Administrator','Memperbarui informasi','Pengaturan Kos','Data contoh']
            ]
        ]
    ];

    $halaman = $halamanModul[$slug] ?? [
        'judul' => $modul['judul'] ?? 'Modul Admin',
        'kategori' => $modul['kategori'] ?? 'ADMINISTRASI',
        'deskripsi' => $modul['deskripsi'] ?? 'Pengelolaan sistem KosManager.',
        'statistik' => [['Status','Pratinjau'],['Data','Belum Ada'],['Modul','Admin'],['Mode','Simulasi']],
        'kolom' => ['Informasi','Keterangan','Status','Catatan',''],
        'baris' => [['Modul','Belum dikonfigurasi','Pratinjau','Menunggu pengembangan','']]
    ];

    $menus = [
        ['RUANG KERJA', [
            ['Dashboard','grid',null],['Data Kamar','door','data-kamar'],
            ['Fasilitas','spark','fasilitas'],['Kalender Kamar','calendar','kalender-kamar'],
            ['Data Penyewa','users','data-penyewa'],['Pengajuan Sewa','clipboard','pengajuan-sewa'],
            ['Data Penyewaan','contract','data-penyewaan'],['Perpanjangan Sewa','clock','perpanjangan-sewa']
        ]],
        ['KEUANGAN', [
            ['Tagihan','receipt','tagihan'],['Pembayaran','wallet','pembayaran'],
            ['Riwayat Transaksi','history','riwayat-transaksi'],
            ['Nota dan Kuitansi','file','nota-kuitansi'],['Laporan Keuangan','chart','laporan-keuangan']
        ]],
        ['LAYANAN', [
            ['Laporan Kerusakan','alert','laporan-kerusakan'],
            ['Surat Perjanjian','contract','surat-perjanjian'],
            ['Pengingat WhatsApp','message','pengingat-whatsapp']
        ]],
        ['PENGATURAN', [
            ['Pengaturan Kos','spark','pengaturan-kos'],
            ['Pengaturan Pembayaran','wallet','pengaturan-pembayaran'],
            ['Pengaturan Denda','receipt','pengaturan-denda'],['Akun Admin','users','akun-admin']
        ]],
        ['SISTEM', [['Riwayat Aktivitas','history','riwayat-aktivitas']]]
    ];
@endphp

@section('judul', $halaman['judul'])

@push('styles')
<style>
.km-page{--ink:#203c30;--muted:#7d8b81;--line:#e9eee9;--green:#176348;--pale:#f3f7f2;color:var(--ink);padding:24px;max-width:1500px;margin:auto}
.km-page *{box-sizing:border-box}
.km-head{display:flex;justify-content:space-between;align-items:flex-end;gap:18px;margin-bottom:20px}
.km-kicker{font-size:10px;font-weight:800;letter-spacing:1.5px;color:#7a9485;text-transform:uppercase}
.km-title{font-size:clamp(24px,2.5vw,32px);font-weight:800;letter-spacing:-1px;margin:6px 0;color:#1d4433}
.km-desc{font-size:12px;color:#849087;margin:0;line-height:1.65;max-width:680px}
.km-date{font-size:11px;color:#718176;background:#fff;border:1px solid var(--line);padding:10px 13px;border-radius:11px;white-space:nowrap}
.km-demo{display:flex;gap:10px;align-items:flex-start;padding:12px 15px;border:1px solid #e6eadc;background:#f7f8f1;border-radius:12px;margin-bottom:18px}
.km-demo b{font-size:11px;color:#48634d;display:block;margin-bottom:3px}
.km-demo span{font-size:10px;color:#849087;line-height:1.6}
.km-demo i{font-style:normal;width:25px;height:25px;display:grid;place-items:center;border-radius:8px;background:#fff;color:#65816a;flex:none}
.km-grid{display:grid;gap:13px}
.km-kpis{grid-template-columns:repeat(4,minmax(0,1fr));margin-bottom:18px}
.km-card,.km-panel{background:#fff;border:1px solid var(--line);border-radius:15px;box-shadow:0 5px 20px rgba(27,58,39,.035)}
.km-kpi{padding:16px;position:relative;overflow:hidden;animation:km-rise .45s ease both}
.km-kpi:nth-child(2){animation-delay:.05s}.km-kpi:nth-child(3){animation-delay:.1s}.km-kpi:nth-child(4){animation-delay:.15s}
.km-kpi small{font-size:10px;color:#87938a;display:block}.km-kpi strong{display:block;font-size:23px;letter-spacing:-.7px;color:#254b38;margin:8px 0 4px}.km-kpi em{font-size:9px;font-style:normal;color:#849087}
.km-kpi:after{content:"";position:absolute;width:65px;height:65px;border-radius:50%;right:-22px;top:-24px;background:#eaf3ec}
.km-panel{padding:18px;margin-bottom:16px}
.km-panel-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px}
.km-panel-head h2{font-size:14px;margin:0;color:#294a38}.km-panel-head p{font-size:10px;color:#8a968d;margin:4px 0 0}
.km-actions{display:flex;gap:8px;flex-wrap:wrap}
.km-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;border:1px solid #e3eae3;background:#fff;color:#53675a;border-radius:9px;padding:9px 12px;font-size:10px;font-weight:700;text-decoration:none;cursor:pointer;transition:.2s}
.km-btn:hover{transform:translateY(-2px);box-shadow:0 5px 14px #1b55300d}.km-btn.primary{background:#176348;border-color:#176348;color:white}
.km-btn:disabled{opacity:.45;cursor:not-allowed;transform:none;box-shadow:none}
.km-badge{display:inline-flex;align-items:center;padding:5px 9px;border-radius:20px;background:#edf5ef;color:#397653;font-size:9px;font-weight:800;white-space:nowrap}
.km-badge.warn{background:#fff4e3;color:#ae762a}.km-badge.danger{background:#faecea;color:#b65d52}.km-badge.blue{background:#edf3fb;color:#587da8}.km-muted{color:#89968c;font-size:10px}
.km-row{display:flex;justify-content:space-between;align-items:center;gap:12px}
.km-progress{height:7px;background:#edf1ed;border-radius:10px;overflow:hidden}.km-progress span{display:block;height:100%;border-radius:10px;background:linear-gradient(90deg,#5a9c76,#1d694c)}
.km-list{display:grid;gap:10px}
.km-item{display:flex;justify-content:space-between;align-items:center;gap:14px;padding:13px;border:1px solid #edf1ed;border-radius:12px;transition:.2s}
.km-item:hover{border-color:#cbded0;transform:translateY(-1px)}
.km-item-main{display:flex;align-items:center;gap:11px;min-width:0}
.km-icon{width:37px;height:37px;display:grid;place-items:center;border-radius:11px;background:#edf5ef;color:#397653;font-size:15px;flex:none}
.km-item h3{font-size:11px;margin:0 0 4px;color:#304b3a}.km-item p{font-size:9px;color:#8b968e;margin:0;line-height:1.5}
.km-amount{font-size:12px;font-weight:800;color:#294a38;white-space:nowrap}
.km-two{grid-template-columns:minmax(0,1.5fr) minmax(260px,.85fr);align-items:start}
.km-table-wrap{overflow:auto}
.km-table{width:100%;border-collapse:collapse;min-width:650px}
.km-table th{text-align:left;padding:11px 12px;background:#f8faf7;color:#819086;font-size:9px;letter-spacing:.5px}
.km-table td{padding:13px 12px;border-top:1px solid #edf1ed;font-size:10px;color:#607166}
.km-table tr:hover td{background:#fbfcfa}
.km-timeline{display:grid;gap:0}
.km-timeline-item{display:grid;grid-template-columns:22px 1fr;gap:12px;position:relative;padding-bottom:20px}
.km-timeline-item:not(:last-child):before{content:"";position:absolute;left:8px;top:18px;bottom:0;width:1px;background:#e3ebe4}
.km-dot{width:17px;height:17px;border-radius:50%;background:#eaf3ec;border:4px solid #b8d3c0;z-index:1}
.km-timeline-item h3{font-size:11px;margin:0 0 4px}.km-timeline-item p{font-size:10px;color:#829087;margin:0;line-height:1.6}
.km-chart{height:190px;display:flex;align-items:flex-end;gap:13px;padding:15px 8px 0;border-bottom:1px solid #e9eee9}
.km-bar{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:7px;height:100%}
.km-bar span{width:min(32px,70%);border-radius:7px 7px 2px 2px;background:linear-gradient(180deg,#82b695,#216b4e);min-height:7px;transition:height .5s}
.km-bar small{font-size:9px;color:#89958c}
.km-document{padding:18px;border:1px solid #e8eee8;border-radius:13px;background:linear-gradient(145deg,#fff,#f8fbf8)}
.km-document-mark{width:36px;height:36px;border-radius:10px;background:#eaf3ec;color:#28694b;display:grid;place-items:center;margin-bottom:13px}
.km-document h3{font-size:12px;margin:0 0 5px}.km-document p{font-size:9px;color:#849087;line-height:1.6;margin:0 0 12px}
.km-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.km-field label{display:block;font-size:9px;font-weight:800;color:#75857a;margin-bottom:6px}
.km-field input,.km-field select,.km-field textarea{width:100%;border:1px solid #e4ebe4;background:#fbfcfa;border-radius:9px;padding:10px;font:inherit;font-size:10px;color:#52675a;outline:none}
.km-field textarea{min-height:75px;resize:vertical}
.km-setting{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:14px 0;border-bottom:1px solid #edf1ed}
.km-setting:last-child{border:0}.km-setting b{display:block;font-size:11px;color:#385441;margin-bottom:4px}.km-setting small{font-size:9px;color:#87938a}
.km-toggle{width:35px;height:20px;border-radius:20px;background:#dce5dd;position:relative;flex:none}.km-toggle:after{content:"";position:absolute;width:14px;height:14px;top:3px;left:3px;background:white;border-radius:50%;box-shadow:0 1px 3px #0002}
.km-print-area{background:#fff;border:1px solid #e7ece7;border-radius:12px;padding:24px;max-width:650px;margin:auto;color:#304739}
.km-print-area h2{font-size:20px;margin:0 0 4px}.km-print-area p{font-size:10px;color:#77867b;line-height:1.6}
.km-print-line{border-top:1px dashed #cfd9d0;margin:16px 0}
.km-priority{font-size:9px;font-weight:800;letter-spacing:.5px}
@keyframes km-rise{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
@media(max-width:900px){.km-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}.km-two{grid-template-columns:1fr}}
@media(max-width:620px){.km-page{padding:17px 12px 25px}.km-head{align-items:flex-start;flex-direction:column}.km-date{display:none}.km-kpis{gap:8px}.km-kpi{padding:12px}.km-kpi strong{font-size:19px}.km-panel{padding:13px}.km-form-grid{grid-template-columns:1fr}.km-item{align-items:flex-start}.km-actions{width:100%}}
@media print{body *{visibility:hidden!important}.km-print-area,.km-print-area *{visibility:visible!important}.km-print-area{position:absolute;left:0;top:0;width:100%;max-width:none;border:0!important;box-shadow:none!important}.km-no-print{display:none!important}}
@media(prefers-reduced-motion:reduce){.km-page *{animation:none!important;transition:none!important}}
</style>
@endpush

@section('konten')
<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="brand">
            <span class="brand-logo"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg></span>
            <div><div class="brand-name">KosManager</div><div class="brand-sub">Admin Panel</div></div>
        </div>
        <nav class="side-nav" id="sideNavigation">
            @foreach($menus as [$kelompok,$items])
                <div class="nav-group">
                    <div class="nav-title">{{ $kelompok }}</div>
                    @foreach($items as [$label,$icon,$menuSlug])
                        @php
                            $aktif = $menuSlug === null ? request()->routeIs('admin.dashboard') : $slug === $menuSlug;
                            $alamat = $menuSlug === null ? route('admin.dashboard') : route('admin.dashboard.modul', ['slug' => $menuSlug]);
                        @endphp
                        <a href="{{ $alamat }}" class="nav-link {{ $aktif ? 'active' : '' }}">
                            @include('admin.dashboard.partials.ikon',['nama'=>$icon])
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
        <div class="nav-bottom"><a href="{{ url('/') }}" class="nav-link">@include('admin.dashboard.partials.ikon',['nama'=>'house'])<span>Lihat Website Publik</span></a></div>
    </aside>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="admin-main">
        @include('admin.dashboard.partials.topbar', ['judulTopbar'=>$halaman['judul'],'identitasTopbar'=>$identitas['identitas'] ?? []])
        <main class="km-page">
            <header class="km-head">
                <div><div class="km-kicker">{{ $halaman['kategori'] }} / KOSMANAGER</div><h1 class="km-title">{{ $halaman['judul'] }}</h1><p class="km-desc">{{ $halaman['deskripsi'] }}</p></div>
                <div class="km-actions"><div class="km-date">{{ now()->translatedFormat('l, d F Y') }}</div>
                    @if(in_array($slug, ['tagihan','pembayaran','riwayat-transaksi','laporan-keuangan','laporan-kerusakan','riwayat-aktivitas']))
                        <button class="km-btn primary km-no-print" type="button" id="kmExport">Ekspor CSV</button>
                    @endif
                </div>
            </header>
            <div class="km-demo"><i>i</i><div><b>Mode pratinjau — data simulasi</b><span>Data pada halaman ini merupakan contoh antarmuka, belum tersimpan ke database dan belum menjalankan transaksi nyata.</span></div></div>

            @if($slug === 'tagihan')
                <section class="km-grid km-kpis">
                    @foreach($halaman['statistik'] as $s)<article class="km-card km-kpi"><small>{{ $s[0] }}</small><strong>{{ $s[1] }}</strong><em>Ringkasan data contoh</em></article>@endforeach
                </section>
                <section class="km-grid km-two">
                    <div class="km-panel">
                        <div class="km-panel-head"><div><h2>Daftar tagihan penyewa</h2><p>Prioritaskan tagihan yang mendekati atau melewati jatuh tempo</p></div><span class="km-badge warn">3 perlu perhatian</span></div>
                        <div class="km-list">
                            @foreach($halaman['baris'] as $r)
                            <article class="km-item"><div class="km-item-main"><div class="km-icon">▤</div><div><h3>{{ $r[0] }} · {{ $r[1] }}</h3><p>{{ $r[2] }} · Jatuh tempo tanggal 5 · Sisa kewajiban mengikuti pembayaran</p><span class="km-badge {{ $r[4] === 'Lunas' ? '' : ($r[4] === 'Jatuh Tempo' ? 'danger' : 'warn') }}">{{ $r[4] }}</span></div></div><div class="km-amount">{{ $r[3] }}</div></article>
                            @endforeach
                        </div>
                    </div>
                    <aside class="km-panel"><div class="km-panel-head"><div><h2>Komposisi tagihan</h2><p>Gambaran status pembayaran</p></div></div><div class="km-setting"><div><b>Sudah lunas</b><small>16 tagihan</small></div><strong>67%</strong></div><div class="km-progress"><span style="width:67%"></span></div><div class="km-setting"><div><b>Belum lunas</b><small>8 tagihan</small></div><strong>33%</strong></div><div class="km-progress"><span style="width:33%;background:#d9a34f"></span></div><p class="km-muted" style="margin-top:18px">Gunakan daftar tagihan untuk memantau kewajiban setiap penyewa.</p></aside>
                </section>
            @elseif($slug === 'pembayaran')
                <section class="km-grid km-kpis">@foreach($halaman['statistik'] as $s)<article class="km-card km-kpi"><small>{{ $s[0] }}</small><strong>{{ $s[1] }}</strong><em>Ringkasan pembayaran</em></article>@endforeach</section>
                <section class="km-grid km-two"><div class="km-panel"><div class="km-panel-head"><div><h2>Antrian pemeriksaan pembayaran</h2><p>Periksa metode dan status transaksi sebelum verifikasi</p></div><span class="km-badge warn">Perlu diperiksa</span></div><div class="km-list">@foreach($halaman['baris'] as $r)<article class="km-item"><div class="km-item-main"><div class="km-icon">↗</div><div><h3>{{ $r[0] }} · {{ $r[1] }}</h3><p>{{ $r[2] }} · {{ $r[3] }}</p><span class="km-badge {{ $r[4] === 'Menunggu' ? 'warn' : '' }}">{{ $r[4] }}</span></div></div><div class="km-actions"><button class="km-btn" type="button" disabled>Detail</button><button class="km-btn primary" type="button" disabled>Verifikasi</button></div></article>@endforeach</div></div><aside class="km-panel"><div class="km-panel-head"><div><h2>Metode pembayaran</h2><p>Saluran pembayaran yang digunakan</p></div></div>@foreach(['Transfer Bank','QRIS','Tunai'] as $m)<div class="km-setting"><div><b>{{ $m }}</b><small>Metode pada data simulasi</small></div><span class="km-badge">Tersedia</span></div>@endforeach</aside></section>
            @elseif($slug === 'riwayat-transaksi')
                <section class="km-grid km-kpis">@foreach($halaman['statistik'] as $s)<article class="km-card km-kpi"><small>{{ $s[0] }}</small><strong>{{ $s[1] }}</strong><em>Periode data contoh</em></article>@endforeach</section>
                <section class="km-panel"><div class="km-panel-head"><div><h2>Linimasa transaksi</h2><p>Urutan transaksi berdasarkan tanggal terbaru</p></div><div class="km-actions"><select class="km-btn"><option>Semua transaksi</option><option>Pemasukan</option><option>Pengeluaran</option></select><button class="km-btn" type="button" disabled>Filter tanggal</button></div></div><div class="km-timeline">@foreach($halaman['baris'] as $r)<div class="km-timeline-item"><span class="km-dot"></span><div class="km-row"><div><h3>{{ $r[0] }} · {{ $r[2] }}</h3><p>{{ $r[1] }} — {{ $r[4] }}</p></div><strong class="km-amount">{{ $r[3] }}</strong></div></div>@endforeach</div></section>
            @elseif($slug === 'nota-kuitansi')
                <section class="km-grid km-kpis">@foreach($halaman['statistik'] as $s)<article class="km-card km-kpi"><small>{{ $s[0] }}</small><strong>{{ $s[1] }}</strong><em>Dokumen contoh</em></article>@endforeach</section>
                <section class="km-panel km-no-print"><div class="km-panel-head"><div><h2>Dokumen terbaru</h2><p>Pilih dokumen untuk melihat pratinjau cetak</p></div></div><div class="km-grid" style="grid-template-columns:repeat(auto-fit,minmax(210px,1fr))">@foreach($halaman['baris'] as $r)<article class="km-document"><div class="km-document-mark">▤</div><h3>{{ $r[0] }} · {{ $r[4] }}</h3><p>{{ $r[1] }}<br>{{ $r[2] }} · {{ $r[3] }}</p><button class="km-btn primary" type="button" onclick="window.print()">Cetak pratinjau</button></article>@endforeach</div></section>
                <section class="km-panel"><div class="km-print-area"><div class="km-row"><div><div class="km-kicker">KOSMANAGER RESIDENCE</div><h2>BUKTI PEMBAYARAN</h2><p>Dokumen pratinjau · bukan bukti transaksi nyata</p></div><div class="km-amount">NKT-001</div></div><div class="km-print-line"></div><div class="km-row"><span class="km-muted">Diterima dari</span><b>Andi Pratama</b></div><div class="km-row" style="margin-top:12px"><span class="km-muted">Tanggal</span><b>07 Desember 2026</b></div><div class="km-row" style="margin-top:12px"><span class="km-muted">Keterangan</span><b>Pembayaran sewa kamar</b></div><div class="km-print-line"></div><div class="km-row"><b>Total diterima</b><strong style="font-size:22px">Rp1.200.000</strong></div><p style="margin-top:35px;text-align:right">Pengelola Kos<br><br><br>(________________)</p><div class="km-no-print"><button class="km-btn primary" type="button" onclick="window.print()">Cetak / Simpan PDF</button></div></div></section>
            @elseif($slug === 'laporan-keuangan')
                <section class="km-grid km-kpis">@foreach($halaman['statistik'] as $s)<article class="km-card km-kpi"><small>{{ $s[0] }}</small><strong>{{ $s[1] }}</strong><em>Ringkasan periode simulasi</em></article>@endforeach</section>
                <section class="km-grid km-two"><div class="km-panel"><div class="km-panel-head"><div><h2>Tren arus kas</h2><p>Visualisasi ilustratif pendapatan mingguan</p></div><span class="km-badge">Desember 2026</span></div><div class="km-chart">@foreach([38,58,47,86,65,73,96] as $i=>$v)<div class="km-bar"><span style="height:{{ $v }}%"></span><small>{{ ['1 Des','2 Des','3 Des','4 Des','5 Des','6 Des','7 Des'][$i] }}</small></div>@endforeach</div></div><aside class="km-panel"><div class="km-panel-head"><div><h2>Ringkasan arus kas</h2><p>Perbandingan simulasi</p></div></div><div class="km-setting"><div><b>Pemasukan</b><small>Seluruh pendapatan</small></div><strong>Rp18,5 jt</strong></div><div class="km-progress"><span style="width:85%"></span></div><div class="km-setting"><div><b>Pengeluaran</b><small>Operasional dan perawatan</small></div><strong>Rp3,2 jt</strong></div><div class="km-progress"><span style="width:25%;background:#d6a25b"></span></div><div class="km-setting"><div><b>Saldo bersih</b><small>Pemasukan dikurangi pengeluaran</small></div><strong>Rp15,3 jt</strong></div></aside></section>
                <section class="km-panel"><div class="km-panel-head"><div><h2>Rincian arus kas</h2><p>Catatan transaksi contoh</p></div><button class="km-btn" type="button" disabled>Ekspor laporan</button></div><div class="km-table-wrap"><table class="km-table"><thead><tr>@foreach($halaman['kolom'] as $c)<th>{{ strtoupper($c) }}</th>@endforeach</tr></thead><tbody>@foreach($halaman['baris'] as $r)<tr>@foreach($r as $v)<td>{{ $v }}</td>@endforeach</tr>@endforeach</tbody></table></div></section>
            @elseif($slug === 'laporan-kerusakan')
                <section class="km-grid km-kpis">@foreach($halaman['statistik'] as $s)<article class="km-card km-kpi"><small>{{ $s[0] }}</small><strong>{{ $s[1] }}</strong><em>Penanganan fasilitas</em></article>@endforeach</section>
                <section class="km-panel"><div class="km-panel-head"><div><h2>Papan tindak lanjut kerusakan</h2><p>Lokasi, jenis kerusakan, prioritas, dan progres penanganan</p></div><span class="km-badge warn">3 menunggu</span></div><div class="km-grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">@foreach($halaman['baris'] as $i=>$r)<article class="km-document"><div class="km-row"><span class="km-badge {{ $i===0 ? 'danger' : ($i===1 ? 'warn' : '') }}">{{ $i===0 ? 'Prioritas tinggi' : ($i===1 ? 'Prioritas sedang' : 'Prioritas normal') }}</span><span class="km-muted">{{ $r[0] }}</span></div><h3 style="margin-top:14px">{{ ['Kerusakan instalasi air','Lampu kamar tidak menyala','Kunci pintu rusak','Kebocoran plafon'][$i] }}</h3><p><b>Lokasi:</b> {{ $r[2] }}<br><b>Pelapor:</b> {{ $r[1] }}<br><b>Tanggal:</b> {{ $r[3] }}</p><div class="km-row"><span class="km-muted">Progres</span><b>{{ $r[4] }}</b></div><div class="km-progress" style="margin-top:8px"><span style="width:{{ [25,55,100,60][$i] }}%"></span></div></article>@endforeach</div></section>
            @elseif($slug === 'surat-perjanjian')
                <section class="km-grid km-kpis">@foreach($halaman['statistik'] as $s)<article class="km-card km-kpi"><small>{{ $s[0] }}</small><strong>{{ $s[1] }}</strong><em>Dokumen sewa</em></article>@endforeach</section>
                <section class="km-panel"><div class="km-panel-head"><div><h2>Arsip perjanjian sewa</h2><p>Pantau masa berlaku dan status dokumen setiap penyewa</p></div><button class="km-btn primary" type="button" disabled>+ Buat perjanjian</button></div><div class="km-grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">@foreach($halaman['baris'] as $r)<article class="km-document"><div class="km-document-mark">▧</div><h3>{{ $r[0] }}</h3><p>{{ $r[1] }} · Kamar {{ $r[2] }}<br>Mulai {{ $r[3] }}</p><div class="km-row"><span class="km-badge {{ $r[4] === 'Aktif' ? '' : 'warn' }}">{{ $r[4] }}</span><button class="km-btn" type="button" disabled>Lihat dokumen</button></div></article>@endforeach</div></section>
            @elseif($slug === 'pengingat-whatsapp')
                <section class="km-grid km-kpis">@foreach($halaman['statistik'] as $s)<article class="km-card km-kpi"><small>{{ $s[0] }}</small><strong>{{ $s[1] }}</strong><em>Jadwal pengingat</em></article>@endforeach</section>
                <section class="km-grid km-two"><div class="km-panel"><div class="km-panel-head"><div><h2>Daftar penerima pengingat</h2><p>Nomor contoh harus diganti dengan nomor WhatsApp yang valid</p></div></div><div class="km-list">@foreach($halaman['baris'] as $r)<article class="km-item"><div class="km-item-main"><div class="km-icon">☏</div><div><h3>{{ $r[0] }}</h3><p>{{ $r[1] }} · {{ $r[2] }} · {{ $r[3] }}</p><span class="km-badge {{ $r[4] === 'Gagal' ? 'danger' : ($r[4] === 'Menunggu' ? 'warn' : '') }}">{{ $r[4] }}</span></div></div><button class="km-btn primary km-wa" type="button" data-phone="{{ $r[1] }}" data-name="{{ $r[0] }}" disabled>Buka WhatsApp</button></article>@endforeach</div></div><aside class="km-panel"><div class="km-panel-head"><div><h2>Pratinjau pesan</h2><p>Pesan akan dibuka di WhatsApp untuk dikirim manual</p></div></div><div class="km-document"><div class="km-document-mark">✉</div><h3>Pengingat pembayaran kos</h3><p>Halo, kami mengingatkan bahwa tagihan sewa kamar periode Desember 2026 telah tersedia. Silakan periksa rincian tagihan pada aplikasi KosManager. Terima kasih.</p><span class="km-badge warn">Pratinjau pesan</span></div><p class="km-muted" style="margin-top:12px">Pengiriman tidak otomatis. Admin tetap meninjau dan menekan tombol kirim di WhatsApp.</p></aside></section>
            @elseif($slug === 'pengaturan-kos')
                <section class="km-grid km-two"><div class="km-panel"><div class="km-panel-head"><div><h2>Identitas properti</h2><p>Informasi utama yang tampil kepada penyewa</p></div><span class="km-badge">Pratinjau</span></div><div class="km-form-grid"><div class="km-field"><label>NAMA KOS</label><input value="Kos Melati Indah" readonly></div><div class="km-field"><label>NAMA PENGELOLA</label><input value="Aditya Ramadhan" readonly></div><div class="km-field" style="grid-column:1/-1"><label>ALAMAT KOS</label><textarea readonly>Karanganyar, Jawa Tengah</textarea></div><div class="km-field"><label>NOMOR KONTAK</label><input value="Belum diatur" readonly></div><div class="km-field"><label>EMAIL KONTAK</label><input value="admin@kosmanager.test" readonly></div></div><button class="km-btn primary" style="margin-top:14px" disabled>Simpan pengaturan</button></div><aside class="km-panel"><div class="km-panel-head"><div><h2>Kartu identitas kos</h2><p>Pratinjau tampilan profil properti</p></div></div><div class="km-document" style="text-align:center;padding:28px"><div class="km-document-mark" style="margin:0 auto 12px">⌂</div><h3>Kos Melati Indah</h3><p>Hunian nyaman dan terkelola<br>Karanganyar · Jawa Tengah</p><span class="km-badge">Identitas contoh</span></div></aside></section>
            @elseif($slug === 'pengaturan-pembayaran')
                <section class="km-grid km-kpis">@foreach($halaman['statistik'] as $s)<article class="km-card km-kpi"><small>{{ $s[0] }}</small><strong>{{ $s[1] }}</strong><em>Konfigurasi simulasi</em></article>@endforeach</section>
                <section class="km-grid km-two"><div class="km-panel"><div class="km-panel-head"><div><h2>Saluran pembayaran</h2><p>Atur metode yang dapat digunakan penyewa</p></div></div>@foreach(['Transfer Bank','QRIS','Pembayaran Tunai'] as $i=>$m)<div class="km-setting"><div><b>{{ $m }}</b><small>{{ ['Rekening tujuan pengelola','Pembayaran digital menggunakan QRIS','Pembayaran langsung kepada pengelola'][$i] }}</small></div><span class="km-toggle"></span></div>@endforeach</div><aside class="km-panel"><div class="km-panel-head"><div><h2>Ketentuan pembayaran</h2><p>Informasi batas waktu pelunasan</p></div></div><div class="km-field"><label>BATAS PEMBAYARAN BULANAN</label><input value="Tanggal 5 setiap bulan" readonly></div><div class="km-field" style="margin-top:12px"><label>KONFIRMASI PEMBAYARAN</label><input value="Pemeriksaan manual oleh admin" readonly></div><p class="km-muted" style="margin-top:12px">Perubahan konfigurasi belum disimpan ke database.</p></aside></section>
            @elseif($slug === 'pengaturan-denda')
                <section class="km-grid km-two"><div class="km-panel"><div class="km-panel-head"><div><h2>Aturan perhitungan denda</h2><p>Konfigurasi simulasi keterlambatan pembayaran</p></div><span class="km-badge">Aktif · Simulasi</span></div><div class="km-setting"><div><b>Frekuensi perhitungan</b><small>Denda bertambah setiap hari setelah jatuh tempo</small></div><strong>Harian</strong></div><div class="km-setting"><div><b>Jenis denda</b><small>Nominal tetap atau persentase</small></div><strong>Nominal tetap</strong></div><div class="km-setting"><div><b>Masa tenggang</b><small>Hari sebelum denda mulai dihitung</small></div><strong>0 hari</strong></div><div class="km-field" style="margin-top:14px"><label>NOMINAL DENDA PER HARI</label><input value="Rp10.000" readonly></div><button class="km-btn primary" style="margin-top:14px" disabled>Simpan aturan</button></div><aside class="km-panel"><div class="km-panel-head"><div><h2>Contoh simulasi</h2><p>Ilustrasi denda setelah jatuh tempo</p></div></div><div class="km-document"><div class="km-muted">Pokok tagihan</div><h2 style="font-size:24px;margin:6px 0">Rp1.200.000</h2><div class="km-row"><span class="km-muted">Terlambat</span><b>3 hari</b></div><div class="km-row" style="margin-top:10px"><span class="km-muted">Denda harian</span><b>Rp10.000</b></div><div class="km-print-line"></div><div class="km-row"><b>Total denda</b><strong style="font-size:20px;color:#ae762a">Rp30.000</strong></div></div></aside></section>
            @elseif($slug === 'akun-admin')
                <section class="km-grid km-two"><div class="km-panel"><div class="km-panel-head"><div><h2>Profil administrator</h2><p>Identitas akun pengelola aplikasi</p></div><span class="km-badge">Administrator</span></div><div class="km-row" style="justify-content:flex-start;gap:14px;margin:10px 0 22px"><div class="km-icon" style="width:58px;height:58px;border-radius:50%;font-size:20px">AR</div><div><h3 style="margin:0 0 5px">Aditya Ramadhan</h3><span class="km-muted">admin@kosmanager.test</span></div></div><div class="km-field"><label>NAMA LENGKAP</label><input value="Aditya Ramadhan" readonly></div><div class="km-field" style="margin-top:12px"><label>ALAMAT EMAIL</label><input value="admin@kosmanager.test" readonly></div><button class="km-btn primary" style="margin-top:14px" disabled>Ubah profil</button></div><aside class="km-panel"><div class="km-panel-head"><div><h2>Keamanan akun</h2><p>Pengaturan akses dan keamanan</p></div></div><div class="km-setting"><div><b>Kata sandi</b><small>Terakhir diperbarui: data contoh</small></div><button class="km-btn" disabled>Ubah</button></div><div class="km-setting"><div><b>Status akun</b><small>Akun administrator aktif</small></div><span class="km-badge">Aktif</span></div><div class="km-setting"><div><b>Verifikasi tambahan</b><small>Belum dikonfigurasi</small></div><span class="km-badge warn">Belum aktif</span></div></aside></section>
            @elseif($slug === 'riwayat-aktivitas')
                <section class="km-grid km-kpis">@foreach($halaman['statistik'] as $s)<article class="km-card km-kpi"><small>{{ $s[0] }}</small><strong>{{ $s[1] }}</strong><em>Log aktivitas contoh</em></article>@endforeach</section>
                <section class="km-panel"><div class="km-panel-head"><div><h2>Jejak aktivitas sistem</h2><p>Urutan aktivitas pengguna pada aplikasi</p></div><span class="km-badge blue">Audit log</span></div><div class="km-timeline">@foreach($halaman['baris'] as $r)<div class="km-timeline-item"><span class="km-dot"></span><div><div class="km-row"><h3>{{ $r[2] }}</h3><span class="km-muted">{{ $r[0] }}</span></div><p>{{ $r[1] }} · {{ $r[3] }} · {{ $r[4] }}</p></div></div>@endforeach</div></section>
            @else
                <section class="km-grid km-kpis">@foreach($halaman['statistik'] as $s)<article class="km-card km-kpi"><small>{{ $s[0] }}</small><strong>{{ $s[1] }}</strong><em>Data pratinjau</em></article>@endforeach</section>
                <section class="km-panel"><div class="km-panel-head"><div><h2>{{ $halaman['judul'] }}</h2><p>Ringkasan informasi modul</p></div></div><div class="km-table-wrap"><table class="km-table"><thead><tr>@foreach($halaman['kolom'] as $c)@if($c !== '')<th>{{ strtoupper($c) }}</th>@endif @endforeach</tr></thead><tbody>@foreach($halaman['baris'] as $r)<tr>@foreach($r as $v)@if($v !== '')<td>{{ $v }}</td>@endif @endforeach</tr>@endforeach</tbody></table></div></section>
            @endif
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
    const exportButton=document.getElementById('kmExport');
    if(exportButton){
        const columns=@json($halaman['kolom']);
        const rows=@json($halaman['baris']);
        const quote=value=>'"'+String(value ?? '').replace(/"/g,'""')+'"';
        exportButton.addEventListener('click',()=>{
            const csv=[columns.map(quote).join(';'),...rows.map(row=>row.map(quote).join(';'))].join('\r\n');
            const blob=new Blob(['\uFEFF'+csv],{type:'text/csv;charset=utf-8;'});
            const url=URL.createObjectURL(blob);
            const link=document.createElement('a');
            link.href=url;
            link.download='kosmanager-'+location.pathname.split('/').pop()+'-'+new Date().toISOString().slice(0,10)+'.csv';
            document.body.appendChild(link);link.click();link.remove();URL.revokeObjectURL(url);
        });
    }
    const menuButton=document.getElementById('mobileMenu'),sidebar=document.getElementById('adminSidebar'),overlay=document.getElementById('sidebarOverlay');
    if(menuButton&&sidebar)menuButton.addEventListener('click',()=>sidebar.classList.toggle('open'));
    if(overlay&&sidebar)overlay.addEventListener('click',()=>sidebar.classList.remove('open'));
    document.querySelectorAll('.km-wa').forEach(button=>{
        const phone=(button.dataset.phone||'').replace(/\D/g,'');
        const valid=/^(62|0)8[1-9][0-9]{7,11}$/.test(phone);
        button.disabled=!valid;
        if(valid)button.addEventListener('click',()=>{
            const normalized=phone.startsWith('0')?'62'+phone.slice(1):phone;
            const message=`Halo ${button.dataset.name}, kami mengingatkan tagihan sewa kos periode Desember 2026. Silakan periksa rincian tagihan. Terima kasih.`;
            window.open('https://wa.me/'+normalized+'?text='+encodeURIComponent(message),'_blank','noopener');
        });
    });
});
</script>
@endpush