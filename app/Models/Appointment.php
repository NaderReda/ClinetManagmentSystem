<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id','doctor_id','scheduled_at',
        'duration_minutes','status','notes','google_event_id',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime'
    ];

    public function patient(){
        return $this->belongsTo(Patient::class);
    }

    public function doctor(){
        return $this->belongsTo(User::class,'doctor_id');
    }

    public function invoice(){
        return $this->hasOne(Invoice::class);
    }

    // المواعيد القادمة
    public function scopeUpcoming($query){
        return $query->where('scheduled_at','>',now())
            ->where('status','confirmed');
    }
}
