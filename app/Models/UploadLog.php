<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class UploadLog extends Model
{
    protected $fillable = ['uploaded_by', 'upload_type', 'original_filename', 'record_count', 'status', 'notes'];
    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
}
