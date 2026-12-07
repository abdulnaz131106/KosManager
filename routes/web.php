<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'publik.beranda.index')
    ->name('publik.beranda');

$buatModul = static fn ($judul, $kategori, $deskripsi, $fitur) => [
    'judul' => $judul,
    'kategori' => $kategori,
    'deskripsi' => $deskripsi,
    'fitur' => $fitur,
];

$menuAdmin = [
    [
        'judul' => 'RUANG KERJA',
        'items' => [
            ['Dashboard', 'grid', null],
            ['Data Kamar', 'door', 'data-kamar'],
            ['Fasilitas', 'spark', 'fasilitas'],
            ['Kalender Kamar', 'calendar', 'kalender-kamar'],
            ['Data Penyewa', 'users', 'data-penyewa'],
            ['Pengajuan Sewa', 'clipboard', 'pengajuan-sewa'],
            ['Data Penyewaan', 'contract', 'data-penyewaan'],
            ['Perpanjangan Sewa', 'clock', 'perpanjangan-sewa'],
        ],
    ],
    [
        'judul' => 'KEUANGAN',
        'items' => [
            ['Tagihan', 'receipt', 'tagihan'],
            ['Pembayaran', 'wallet', 'pembayaran'],
            ['Riwayat Transaksi', 'history', 'riwayat-transaksi'],
            ['Nota dan Kuitansi', 'file', 'nota-kuitansi'],
            ['Laporan Keuangan', 'chart', 'laporan-keuangan'],
        ],
    ],
    [
        'judul' => 'LAYANAN',
        'items' => [
            ['Laporan Kerusakan', 'alert', 'laporan-kerusakan'],
            ['Surat Perjanjian', 'contract', 'surat-perjanjian'],
            ['Pengingat WhatsApp', 'message', 'pengingat-whatsapp'],
        ],
    ],
    [
        'judul' => 'PENGATURAN',
        'items' => [
            ['Pengaturan Kos', 'spark', 'pengaturan-kos'],
            ['Pengaturan Pembayaran', 'wallet', 'pengaturan-pembayaran'],
            ['Pengaturan Denda', 'receipt', 'pengaturan-denda'],
            ['Akun Admin', 'users', 'akun-admin'],
        ],
    ],
    [
        'judul' => 'SISTEM',
        'items' => [
            ['Riwayat Aktivitas', 'history', 'riwayat-aktivitas'],
        ],
    ],
];

$adminModules = [
    'data-kamar' => $buatModul('Data Kamar', 'Ruang Kerja', 'Kelola informasi kamar, nomor kamar, harga sewa, kapasitas, dan status ketersediaan.', ['Daftar seluruh kamar', 'Informasi harga dan kapasitas', 'Status kamar tersedia, terisi, atau perawatan', 'Detail fasilitas setiap kamar']),
    'fasilitas' => $buatModul('Fasilitas', 'Ruang Kerja', 'Kelola fasilitas yang tersedia di kos dan fasilitas yang dimiliki setiap kamar.', ['Daftar fasilitas kos', 'Kategori fasilitas', 'Keterangan fasilitas', 'Hubungan fasilitas dengan kamar']),
    'kalender-kamar' => $buatModul('Kalender Kamar', 'Ruang Kerja', 'Pantau jadwal hunian, masa sewa, jadwal keluar, dan kesiapan kamar.', ['Kalender ketersediaan kamar', 'Jadwal mulai dan selesai sewa', 'Jadwal pembersihan dan perawatan', 'Pemeriksaan benturan jadwal penyewaan']),
    'data-penyewa' => $buatModul('Data Penyewa', 'Ruang Kerja', 'Kelola identitas dan informasi penghuni kos yang terdaftar.', ['Identitas penyewa', 'Kontak penyewa', 'Informasi kamar yang ditempati', 'Status penyewa']),
    'pengajuan-sewa' => $buatModul('Pengajuan Sewa', 'Ruang Kerja', 'Pantau permohonan calon penyewa sebelum dibuat menjadi penyewaan aktif.', ['Daftar pengajuan masuk', 'Pemeriksaan data calon penyewa', 'Status proses pengajuan', 'Persetujuan atau penolakan pengajuan']),
    'data-penyewaan' => $buatModul('Data Penyewaan', 'Ruang Kerja', 'Kelola kontrak penyewaan kamar dan periode sewa penyewa.', ['Daftar penyewaan', 'Periode mulai dan selesai sewa', 'Jenis sewa bulanan atau tahunan', 'Status penyewaan']),
    'perpanjangan-sewa' => $buatModul('Perpanjangan Sewa', 'Ruang Kerja', 'Pantau permohonan perpanjangan dan perubahan periode penyewaan.', ['Daftar permohonan perpanjangan', 'Periode sewa sebelumnya', 'Periode sewa yang diajukan', 'Status persetujuan']),
    'tagihan' => $buatModul('Tagihan', 'Keuangan', 'Pantau tagihan sewa, tanggal jatuh tempo, pembayaran sebagian, dan sisa kewajiban.', ['Daftar tagihan penyewa', 'Nominal pokok tagihan', 'Tanggal jatuh tempo', 'Denda keterlambatan dan sisa tagihan']),
    'pembayaran' => $buatModul('Pembayaran', 'Keuangan', 'Kelola pencatatan pembayaran dan pemeriksaan bukti pembayaran penyewa.', ['Daftar pembayaran masuk', 'Metode pembayaran', 'Bukti pembayaran', 'Status pemeriksaan pembayaran']),
    'riwayat-transaksi' => $buatModul('Riwayat Transaksi', 'Keuangan', 'Telusuri catatan transaksi keuangan berdasarkan tanggal dan jenis transaksi.', ['Riwayat pembayaran', 'Riwayat pengeluaran', 'Filter periode transaksi', 'Rincian transaksi']),
    'nota-kuitansi' => $buatModul('Nota dan Kuitansi', 'Keuangan', 'Kelola dokumen bukti tagihan dan pembayaran penyewa.', ['Daftar nota tagihan', 'Daftar kuitansi pembayaran', 'Detail transaksi terkait', 'Dokumen bukti pembayaran']),
    'laporan-keuangan' => $buatModul('Laporan Keuangan', 'Keuangan', 'Pantau ringkasan pendapatan, pengeluaran, tunggakan, dan kondisi keuangan kos.', ['Ringkasan pendapatan', 'Rekap pengeluaran', 'Rekap tagihan dan tunggakan', 'Laporan berdasarkan periode']),
    'laporan-kerusakan' => $buatModul('Laporan Kerusakan', 'Layanan', 'Pantau laporan kerusakan fasilitas atau kamar yang disampaikan penyewa.', ['Daftar laporan kerusakan', 'Foto dan deskripsi kerusakan', 'Status penanganan', 'Catatan tindak lanjut']),
    'surat-perjanjian' => $buatModul('Surat Perjanjian', 'Layanan', 'Kelola dokumen perjanjian penyewaan antara pemilik kos dan penyewa.', ['Daftar surat perjanjian', 'Identitas pihak terkait', 'Periode dan ketentuan sewa', 'Status dokumen perjanjian']),
    'pengingat-whatsapp' => $buatModul('Pengingat WhatsApp', 'Layanan', 'Siapkan pengelolaan pengingat tagihan dan informasi penting kepada penyewa.', ['Daftar pengingat', 'Jadwal pengingat jatuh tempo', 'Templat pesan', 'Status pengiriman pesan']),
    'pengaturan-kos' => $buatModul('Pengaturan Kos', 'Pengaturan', 'Atur identitas kos dan informasi yang ditampilkan pada aplikasi.', ['Nama dan identitas kos', 'Alamat dan informasi kontak', 'Logo kos', 'Informasi umum kos']),
    'pengaturan-pembayaran' => $buatModul('Pengaturan Pembayaran', 'Pengaturan', 'Atur metode dan informasi pembayaran yang digunakan oleh penyewa.', ['Metode pembayaran', 'Informasi rekening tujuan', 'Informasi QRIS', 'Petunjuk pembayaran']),
    'pengaturan-denda' => $buatModul('Pengaturan Denda', 'Pengaturan', 'Atur ketentuan denda keterlambatan pembayaran sesuai kebijakan kos.', ['Jenis perhitungan denda', 'Nominal atau persentase denda', 'Aturan mulai perhitungan', 'Ketentuan denda harian']),
    'akun-admin' => $buatModul('Akun Admin', 'Pengaturan', 'Kelola informasi akun pengelola aplikasi KosManager.', ['Informasi akun pengelola', 'Nama dan alamat surel', 'Pengaturan keamanan akun', 'Pengaturan kata sandi']),
    'riwayat-aktivitas' => $buatModul('Riwayat Aktivitas', 'Sistem', 'Pantau catatan aktivitas pengelolaan aplikasi untuk kebutuhan penelusuran.', ['Catatan aktivitas pengguna', 'Waktu aktivitas', 'Jenis aktivitas', 'Informasi perubahan data']),
];


// Dashboard dan seluruh halaman admin berada di bawah /admin/dashboard.
Route::view('/admin/dashboard', 'admin.dashboard.index')
    ->name('admin.dashboard');

// Halaman khusus tetap memakai nama rute lama agar tautan internal lain tetap kompatibel,
// tetapi alamat publiknya sekarang seragam di bawah /admin/dashboard/.
Route::view('/admin/dashboard/data-kamar', 'admin.dashboard.kamar')
    ->name('admin.dashboard.kamar');
Route::view('/admin/dashboard/fasilitas', 'admin.dashboard.fasilitas')
    ->name('admin.dashboard.fasilitas');
Route::view('/admin/dashboard/kalender-kamar', 'admin.dashboard.kalender')
    ->name('admin.dashboard.kalender');
Route::view('/admin/dashboard/data-penyewa', 'admin.dashboard.penyewa')
    ->name('admin.dashboard.penyewa');
Route::view('/admin/dashboard/pengajuan-sewa', 'admin.dashboard.pengajuan-sewa')
    ->name('admin.dashboard.pengajuan-sewa');
Route::view('/admin/dashboard/data-penyewaan', 'admin.dashboard.penyewaan')
    ->name('admin.dashboard.penyewaan');
Route::view('/admin/dashboard/perpanjangan-sewa', 'admin.dashboard.perpanjangan-sewa')
    ->name('admin.dashboard.perpanjangan-sewa');

// Modul lain memakai satu rute dinamis dengan slug yang divalidasi.
Route::get('/admin/dashboard/{slug}', function (string $slug) use ($adminModules, $menuAdmin) {
    abort_unless(isset($adminModules[$slug]), 404);

    return view('admin.modul.index', [
        'modul' => $adminModules[$slug],
        'menuAdmin' => $menuAdmin,
    ]);
})->whereIn('slug', array_keys($adminModules))->name('admin.dashboard.modul');

// Alamat lama diarahkan ke alamat baru agar bookmark lama tetap berfungsi.
Route::redirect('/admin/modul/{slug}', '/admin/dashboard/{slug}', 302)
    ->whereIn('slug', array_keys($adminModules));

$menuPenyewa = [
    ['Dasbor', 'â–¦', null],
    ['Kamar Saya', 'âŒ‚', 'kamar-saya'],
    ['Masa Sewa', 'â—·', 'masa-sewa'],
    ['Tagihan', 'â–¤', 'tagihan'],
    ['Pembayaran', 'â†—', 'pembayaran'],
    ['Riwayat Pembayaran', 'â†»', 'riwayat-pembayaran'],
    ['Nota dan Kuitansi', 'â–§', 'nota-kuitansi'],
    ['Perpanjangan Sewa', 'âŸ³', 'perpanjangan-sewa'],
    ['Laporan Kerusakan', 'âš’', 'laporan-kerusakan'],
    ['Surat Perjanjian', 'â–£', 'surat-perjanjian'],
    ['Profil Saya', 'â—‰', 'profil-saya'],
    ['Pengaturan PIN', 'âš™', 'pengaturan-pin'],
];

$penyewaModules = [
    'kamar-saya' => $buatModul('Kamar Saya', 'Informasi Hunian', 'Lihat informasi kamar yang sedang ditempati beserta fasilitasnya.', ['Nomor dan tipe kamar', 'Informasi fasilitas kamar', 'Informasi kos', 'Status hunian']),
    'masa-sewa' => $buatModul('Masa Sewa', 'Informasi Hunian', 'Pantau periode sewa dan informasi masa berlaku penyewaan.', ['Tanggal mulai sewa', 'Tanggal selesai sewa', 'Jenis periode sewa', 'Informasi sisa masa sewa']),
    'tagihan' => $buatModul('Tagihan', 'Keuangan', 'Lihat kewajiban pembayaran sewa dan informasi jatuh tempo.', ['Daftar tagihan', 'Nominal tagihan', 'Tanggal jatuh tempo', 'Status pembayaran dan denda']),
    'pembayaran' => $buatModul('Pembayaran', 'Keuangan', 'Lihat petunjuk dan informasi pembayaran tagihan kos.', ['Rincian tagihan yang dibayar', 'Metode pembayaran tersedia', 'Informasi rekening atau QRIS', 'Petunjuk pengiriman bukti pembayaran']),
    'riwayat-pembayaran' => $buatModul('Riwayat Pembayaran', 'Keuangan', 'Telusuri catatan pembayaran yang pernah dilakukan.', ['Daftar pembayaran', 'Tanggal pembayaran', 'Nominal pembayaran', 'Status pemeriksaan pembayaran']),
    'nota-kuitansi' => $buatModul('Nota dan Kuitansi', 'Dokumen', 'Lihat dokumen tagihan dan bukti pembayaran yang berkaitan dengan akun Anda.', ['Daftar nota tagihan', 'Daftar kuitansi pembayaran', 'Rincian dokumen', 'Informasi transaksi']),
    'perpanjangan-sewa' => $buatModul('Perpanjangan Sewa', 'Layanan', 'Ajukan atau pantau proses perpanjangan masa sewa kamar.', ['Informasi masa sewa saat ini', 'Informasi pengajuan perpanjangan', 'Periode perpanjangan', 'Status permohonan']),
    'laporan-kerusakan' => $buatModul('Laporan Kerusakan', 'Layanan', 'Sampaikan informasi kerusakan kamar atau fasilitas kepada pengelola.', ['Jenis kerusakan', 'Deskripsi kejadian', 'Lampiran foto', 'Status penanganan laporan']),
    'surat-perjanjian' => $buatModul('Surat Perjanjian', 'Dokumen', 'Lihat informasi dan dokumen perjanjian penyewaan kamar.', ['Informasi pihak penyewa dan pengelola', 'Periode perjanjian', 'Ketentuan penyewaan', 'Status dokumen']),
    'profil-saya' => $buatModul('Profil Saya', 'Akun', 'Lihat dan kelola informasi profil akun penyewa.', ['Nama lengkap', 'Informasi kontak', 'Informasi akun', 'Data identitas penyewa']),
    'pengaturan-pin' => $buatModul('Pengaturan PIN', 'Akun', 'Kelola pengaturan PIN keamanan akun penyewa.', ['Informasi keamanan akun', 'Pengaturan PIN', 'Konfirmasi perubahan PIN', 'Panduan menjaga keamanan akun']),
];

Route::get('/penyewa/dashboard', function () use ($menuPenyewa) {
    return view('penyewa.dashboard.index', [
        'menuPenyewa' => $menuPenyewa,
    ]);
})->name('penyewa.dashboard');

Route::get('/penyewa/modul/{slug}', function (string $slug) use ($penyewaModules, $menuPenyewa) {
    abort_unless(isset($penyewaModules[$slug]), 404);

    return view('penyewa.modul.index', [
        'modul' => $penyewaModules[$slug],
        'menuPenyewa' => $menuPenyewa,
    ]);
})->whereIn('slug', array_keys($penyewaModules))->name('penyewa.modul');
