<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DITOLAK = 'ditolak';

    public const PRIORITY_RENDAH = 'rendah';
    public const PRIORITY_SEDANG = 'sedang';
    public const PRIORITY_TINGGI = 'tinggi';

    protected $fillable = [
        'complaint_code',
        'user_id',
        'category_id',
        'location_id',
        'assigned_to_user_id',
        'title',
        'description',
        'location_detail',
        'status',
        'priority',
    ];

    /** Pengguna yang membuat pengaduan. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Kategori fasilitas dari pengaduan. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /** Lokasi spesifik tempat masalah ditemukan. */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    /** Petugas yang ditugaskan menangani pengaduan; dapat bernilai null. */
    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    /** Foto dan video bukti yang dilampirkan pada pengaduan. */
    public function media(): HasMany
    {
        return $this->hasMany(ComplaintMedia::class, 'complaint_id');
    }

    /** Riwayat perubahan status dan penanganan pengaduan. */
    public function histories(): HasMany
    {
        return $this->hasMany(ComplaintHistory::class, 'complaint_id');
    }
}
