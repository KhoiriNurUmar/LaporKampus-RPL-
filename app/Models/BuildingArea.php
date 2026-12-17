<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BuildingArea extends Model
{
    use HasFactory;

    /** Nama tabel mengikuti ERD: buildings_areas. */
    protected $table = 'buildings_areas';

    public const TYPE_GEDUNG = 'gedung';
    public const TYPE_AREA = 'area';

    protected $fillable = [
        'name',
        'type',
        'description',
    ];

    /** Lokasi-lokasi spesifik di dalam gedung atau area ini. */
    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'building_area_id');
    }
}
