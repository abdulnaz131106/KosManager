<?php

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

return $daftarKamar;