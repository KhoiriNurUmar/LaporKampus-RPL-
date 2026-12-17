<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_MAHASISWA = 'mahasiswa';
    public const ROLE_PETUGAS = 'petugas';
    public const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'name',
        'identity_number',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    /** Pengaduan yang dibuat oleh pengguna ini. */
    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'user_id');
    }

    /** Pengaduan yang ditugaskan kepada pengguna ini sebagai petugas. */
    public function assignedComplaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'assigned_to_user_id');
    }

    /** Riwayat pengaduan yang dibuat oleh pengguna ini. */
    public function complaintHistories(): HasMany
    {
        return $this->hasMany(ComplaintHistory::class, 'changed_by_user_id');
    }
}
