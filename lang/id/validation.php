<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'url' => ':attribute harus berupa URL yang valid.',
    'unique' => ':attribute sudah digunakan.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'in' => ':attribute yang dipilih tidak valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'numeric' => ':attribute harus berupa angka.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat: :values.',
    'alpha_dash' => ':attribute hanya boleh berisi huruf, angka, strip, dan garis bawah.',
    'max' => [
        'numeric' => ':attribute tidak boleh lebih dari :max.',
        'file' => ':attribute tidak boleh lebih dari :max KB.',
        'string' => ':attribute tidak boleh lebih dari :max karakter.',
    ],
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'file' => ':attribute minimal :min KB.',
        'string' => ':attribute minimal :min karakter.',
    ],
    'attributes' => [
        'name' => 'Nama', 'username' => 'Username', 'email' => 'Email', 'password' => 'Kata sandi',
        'role' => 'Role', 'login' => 'Email / Username', 'phone' => 'Nomor telepon', 'subject' => 'Perihal',
        'message' => 'Pesan', 'price' => 'Harga', 'description' => 'Deskripsi', 'title' => 'Judul',
        'category_id' => 'Kategori', 'excerpt' => 'Ringkasan', 'body' => 'Isi', 'image' => 'Foto',
        'photo' => 'Foto', 'logo' => 'Logo', 'company_name' => 'Nama usaha',
    ],
];
