<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripCost extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_biaya';

    protected $fillable = [
        'id_trip',
        'id_item',
        'nama_biaya',
        'jenis_biaya',
        'dasar_perhitungan',
        'jumlah',
        'subtotal',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'subtotal' => 'decimal:2',
    ];

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class, 'id_trip', 'id_trip');
    }

    public function itineraryItem(): BelongsTo
    {
        return $this->belongsTo(ItineraryItem::class, 'id_item', 'id_item');
    }
}
