<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintHistory extends Model
{
    use HasFactory;

    /** Tabel hanya memiliki created_at, tanpa updated_at. */
    public $timestamps = false;

    protected $fillable = [
        'complaint_id',
        'changed_by_user_id',
        'old_status',
        'new_status',
        'note',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /** Pengaduan yang dicatat dalam riwayat ini. */
    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class, 'complaint_id');
    }

    /** Pengguna yang melakukan perubahan status atau menambahkan catatan. */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
