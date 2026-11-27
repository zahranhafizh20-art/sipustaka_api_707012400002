<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = ['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok', 'cover'];

    // Lokasi file sampul di server tidak dikirim ke client
    protected $hidden = ['cover'];

    // Alamat untuk membuka sampul ikut dikirim di JSON
    protected $appends = ['cover_url'];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // URL sampul, null jika buku tidak punya sampul
    protected function coverUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->cover
                ? url("/api/books/{$this->id}/cover")
                : null
        );
    }
}