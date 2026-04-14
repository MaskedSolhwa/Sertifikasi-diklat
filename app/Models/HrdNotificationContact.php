<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HrdNotificationContact extends Model
{
    protected $fillable = [
        'user_id','phone','whatsapp',
        'email_notifications','sms_notifications','whatsapp_notifications',
        'notify_h180','notify_h90','notify_h30','notify_expired','notify_new_upload',
    ];
    protected $casts = [
        'email_notifications'=>'boolean','sms_notifications'=>'boolean',
        'whatsapp_notifications'=>'boolean','notify_h180'=>'boolean',
        'notify_h90'=>'boolean','notify_h30'=>'boolean',
        'notify_expired'=>'boolean','notify_new_upload'=>'boolean',
    ];
    public function user() { return $this->belongsTo(User::class); }
}
