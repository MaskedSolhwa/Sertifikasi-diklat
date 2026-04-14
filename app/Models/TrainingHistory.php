<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingHistory extends Model
{
    // FIX: Laravel auto-pluralizes to 'training_histories' but table is 'training_history'
    protected $table = 'training_history';

    protected $fillable = [
        'user_id', 'training_name', 'organizer', 'level', 'type',
        'start_date', 'end_date', 'duration_hours', 'location',
        'certificate_number', 'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
