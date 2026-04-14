<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone',
        'department_id', 'position', 'nip', 'join_date',
        'status', 'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'join_date'         => 'date',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function certifications()
    {
        return $this->hasMany(Certification::class);
    }

    public function trainingHistory()
    {
        return $this->hasMany(TrainingHistory::class);
    }

    public function notificationLogs()
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'hrd_admin';
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'karyawan';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'aktif'  => '<span class="badge-aktif">Aktif</span>',
            'resign' => '<span class="badge-resign">Resign</span>',
            'cuti'   => '<span class="badge-cuti">Cuti</span>',
            default  => '-',
        };
    }
}
