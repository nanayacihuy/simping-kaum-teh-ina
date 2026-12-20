<?php

/*
 | Data bawaan situs. Dipakai sebagai cadangan bila kolom di tabel `settings`
 | (Editor → Pengaturan Web) masih kosong. Data dari database selalu diutamakan.
 */
return [
    // Tautan resmi lokasi usaha di Google Maps (tombol "Buka di Google Maps" & tautan alamat di footer).
    'maps_url' => 'https://maps.app.goo.gl/H4W6UMwSWx4FZy1s8',

    // Kata kunci untuk peta tertanam (embed) — mengacu pada lokasi di Google Maps.
    'maps_query' => 'Simping Kaum Teh Ina (Oleh-Oleh Purwakarta), Jalan Kusuma Atmaja No.21, Cipaisan, Purwakarta, Jawa Barat 41113',

    'address' => 'Jalan Kusuma Atmaja No.21, Cipaisan, Kec. Purwakarta, Kabupaten Purwakarta, Jawa Barat 41113',
    // Kontak resmi
    'phone' => '0812-8471-6441',          // tampilan
    'whatsapp' => '6281284716441',        // format internasional untuk wa.me
    'whatsapp_message' => 'Halo Admin Simping Kaum Teh Ina, saya ingin bertanya seputar produk simping.',
    'instagram' => 'https://www.instagram.com/simping.teh.ina/',
    'instagram_handle' => '@simping.teh.ina',
];
