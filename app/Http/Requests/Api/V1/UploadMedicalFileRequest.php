<?php

namespace App\Http\Requests\Api\V1;

use Google\Service\Dfareporting\ThirdPartyAuthenticationToken;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UploadMedicalFileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('upload medical_files');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'file'       => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png,dicom', // Max file size: 10MB --> 1 mb = 1024 kb,mimes تستخدم مع رفع الملفات
            'category'   => 'required|in:lab_result,xray,prescription,report,other',
            'notes'      => 'nullable|string|max:500',
        ];
    }

    public function messages():array
    {
        return [
            'file.max'   => 'حجم الملف لا يجب أن يتجاوز 10 MB',
            'file.mimes' => 'نوع الملف غير مدعوم (PDF, JPG, PNG فقط)',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status'  => false,
            'message' => 'Validation errors',
            'errors'  => $validator->errors(),
        ], 422));
    }

}
