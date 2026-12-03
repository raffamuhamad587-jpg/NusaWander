<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_destinasi';

    protected $fillable = [
        'id_kategori',
        'nama',
        'deskripsi',
        'alamat',
        'kota',
        'latitude',
        'longitude',
        'jam_operasional',
        'estimasi_harga',
        'jenis_harga',
        'status',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'estimasi_harga' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_kategori', 'id_kategori');
    }

    public function images(): HasMany
    {
        return $this->hasMany(DestinationImage::class, 'id_destinasi', 'id_destinasi')
            ->orderBy('urutan_tampil');
    }

    public function itineraryItems(): HasMany
    {
        return $this->hasMany(ItineraryItem::class, 'id_destinasi', 'id_destinasi');
    }
}
