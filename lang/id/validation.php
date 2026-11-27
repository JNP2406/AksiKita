<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Pesan validasi bawaan Laravel dalam bahasa Indonesia.
    |
    */

    'accepted' => 'Kolom :attribute harus diterima.',
    'accepted_if' => 'Kolom :attribute harus diterima ketika :other bernilai :value.',
    'active_url' => 'Kolom :attribute harus berupa URL yang valid.',
    'after' => 'Kolom :attribute harus berupa tanggal setelah :date.',
    'after_or_equal' => 'Kolom :attribute harus berupa tanggal pada atau setelah :date.',
    'alpha' => 'Kolom :attribute hanya boleh berisi huruf.',
    'alpha_dash' => 'Kolom :attribute hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
    'alpha_num' => 'Kolom :attribute hanya boleh berisi huruf dan angka.',
    'any_of' => 'Kolom :attribute tidak valid.',
    'array' => 'Kolom :attribute harus berupa array.',
    'ascii' => 'Kolom :attribute hanya boleh berisi karakter dan simbol ASCII satu bita.',
    'before' => 'Kolom :attribute harus berupa tanggal sebelum :date.',
    'before_or_equal' => 'Kolom :attribute harus berupa tanggal pada atau sebelum :date.',

    'between' => [
        'array' => 'Kolom :attribute harus memiliki antara :min dan :max item.',
        'file' => 'Ukuran file :attribute harus antara :min dan :max kilobita.',
        'numeric' => 'Nilai :attribute harus antara :min dan :max.',
        'string' => 'Kolom :attribute harus memiliki antara :min dan :max karakter.',
    ],

    'boolean' => 'Kolom :attribute harus bernilai benar atau salah.',
    'can' => 'Kolom :attribute berisi nilai yang tidak diizinkan.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'contains' => 'Kolom :attribute tidak memiliki nilai yang diwajibkan.',
    'current_password' => 'Password yang dimasukkan salah.',
    'date' => 'Kolom :attribute harus berupa tanggal yang valid.',
    'date_equals' => 'Kolom :attribute harus berupa tanggal yang sama dengan :date.',
    'date_format' => 'Kolom :attribute harus sesuai dengan format :format.',
    'decimal' => 'Kolom :attribute harus memiliki :decimal angka desimal.',
    'declined' => 'Kolom :attribute harus ditolak.',
    'declined_if' => 'Kolom :attribute harus ditolak ketika :other bernilai :value.',
    'different' => 'Kolom :attribute dan :other harus berbeda.',
    'digits' => 'Kolom :attribute harus terdiri dari :digits digit.',
    'digits_between' => 'Kolom :attribute harus terdiri dari :min sampai :max digit.',
    'dimensions' => 'Dimensi gambar :attribute tidak valid.',
    'distinct' => 'Kolom :attribute memiliki nilai duplikat.',
    'doesnt_contain' => 'Kolom :attribute tidak boleh berisi salah satu nilai berikut: :values.',
    'doesnt_end_with' => 'Kolom :attribute tidak boleh diakhiri dengan salah satu nilai berikut: :values.',
    'doesnt_start_with' => 'Kolom :attribute tidak boleh diawali dengan salah satu nilai berikut: :values.',
    'email' => 'Kolom :attribute harus berupa alamat email yang valid.',
    'encoding' => 'Kolom :attribute harus menggunakan pengodean :encoding.',
    'ends_with' => 'Kolom :attribute harus diakhiri dengan salah satu nilai berikut: :values.',
    'enum' => 'Nilai :attribute yang dipilih tidak valid.',
    'exists' => 'Nilai :attribute yang dipilih tidak valid.',
    'extensions' => 'File :attribute harus memiliki salah satu ekstensi berikut: :values.',
    'file' => 'Kolom :attribute harus berupa file.',
    'filled' => 'Kolom :attribute harus memiliki nilai.',

    'gt' => [
        'array' => 'Kolom :attribute harus memiliki lebih dari :value item.',
        'file' => 'Ukuran file :attribute harus lebih dari :value kilobita.',
        'numeric' => 'Nilai :attribute harus lebih besar dari :value.',
        'string' => 'Kolom :attribute harus memiliki lebih dari :value karakter.',
    ],

    'gte' => [
        'array' => 'Kolom :attribute harus memiliki minimal :value item.',
        'file' => 'Ukuran file :attribute harus minimal :value kilobita.',
        'numeric' => 'Nilai :attribute harus lebih besar dari atau sama dengan :value.',
        'string' => 'Kolom :attribute harus memiliki minimal :value karakter.',
    ],

    'hex_color' => 'Kolom :attribute harus berupa kode warna heksadesimal yang valid.',
    'image' => 'Kolom :attribute harus berupa gambar.',
    'in' => 'Nilai :attribute yang dipilih tidak valid.',
    'in_array' => 'Nilai :attribute harus terdapat dalam :other.',
    'in_array_keys' => 'Kolom :attribute harus berisi minimal satu kunci berikut: :values.',
    'integer' => 'Kolom :attribute harus berupa bilangan bulat.',
    'ip' => 'Kolom :attribute harus berupa alamat IP yang valid.',
    'ipv4' => 'Kolom :attribute harus berupa alamat IPv4 yang valid.',
    'ipv6' => 'Kolom :attribute harus berupa alamat IPv6 yang valid.',
    'json' => 'Kolom :attribute harus berupa string JSON yang valid.',
    'list' => 'Kolom :attribute harus berupa daftar.',
    'lowercase' => 'Kolom :attribute harus menggunakan huruf kecil.',

    'lt' => [
        'array' => 'Kolom :attribute harus memiliki kurang dari :value item.',
        'file' => 'Ukuran file :attribute harus kurang dari :value kilobita.',
        'numeric' => 'Nilai :attribute harus kurang dari :value.',
        'string' => 'Kolom :attribute harus memiliki kurang dari :value karakter.',
    ],

    'lte' => [
        'array' => 'Kolom :attribute tidak boleh memiliki lebih dari :value item.',
        'file' => 'Ukuran file :attribute tidak boleh lebih dari :value kilobita.',
        'numeric' => 'Nilai :attribute harus kurang dari atau sama dengan :value.',
        'string' => 'Kolom :attribute tidak boleh memiliki lebih dari :value karakter.',
    ],

    'mac_address' => 'Kolom :attribute harus berupa alamat MAC yang valid.',

    'max' => [
        'array' => 'Kolom :attribute tidak boleh memiliki lebih dari :max item.',
        'file' => 'Ukuran file :attribute tidak boleh melebihi :max kilobita.',
        'numeric' => 'Nilai :attribute tidak boleh lebih besar dari :max.',
        'string' => 'Kolom :attribute tidak boleh lebih dari :max karakter.',
    ],

    'max_digits' => 'Kolom :attribute tidak boleh memiliki lebih dari :max digit.',
    'mimes' => 'File :attribute harus memiliki tipe: :values.',
    'mimetypes' => 'File :attribute harus memiliki tipe: :values.',

    'min' => [
        'array' => 'Kolom :attribute harus memiliki minimal :min item.',
        'file' => 'Ukuran file :attribute harus minimal :min kilobita.',
        'numeric' => 'Nilai :attribute harus minimal :min.',
        'string' => 'Kolom :attribute harus memiliki minimal :min karakter.',
    ],

    'min_digits' => 'Kolom :attribute harus memiliki minimal :min digit.',
    'missing' => 'Kolom :attribute harus tidak ada.',
    'missing_if' => 'Kolom :attribute harus tidak ada ketika :other bernilai :value.',
    'missing_unless' => 'Kolom :attribute harus tidak ada kecuali :other bernilai :value.',
    'missing_with' => 'Kolom :attribute harus tidak ada ketika :values tersedia.',
    'missing_with_all' => 'Kolom :attribute harus tidak ada ketika semua :values tersedia.',
    'multiple_of' => 'Nilai :attribute harus merupakan kelipatan dari :value.',
    'not_in' => 'Nilai :attribute yang dipilih tidak valid.',
    'not_regex' => 'Format kolom :attribute tidak valid.',
    'numeric' => 'Kolom :attribute harus berupa angka.',

    'password' => [
        'letters' => 'Kolom :attribute harus memiliki minimal satu huruf.',
        'mixed' => 'Kolom :attribute harus memiliki minimal satu huruf besar dan satu huruf kecil.',
        'numbers' => 'Kolom :attribute harus memiliki minimal satu angka.',
        'symbols' => 'Kolom :attribute harus memiliki minimal satu simbol.',
        'uncompromised' => ':attribute yang digunakan pernah ditemukan dalam kebocoran data. Silakan gunakan :attribute yang berbeda.',
    ],

    'present' => 'Kolom :attribute harus tersedia.',
    'present_if' => 'Kolom :attribute harus tersedia ketika :other bernilai :value.',
    'present_unless' => 'Kolom :attribute harus tersedia kecuali :other bernilai :value.',
    'present_with' => 'Kolom :attribute harus tersedia ketika :values tersedia.',
    'present_with_all' => 'Kolom :attribute harus tersedia ketika semua :values tersedia.',
    'prohibited' => 'Kolom :attribute tidak diperbolehkan.',
    'prohibited_if' => 'Kolom :attribute tidak diperbolehkan ketika :other bernilai :value.',
    'prohibited_if_accepted' => 'Kolom :attribute tidak diperbolehkan ketika :other diterima.',
    'prohibited_if_declined' => 'Kolom :attribute tidak diperbolehkan ketika :other ditolak.',
    'prohibited_unless' => 'Kolom :attribute tidak diperbolehkan kecuali :other memiliki nilai dalam :values.',
    'prohibits' => 'Kolom :attribute tidak mengizinkan :other untuk tersedia.',
    'regex' => 'Format kolom :attribute tidak valid.',
    'required' => 'Kolom :attribute wajib diisi.',
    'required_array_keys' => 'Kolom :attribute harus memiliki entri untuk: :values.',
    'required_if' => 'Kolom :attribute wajib diisi ketika :other bernilai :value.',
    'required_if_accepted' => 'Kolom :attribute wajib diisi ketika :other diterima.',
    'required_if_declined' => 'Kolom :attribute wajib diisi ketika :other ditolak.',
    'required_unless' => 'Kolom :attribute wajib diisi kecuali :other memiliki nilai dalam :values.',
    'required_with' => 'Kolom :attribute wajib diisi ketika :values tersedia.',
    'required_with_all' => 'Kolom :attribute wajib diisi ketika semua :values tersedia.',
    'required_without' => 'Kolom :attribute wajib diisi ketika :values tidak tersedia.',
    'required_without_all' => 'Kolom :attribute wajib diisi ketika tidak ada :values yang tersedia.',
    'same' => 'Kolom :attribute harus sama dengan :other.',

    'size' => [
        'array' => 'Kolom :attribute harus memiliki :size item.',
        'file' => 'Ukuran file :attribute harus :size kilobita.',
        'numeric' => 'Nilai :attribute harus sama dengan :size.',
        'string' => 'Kolom :attribute harus memiliki :size karakter.',
    ],

    'starts_with' => 'Kolom :attribute harus diawali dengan salah satu nilai berikut: :values.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'timezone' => 'Kolom :attribute harus berupa zona waktu yang valid.',
    'unique' => ':attribute sudah digunakan.',
    'uploaded' => 'File :attribute gagal diunggah.',
    'uppercase' => 'Kolom :attribute harus menggunakan huruf besar.',
    'url' => 'Kolom :attribute harus berupa URL yang valid.',
    'ulid' => 'Kolom :attribute harus berupa ULID yang valid.',
    'uuid' => 'Kolom :attribute harus berupa UUID yang valid.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'custom' => [],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'role' => 'peran',
        'name' => 'nama',
        'email' => 'email',
        'password' => 'password',
        'password_confirmation' => 'konfirmasi password',

        'organization_name' => 'nama organisasi',
        'document_type' => 'jenis dokumen',
        'document_number' => 'nomor dokumen',
        'document' => 'dokumen verifikasi',

        'title' => 'judul',
        'description' => 'deskripsi',
        'category' => 'kategori',
        'location' => 'lokasi',
        'activity_date' => 'tanggal kegiatan',
        'start_time' => 'waktu mulai',
        'end_time' => 'waktu selesai',
        'quota' => 'kuota',
        'minimum_age' => 'usia minimum',
        'requirements' => 'persyaratan',
        'image' => 'gambar kegiatan',

        'date_of_birth' => 'tanggal lahir',
        'status' => 'status',
        'institution' => 'institusi',
        'profile_photo' => 'foto profil',
        'logo' => 'logo organisasi',
        'contact_phone' => 'nomor telepon',
        'address' => 'alamat',

        'motivation' => 'motivasi',
        'requirement_answer' => 'jawaban persyaratan',
        'assigned_task' => 'tugas yang diberikan',
        'attendance' => 'kehadiran',

        'rating' => 'rating',
        'review' => 'ulasan',
        'reason' => 'alasan',
        'evidence' => 'bukti laporan',
        'content' => 'isi artikel',
        'outcomes' => 'hasil kegiatan',
        'documentation_photo' => 'foto dokumentasi',

        'rejection_reason' => 'alasan penolakan',
        'suspension_reason' => 'alasan penangguhan',
        'confirmation_name' => 'konfirmasi nama organisasi',
        'admin_notes' => 'catatan Admin',
        'locale' => 'bahasa',
    ],

];