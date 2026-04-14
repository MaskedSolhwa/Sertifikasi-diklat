<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CertificationType extends Model
{
    protected $fillable = ['name', 'description', 'validity_years', 'is_mandatory', 'applicable_departments'];
    protected $casts = ['is_mandatory' => 'boolean', 'applicable_departments' => 'array'];

    public function certifications() { return $this->hasMany(Certification::class); }
}
