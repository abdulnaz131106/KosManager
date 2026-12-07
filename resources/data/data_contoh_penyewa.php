<?php

return array (
  'penyewa' =>
  array (
    'nama' => 'Penyewa Contoh',
    'inisial' => 'PC',
    'email' => 'penyewa@example.com',
    'telepon' => '080000000000',
  ),
  'kos' =>
  array (
    'nama' => 'Kos Contoh',
    'alamat' => 'Alamat Contoh, Indonesia',
    'telepon' => '080000000000',
  ),
  'kamar' =>
  array (
    'nomor' => 'A1',
    'tipe' => 'Kamar Utama',
    'status' => 'Aktif',
    'harga' => 'Rp1.500.000',
    'luas' => '3 × 3 meter',
    'fasilitas' =>
    array (
      0 => 'WiFi',
      1 => 'AC',
      2 => 'Kamar Mandi Dalam',
      3 => 'Meja Belajar',
      4 => 'Lemari',
    ),
    'gambar' => NULL,
  ),
  'sewa' =>
  array (
    'tanggal_mulai' => '01 Januari 2026',
    'tanggal_selesai' => '31 Desember 2026',
    'jenis' => 'Tahunan',
    'status' => 'Aktif',
    'durasi' => '12 bulan',
  ),
  'tagihan' =>
  array (
    'nomor' => 'INV-KM-2026-012',
    'periode' => 'Desember 2026',
    'jumlah' => 'Rp1.500.000',
    'jatuh_tempo' => '10 Desember 2026',
    'status' => 'Belum Dibayar',
    'metode' => 'Transfer Bank',
  ),
  'pembayaran_terakhir' =>
  array (
    'nomor' => 'TRX-KM-2026-011',
    'jumlah' => 'Rp1.500.000',
    'tanggal' => '10 November 2026',
    'metode' => 'Transfer Bank',
    'status' => 'Terverifikasi',
  ),
  'pengingat' =>
  array (
    0 =>
    array (
      'ikon' => '!',
      'judul' => 'Tagihan Desember belum dibayar',
      'keterangan' => 'Segera selesaikan pembayaran sebelum 10 Desember 2026.',
      'warna' => 'emas',
    ),
    1 =>
    array (
      'ikon' => '▣',
      'judul' => 'Surat perjanjian tersedia',
      'keterangan' => 'Periksa kembali informasi perjanjian sewa kamar Anda.',
      'warna' => 'biru',
    ),
  ),
  'riwayat' =>
  array (
    0 =>
    array (
      'periode' => 'November 2026',
      'tanggal' => '10 November 2026',
      'jumlah' => 'Rp1.500.000',
      'metode' => 'Transfer Bank',
      'status' => 'Terverifikasi',
    ),
    1 =>
    array (
      'periode' => 'Oktober 2026',
      'tanggal' => '10 Oktober 2026',
      'jumlah' => 'Rp1.500.000',
      'metode' => 'Transfer Bank',
      'status' => 'Terverifikasi',
    ),
    2 =>
    array (
      'periode' => 'September 2026',
      'tanggal' => '10 September 2026',
      'jumlah' => 'Rp1.500.000',
      'metode' => 'Transfer Bank',
      'status' => 'Terverifikasi',
    ),
  ),
);
