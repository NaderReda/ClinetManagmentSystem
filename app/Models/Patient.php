<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;
    protected $fillable = [
        'name','email','phone','gender','date_of_birth',
        'address','medical_history','blood_type','is_active',
    ];

    //يعني Laravel يحول البيانات من نوعها في Database إلى نوع مناسب في PHP.
    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
    ];

    // عمل علاقة one to many
    public function appointments(){
        return $this->hasMany(Appointment::class);
    }

    public function invoices(){
        return $this->hasMany(Invoice::class);
    }

    public function medicalFiles(){
        return $this->hasMany(MedicalFile::class);
    }

    // جلب جميع المرضي النشطين
    public function scopeActive($query){
        return $query->where('is_active', true);
    }
}
