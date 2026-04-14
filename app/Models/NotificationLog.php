<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $fillable = ['user_id', 'certification_id', 'type', 'channel', 'recipient', 'sent_at', 'status', 'error_message'];
    protected $casts = ['sent_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function certification() { return $this->belongsTo(Certification::class); }
}
