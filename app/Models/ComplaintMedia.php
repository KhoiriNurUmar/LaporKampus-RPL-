<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintMedia extends Model
{
    use HasFactory;

    public const TYPE_FOTO = 'foto';
    public const TYPE_VIDEO = 'video';

    /** Tabel ini tidak memiliki created_at maupun updated_at. */
    public $timestamps = false;

    protected $fillable = [
        'complaint_id',
        'media_type',
        'file_name',
        'file_path',
        'mime_type',
        'file_size_mb',
        'duration_seconds',
    ];

    protected $casts = [
        'file_size_mb' => 'decimal:2',
        'duration_seconds' => 'integer',
    ];

    /** Pengaduan yang memiliki file media ini. */
    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class, 'complaint_id');
    }
}
