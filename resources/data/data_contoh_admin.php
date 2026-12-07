<?php

return array (
  'identitas' =>
  array (
    'nama_kos' => 'Kos Contoh',
    'pengelola' => 'Admin Demonstrasi',
    'jabatan' => 'Pengelola Kos',
    'inisial' => 'AD',
  ),
  'statistik_kamar' =>
  array (
    0 =>
    array (
      'judul' => 'Total Kamar',
      'nilai' => 48,
      'keterangan' => 'Seluruh kamar terdaftar',
      'ikon' => 'door',
      'warna' => 'hijau',
    ),
    1 =>
    array (
      'judul' => 'Kamar Terisi',
      'nilai' => 36,
      'keterangan' => '75% tingkat hunian',
      'ikon' => 'users',
      'warna' => 'biru',
    ),
    2 =>
    array (
      'judul' => 'Kamar Kosong',
      'nilai' => 6,
      'keterangan' => 'Siap menerima penyewa',
      'ikon' => 'key',
      'warna' => 'emas',
    ),
    3 =>
    array (
      'judul' => 'Dalam Perawatan',
      'nilai' => 2,
      'keterangan' => 'Perlu tindak lanjut',
      'ikon' => 'tools',
      'warna' => 'merah',
    ),
    4 =>
    array (
      'judul' => 'Penyewa Aktif',
      'nilai' => 36,
      'keterangan' => '1 penyewa per kamar',
      'ikon' => 'user',
      'warna' => 'ungu',
    ),
    5 =>
    array (
      'judul' => 'Pengajuan Menunggu',
      'nilai' => 4,
      'keterangan' => 'Menunggu pemeriksaan',
      'ikon' => 'clipboard',
      'warna' => 'jingga',
    ),
  ),
  'keuangan' =>
  array (
    0 =>
    array (
      'judul' => 'Pendapatan Hari Ini',
      'nilai' => 'Rp1.500.000',
      'keterangan' => 'Diterima & diverifikasi hari ini',
      'ikon' => 'wallet',
      'warna' => 'hijau',
    ),
    1 =>
    array (
      'judul' => 'Pendapatan Bulan Ini',
      'nilai' => 'Rp6.000.000',
      'keterangan' => 'Desember 2026',
      'ikon' => 'chart',
      'warna' => 'biru',
    ),
    2 =>
    array (
      'judul' => 'Tagihan Belum Lunas',
      'nilai' => 'Rp8.500.000',
      'keterangan' => '6 tagihan, termasuk bayar sebagian',
      'ikon' => 'receipt',
      'warna' => 'emas',
    ),
    3 =>
    array (
      'judul' => 'Total Tunggakan',
      'nilai' => 'Rp3.000.000',
      'keterangan' => '2 tagihan telah jatuh tempo',
      'ikon' => 'alert',
      'warna' => 'merah',
    ),
    4 =>
    array (
      'judul' => 'Denda Diterima',
      'nilai' => 'Rp50.000',
      'keterangan' => 'Termasuk pendapatan bulan ini',
      'ikon' => 'clock',
      'warna' => 'ungu',
    ),
  ),
  'grafik' =>
  array (
    'total' => 'Rp22.500.000',
    'periode_awal' => '8 Nov',
    'periode_akhir' => '7 Des',
    'periode' =>
    array (
      '7hari' =>
      array (
        'label' =>
        array (
          0 => '1 Des',
          1 => '2 Des',
          2 => '3 Des',
          3 => '4 Des',
          4 => '5 Des',
          5 => '6 Des',
          6 => '7 Des',
        ),
        'nilai' =>
        array (
          0 => 500000,
          1 => 750000,
          2 => 600000,
          3 => 1200000,
          4 => 900000,
          5 => 1100000,
          6 => 1500000,
        ),
        'total' => 'Rp6.550.000',
      ),
      '30hari' =>
      array (
        'label' =>
        array (
          0 => '8 Nov',
          1 => '13 Nov',
          2 => '18 Nov',
          3 => '23 Nov',
          4 => '28 Nov',
          5 => '3 Des',
          6 => '7 Des',
        ),
        'nilai' =>
        array (
          0 => 450000,
          1 => 700000,
          2 => 1100000,
          3 => 800000,
          4 => 1400000,
          5 => 1000000,
          6 => 1500000,
        ),
        'total' => 'Rp22.500.000',
      ),
      '12bulan' =>
      array (
        'label' =>
        array (
          0 => 'Jan',
          1 => 'Mar',
          2 => 'Mei',
          3 => 'Jul',
          4 => 'Sep',
          5 => 'Nov',
          6 => 'Des',
        ),
        'nilai' =>
        array (
          0 => 9000000,
          1 => 12000000,
          2 => 10500000,
          3 => 15000000,
          4 => 17000000,
          5 => 19000000,
          6 => 22500000,
        ),
        'total' => 'Rp105.000.000',
      ),
    ),
  ),
  'komposisi_kamar' =>
  array (
    'total' => 48,
    'terisi' => 36,
    'kosong' => 6,
    'dipesan' => 4,
    'perawatan' => 2,
  ),
  'pengajuan' =>
  array (
    0 =>
    array (
      'kode' => 'KM-0018',
      'inisial' => 'PC',
      'nama' => 'Penyewa Contoh',
      'kamar' => 'D1',
      'jenis' => 'Bulanan',
      'tanggal' => '6 Des',
      'status' => 'Menunggu pemeriksaan',
    ),
    1 =>
    array (
      'kode' => 'KM-0017',
      'inisial' => 'PC',
      'nama' => 'Penyewa Contoh',
      'kamar' => 'D2',
      'jenis' => 'Tahunan',
      'tanggal' => '7 Des',
      'status' => 'Menunggu pemeriksaan',
    ),
    2 =>
    array (
      'kode' => 'KM-0016',
      'inisial' => 'PC',
      'nama' => 'Penyewa Contoh',
      'kamar' => 'D3',
      'jenis' => 'Bulanan',
      'tanggal' => '6 Des',
      'status' => 'Sedang diperiksa',
    ),
    3 =>
    array (
      'kode' => 'KM-0015',
      'inisial' => 'PC',
      'nama' => 'Penyewa Contoh',
      'kamar' => 'D4',
      'jenis' => 'Bulanan',
      'tanggal' => '7 Des',
      'status' => 'Menunggu pemeriksaan',
    ),
    4 =>
    array (
      'kode' => 'KM-0014',
      'inisial' => 'PC',
      'nama' => 'Penyewa Contoh',
      'kamar' => 'D5',
      'jenis' => 'Bulanan',
      'tanggal' => '7 Des',
      'status' => 'Menunggu pemeriksaan',
    ),
  ),
  'tagihan' =>
  array (
    0 =>
    array (
      'inisial' => 'PC',
      'nama' => 'Penyewa Contoh',
      'kamar' => 'B2',
      'keterangan' => 'Belum Dibayar',
      'jumlah' => 'Rp1.500.000',
      'tanggal' => '9 Des',
      'status' => 'Mendekati jatuh tempo',
    ),
    1 =>
    array (
      'inisial' => 'PC',
      'nama' => 'Penyewa Contoh',
      'kamar' => 'A3',
      'keterangan' => 'Dibayar sebagian',
      'jumlah' => 'Rp1.000.000',
      'tanggal' => '10 Des',
      'status' => 'Mendekati jatuh tempo',
    ),
    2 =>
    array (
      'inisial' => 'PC',
      'nama' => 'Penyewa Contoh',
      'kamar' => 'B5',
      'keterangan' => 'Belum Dibayar',
      'jumlah' => 'Rp1.750.000',
      'tanggal' => '4 Des',
      'status' => 'Sudah jatuh tempo',
    ),
    3 =>
    array (
      'inisial' => 'PC',
      'nama' => 'Penyewa Contoh',
      'kamar' => 'C4',
      'keterangan' => 'Belum Dibayar',
      'jumlah' => 'Rp1.250.000',
      'tanggal' => '2 Des',
      'status' => 'Sudah jatuh tempo',
    ),
  ),
  'pengingat' =>
  array (
    0 =>
    array (
      'ikon' => 'contract',
      'judul' => 'Kontrak segera berakhir',
      'keterangan' => '3 kontrak berakhir dalam 7 hari',
      'warna' => 'emas',
    ),
    1 =>
    array (
      'ikon' => 'receipt',
      'judul' => 'Tagihan telah jatuh tempo',
      'keterangan' => '2 tagihan · Rp3.000.000',
      'warna' => 'merah',
    ),
    2 =>
    array (
      'ikon' => 'clipboard',
      'judul' => 'Batas pemeriksaan 24 jam',
      'keterangan' => 'Pengajuan Nadia Putri perlu ditinjau',
      'warna' => 'biru',
    ),
    3 =>
    array (
      'ikon' => 'tools',
      'judul' => 'Kamar dalam perawatan',
      'keterangan' => 'Kamar D11 dan D12 belum siap huni',
      'warna' => 'jingga',
    ),
    4 =>
    array (
      'ikon' => 'alert',
      'judul' => 'Kerusakan belum ditangani',
      'keterangan' => 'AC kamar B5 membutuhkan pemeriksaan',
      'warna' => 'merah',
    ),
  ),
  'aktivitas' =>
  array (
    0 =>
    array (
      'ikon' => 'clipboard',
      'judul' => 'Pengajuan sewa masuk',
      'nama' => 'Penyewa Contoh',
      'status' => 'Menunggu',
      'waktu' => '07.21',
      'warna' => 'biru',
    ),
    1 =>
    array (
      'ikon' => 'wallet',
      'judul' => 'Pembayaran diverifikasi',
      'nama' => 'Penyewa Contoh',
      'status' => 'Terverifikasi',
      'waktu' => '06.58',
      'warna' => 'hijau',
    ),
    2 =>
    array (
      'ikon' => 'contract',
      'judul' => 'Pengajuan sewa disetujui',
      'nama' => 'Penyewa Contoh',
      'status' => 'Disetujui',
      'waktu' => '06.28',
      'warna' => 'hijau',
    ),
    3 =>
    array (
      'ikon' => 'user',
      'judul' => 'Penyewa baru terdaftar',
      'nama' => 'Penyewa Contoh',
      'status' => 'Aktif',
      'waktu' => '06.03',
      'warna' => 'ungu',
    ),
    4 =>
    array (
      'ikon' => 'receipt',
      'judul' => 'Tagihan bulanan dibuat',
      'nama' => 'Penyewa Contoh',
      'status' => 'Belum Dibayar',
      'waktu' => '05.33',
      'warna' => 'emas',
    ),
    5 =>
    array (
      'ikon' => 'contract',
      'judul' => 'Perpanjangan sewa disetujui',
      'nama' => 'Penyewa Contoh',
      'status' => 'Disetujui',
      'waktu' => '04.33',
      'warna' => 'hijau',
    ),
    6 =>
    array (
      'ikon' => 'tools',
      'judul' => 'Laporan kerusakan AC masuk',
      'nama' => 'Penyewa Contoh',
      'status' => 'Belum ditangani',
      'waktu' => '03.33',
      'warna' => 'merah',
    ),
  ),
);
