<?php

/*
|--------------------------------------------------------------------------
| Isi website Pondok Pesantren Tahfidz Taqribul Aqsho
|--------------------------------------------------------------------------
|
| Semua teks profil pesantren ada di sini supaya mudah diganti tanpa
| menyentuh tampilan. Nilai null akan tampil sebagai kotak "[menunggu
| data]" sampai pengurus memberikan datanya. Jangan mengisi angka,
| nama, atau nomor rekening dengan tebakan.
|
*/

return [

    'nama' => 'Pondok Pesantren Tahfidz Taqribul Aqsho',

    'nama_pendek' => 'Ponpes Tahfidz Taqribul Aqsho',

    'kota' => 'Kota Sukabumi',

    /*
    | Selama true, muncul pita "Rancangan usulan" di atas halaman.
    | Ubah ke false lewat .env setelah pengurus menyetujui isi website.
    */
    'draf' => (bool) env('PESANTREN_DRAF', true),

    'logo' => null, // contoh: 'gambar/logo.webp' di folder public

    'hero' => [
        'label' => 'Pondok Pesantren Tahfidz',
        'judul' => "Mendidik generasi penghafal Al-Qur'an",
        'deskripsi' => "Lembaga pendidikan Islam di Kota Sukabumi yang fokus pada hafalan Al-Qur'an dan pengajaran agama.",
        'sambutan' => null,
        'foto' => null,
    ],

    'angka' => [
        ['nilai' => null, 'label' => 'Santri putra', 'petunjuk' => 'jumlah'],
        ['nilai' => null, 'label' => 'Santri putri', 'petunjuk' => 'jumlah'],
        ['nilai' => null, 'label' => 'Alumni / lulusan', 'petunjuk' => 'jumlah'],
        ['nilai' => null, 'label' => 'Tahun berdiri', 'petunjuk' => 'tahun'],
    ],

    'program' => [
        ['judul' => "Tahfidz Al-Qur'an", 'isi' => null, 'petunjuk' => 'target hafalan, metode setoran, jadwal'],
        ['judul' => 'Pengajaran agama', 'isi' => null, 'petunjuk' => 'kitab atau pelajaran yang diajarkan'],
        ['judul' => null, 'isi' => null, 'petunjuk' => 'program lain bila ada'],
    ],

    'fasilitas' => [
        ['nama' => null, 'foto' => null, 'petunjuk' => 'asrama'],
        ['nama' => null, 'foto' => null, 'petunjuk' => 'masjid / aula'],
        ['nama' => null, 'foto' => null, 'petunjuk' => 'ruang belajar'],
        ['nama' => null, 'foto' => null, 'petunjuk' => 'fasilitas lain'],
    ],

    'jadwal' => [
        ['jam' => null, 'kegiatan' => null, 'petunjuk' => 'contoh: setoran hafalan'],
        ['jam' => null, 'kegiatan' => null, 'petunjuk' => "contoh: muraja'ah"],
        ['jam' => null, 'kegiatan' => null, 'petunjuk' => 'contoh: kajian'],
        ['jam' => null, 'kegiatan' => null, 'petunjuk' => 'kegiatan lain'],
    ],

    /*
    | Foto kegiatan untuk bagian galeri. Diunggah pengurus lewat panel.
    | Contoh satu baris: ['foto' => 'storage/profil/xxx.webp', 'keterangan' => 'Wisuda tahfidz 30 juz'],
    */
    'galeri' => [],

    'pengasuh' => [
        'nama' => null,
        'jabatan' => 'Pengasuh / Pimpinan Pondok',
        'profil' => null, // isi hanya bila beliau berkenan ditampilkan
        'foto' => null,
    ],

    /*
    | Sumber: bio Instagram @tahfidztaqribulaqsho, profil Facebook, dan
    | dkm.or.id (diperiksa Desember 2026). Kode pos 43142 untuk Kelurahan
    | Cikondang, Kecamatan Citamiang.
    */
    'kontak' => [
        'alamat' => 'Jl. Pelabuhan II No. 329, RT 01/02, Kel. Cikondang, Kec. Citamiang',
        'kode_pos' => '43142',
        'jam_layanan' => null,
        'whatsapp' => env('PESANTREN_WHATSAPP') ?: '6285720628280', // format 62812xxxx, tanpa + atau spasi
        'email' => null,
        'peta_embed' => env('PESANTREN_PETA_EMBED'), // URL "Sematkan peta" dari Google Maps
        'peta_tautan' => env('PESANTREN_PETA_TAUTAN') ?: 'https://maps.app.goo.gl/jxXRwXmr6DbBdoKV6', // URL "Bagikan" dari Google Maps
    ],

    'media_sosial' => [
        'instagram' => 'https://www.instagram.com/tahfidztaqribulaqsho/',
        'facebook' => 'https://www.facebook.com/tahfidztaqribulaqsho/',
        'youtube' => 'https://www.youtube.com/@ponpestaqribulaqsho',
        'whatsapp_saluran' => 'https://whatsapp.com/channel/0029VarwuZvF1YlJ9j1zBm3H',
    ],

    /*
    | Rekening dan QRIS resmi pesantren. Isi hanya dengan data dari
    | pengurus. Contoh satu baris:
    | ['bank' => 'BSI', 'nomor' => '1234567890', 'atas_nama' => 'Yayasan ...'],
    */
    'rekening' => [],

    'qris' => null, // contoh: 'gambar/qris.webp' di folder public

];
