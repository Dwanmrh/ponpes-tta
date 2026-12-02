<?php

namespace App\Concerns;

/**
 * Pesan validasi berbahasa Indonesia untuk form panel pengurus.
 */
trait PesanValidasiIndonesia
{
    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'max.numeric' => ':Attribute maksimal :max.',
            'min.numeric' => ':Attribute minimal :min.',
            'integer' => ':Attribute harus berupa angka bulat, tanpa titik atau koma.',
            'date' => ':Attribute harus berupa tanggal.',
            'before_or_equal' => ':Attribute tidak boleh melewati hari ini.',
            'image' => ':Attribute harus berupa gambar.',
            'mimes' => ':Attribute harus berformat :values.',
            'unique' => ':Attribute ini sudah dipakai, coba yang lain.',
            'alpha_dash' => ':Attribute hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'regex' => ':Attribute hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'in' => ':Attribute tidak valid.',
            'boolean' => ':Attribute tidak valid.',
        ];
    }
}
