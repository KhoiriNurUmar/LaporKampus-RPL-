<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'building_area_id',
        'name',
        'description',
    ];

    /** Gedung atau area induk dari lokasi ini. */
    public function buildingArea(): BelongsTo
    {
        return $this->belongsTo(BuildingArea::class, 'building_area_id');
    }

    /** Semua pengaduan yang tercatat pada lokasi ini. */
    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'location_id');
    }
}
