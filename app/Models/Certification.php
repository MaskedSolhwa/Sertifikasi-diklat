<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Certification extends Model
{
    protected $fillable = [
        'user_id', 'certification_type_id', 'issue_date',
        'expiry_date', 'cert_number', 'file_path', 'file_name',
        'notes', 'uploaded_by',
    ];

    protected $casts = [
        'issue_date'  => 'date',
        'expiry_date' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function certificationType()
    {
        return $this->belongsTo(CertificationType::class);
    }

    public function notificationLogs()
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Computed attributes
    public function getDaysRemainingAttribute(): int
    {
        return (int) now()->diffInDays($this->expiry_date, false);
    }

    public function getStatusAttribute(): string
    {
        $days = $this->days_remaining;
        if ($days < 0)   return 'kadaluarsa';
        if ($days <= 30)  return 'mendesak';
        if ($days <= 90)  return 'peringatan';
        return 'aman';
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'aman'       => 'green',
            'peringatan' => 'yellow',
            'mendesak'   => 'orange',
            'kadaluarsa' => 'red',
            default      => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'aman'       => 'Aman',
            'peringatan' => 'Peringatan',
            'mendesak'   => 'Mendesak',
            'kadaluarsa' => 'Kadaluarsa',
            default      => '-',
        };
    }
}
