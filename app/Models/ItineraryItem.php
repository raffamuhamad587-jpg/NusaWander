<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItineraryItem extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_item';

    protected $fillable = [
        'id_trip',
        'id_destinasi',
        'hari_ke',
        'urutan_kunjungan',
        'catatan',
    ];

    protected $casts = [
        'hari_ke' => 'integer',
        'urutan_kunjungan' => 'integer',
    ];

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class, 'id_trip', 'id_trip');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class, 'id_destinasi', 'id_destinasi');
    }

    public function costs(): HasMany
    {
        return $this->hasMany(TripCost::class, 'id_item', 'id_item');
    }
}
