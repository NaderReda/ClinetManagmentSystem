<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create appointments');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_id'       => 'required|exists:patients,id',// القيمة داخل جدول المريض عمود id
            'doctor_id'        => 'required|exists:users,id',
            'scheduled_at'     => 'required|date|after:now',
            'duration_minutes' => 'nullable|integer|min:15|max:120',
            'notes'            => 'nullable|string|max:1000',

        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.exists' => 'المريض غير موجود',
            'doctor_id.exists' => 'الطبيب غير موجود',
            'scheduled_at.after' => '  الموعد يجب أن يكون في المستقبل',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'Validation errors',
            'errors' => $validator->errors(),

        ], 422));
    }
}
