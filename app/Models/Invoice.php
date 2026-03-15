<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Invoice extends Model
{
    protected $fillable = [
        'patient_id','appointment_id','invoice_number','amount','discount',
        'total','status','payment_method','due_date','paid_at','description',
    ];

    protected $casts = [
        'amount' => 'decimai:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'date',
    ];

    // رقم توليد الفاتورة تلقائيا
    public static function boot(){
        parent::boot();
        Static::creating(function($invoice){
            // INV- دة يسبق اسم اي فاتورة ويعدين يتولد اسم عشوائي مكون من 8 حروف يتحولوا لكابيتل
            $invoice->invoice_number = 'INV-' . strtoupper(Str::random(8));
            $invoice->total = $invoice->amount - $invoice->discount;
        });
    }

    public function patient(){
        return $this->belongsTo(Patient::class);
    }

    public function appointment(){
        return $this->belongsTo(Appointment::class);
    }


}
