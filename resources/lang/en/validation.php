<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' =>'Atribut: harus diterima.',
    'active_url' =>'Atribut: URL yang valid.',
    'after' =>'Atribut: harus berupa tanggal setelah: tanggal.',
    'after_or_equal' =>'Atribut: harus berupa tanggal setelah atau sama dengan: tanggal.',
    'alpha' =>'Atribut: hanya mungkin berisi huruf.',
    'alpha_dash' =>'Atribut: hanya mungkin berisi huruf, angka, tanda hubung, dan garis bawah.',
    'alpha_num' =>'Atribut: hanya mungkin berisi huruf dan angka.',
    'array' =>'Atribut harus berupa array.',
    'before' =>'Atribut: harus berupa tanggal sebelum: tanggal.',
    'before_or_equal' =>'Atribut: harus berupa tanggal sebelum atau sama dengan: tanggal.',
    'between' => [
        'numeric' =>'Atribut harus antara: min dan: max.',
        'file' =>'Atribut harus antara: min dan: max kilobytes.',
        'string' =>'Atribut harus antara: min dan: karakter maks.',
        'array' =>'Atribut harus dimiliki antara: min dan: item maks.',
    ],
    'boolean' =>'Bidang atribut harus benar atau salah.',
    'confirmed' =>'Konfirmasi atribut: tidak cocok.',
    'date' =>'Atribut: bukan tanggal yang valid.',
    'date_equals' =>'Atribut: Tanggal yang sama dengan: Tanggal.',
    'date_format' =>'Atribut: tidak cocok dengan format: format.',
    'different' =>'Atribut dan: Lainnya Harus Berbeda.',
    'digits' =>'Atribut: Digit digit.',
    'digits_between' =>'Atribut harus antara: min dan: digit maks.',
    'dimensions' =>'Atribut memiliki dimensi gambar yang tidak valid.',
    'distinct' =>'Bidang Atribut memiliki nilai duplikat.',
    'email' =>'Atribut: Atribut harus berupa alamat email yang valid.',
    'ends_with' =>'Atribut: harus diakhiri dengan salah satu dari yang berikut :: nilai.',
    'exists' =>'Atribut yang dipilih: tidak valid.',
    'file' =>'Atribut: harus berupa file.',
    'filled' =>'Bidang Atribut harus memiliki nilai.',
    'gt' => [
        'numeric' =>'Atribut harus lebih besar dari: value.',
        'file' =>'Atribut harus lebih besar dari: nilai kilobytes.',
        'string' =>'Atribut harus lebih besar dari: nilai karakter.',
        'array' =>'Atribut: Atribut harus memiliki lebih dari: nilai item.',
    ],
    'gte' => [
        'numeric' =>'Atribut: harus lebih besar dari atau sama: nilai.',
        'file' =>'Atribut: harus lebih besar dari atau sama: nilai kilobytes.',
        'string' =>'Atribut: harus lebih besar dari atau sama: karakter nilai.',
        'array' =>'Atribut: Atribut harus memiliki: nilai item atau lebih.',
    ],
    'image' =>'Atribut: HARUS gambar.',
    'in' =>'Atribut yang dipilih: tidak valid.',
    'in_array' =>'Bidang atribut tidak ada di: lainnya.',
    'integer' =>'Atribut: Atribut harus bilangan bulat.',
    'ip' =>'Atribut: Atribut harus berupa alamat IP yang valid.',
    'ipv4' =>'Atribut: Atribut harus berupa alamat IPv4 yang valid.',
    'ipv6' =>'Atribut: Atribut harus berupa alamat IPv6 yang valid.',
    'json' =>'Atribut: harus berupa string JSON yang valid.',
    'lt' => [
        'numeric' =>'Atribut harus kurang dari: nilai.',
        'file' =>'Atribut harus kurang dari: nilai kilobytes.',
        'string' =>'Atribut: harus kurang dari: karakter nilai.',
        'array' =>'Atribut: Atribut harus kurang dari: nilai item.',
    ],
    'lte' => [
        'numeric' =>'Atribut: harus kurang dari atau sama: nilai.',
        'file' =>'Atribut: harus kurang dari atau sama: nilai kilobytes.',
        'string' =>'Atribut: harus kurang dari atau sama: karakter nilai.',
        'array' =>'Atribut: tidak boleh memiliki lebih dari: nilai item.',
    ],
    'max' => [
        'numeric' =>'Atribut: mungkin tidak lebih besar dari: maks.',
        'file' =>'Atribut mungkin tidak lebih besar dari: max kilobytes.',
        'string' =>'Atribut mungkin tidak lebih besar dari: karakter maks.',
        'array' =>'Atribut: mungkin tidak memiliki lebih dari: item maks.'
    ],
    'mimes' =>'Atribut: Atribut harus merupakan file jenis :: values.',
    'mimetypes' =>'Atribut: Atribut harus merupakan file jenis :: values.',
    'min' => [
        'numeric' =>'Atribut: setidaknya harus: min.',
        'file' =>'Atribut harus setidaknya: min kilobytes.',
        'string' =>'Atribut: setidaknya: karakter min.',
        'array' =>'Atribut harus memiliki setidaknya: item min.',
    ],
    'not_in' =>'Atribut yang dipilih: tidak valid.',
    'not_regex' =>'Format atribut tidak valid.',
    'numeric' =>'Atribut harus berupa angka.',
    'password' =>'Kata sandi salah.',
    'present' =>'Bidang atribut harus ada.',
    'regex' =>'Format atribut tidak valid.',
    'required' =>'Bidang Atribut Diperlukan.',
    'required_if' =>'Bidang atribut diperlukan saat: Lainnya adalah: nilai.',
    'required_unless' =>'Bidang Atribut Diperlukan Kecuali: Lainnya ada di: Nilai.',
    'required_with' =>'Bidang atribut diperlukan saat: nilai ada.',
    'required_with_all' =>'Bidang atribut diperlukan saat: nilai ada.',
    'required_without' =>'Bidang atribut diperlukan saat: Nilai tidak ada.',
    'required_without_all' =>'Bidang atribut diperlukan saat tidak ada: nilai ada.',
    'same' =>'Atribut dan: Lainnya Harus Cocok.',
    'size' => [
        'numeric' =>'Atribut harus: angka.',
        'file' =>'Atribut harus: ukuran kilobytes.',
        'string' =>'Atribut: Karakter ukuran.',
        'array' =>'Atribut: Atribut harus berisi: ukuran item.',
    ],
    'starts_with' =>'Atribut: harus dimulai dengan salah satu dari yang berikut :: nilai.',
    'string' =>'Atribut: harus berupa string.',
    'timezone' =>'Atribut: Zona yang valid.',
    'unique' =>'Atribut ini telah dipakai, silakan gunakan yang lain.',
    'uploaded' =>'Atribut gagal mengunggah.',
    'url' =>'Format atribut tidak valid.',
    'uuid' =>'Atribut: harus berupa UUID yang valid.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' =>'message khusus',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
