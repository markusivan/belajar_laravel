<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class File extends Model
{
    protected $fillable = ['gambar'];

    /**
     * Mutator & Accessor untuk kolom 'gambar'
     */
    protected function gambar(): Attribute
    {
        return Attribute::make(

            // Getter → Menghasilkan URL lengkap
            get: fn ($value) => $value 
                ? url('/storage/uploads/' . $value) 
                : null,

            // Setter → Mengubah nama file sebelum disimpan
            set: fn ($value) => time() . '_' . $value
        );
    }

    /**
     * Getter untuk mendapatkan nama file mentah
     * Digunakan saat ingin menghapus file
     */
    public function getRawGambar()
    {
        // Ambil filename tanpa di-"get" accessor
        return $this->getAttributes()['gambar'];
    }
}
