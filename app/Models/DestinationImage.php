<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DestinationImage extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_gambar';

    protected $fillable = [
        'id_destinasi',
        'url_gambar',
        'keterangan',
        'urutan_tampil',
    ];

    protected $casts = [
        'urutan_tampil' => 'integer',
    ];

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class, 'id_destinasi', 'id_destinasi');
    }
}
