<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalFile extends Model
{
    protected $fillable = [
        'patient_id','uploaded_by','file_name','file_path',
        'file_type','file_size','category','notes',
    ];

    public function patient(){
        return $this->belongsTo(Patient::class);
    }

    public function uploader(){
        return $this->belongsTo(User::class,'uploaded_by');
    }

    //حجم الملف يشكل مقروء
    public function getFileSizeFormattedAttribute(){
        $bytes = $this->file_size;
        if($bytes >= 1048576){ //1 MB = 1024 *1024 = 1048576 bytes
            return round($bytes/1048576, 2) . 'MB'; // تقريب الناتج الي رقمين عشريين
        }else if($bytes >= 1024){
            return round($bytes/1024, 2) . 'KB';
        }else{
            return $bytes . 'B';
        }
    }
}
