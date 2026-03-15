<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class StorePatientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create patients');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'           => 'required|string|min:3|max:255',
            'email'          => 'nullable|email|unique:patients,email',//لو المستخدم كتب بريد إلكتروني، لازم يكون فريد في جدول patients وعمود email.
            'phone'          => 'nullable|string|max:20',
            'gender'         => 'nullable|in:male,female',
            'date_of_birth'  => 'nullable|date|before:today',
            'address'        => 'nullable|string|max:500',
            'medical_history'=> 'nullable|string',
            'blood_type'     => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
        ];
    }

    public function messages(): array{
        return [
            'name.required'    => 'اسم المريض مطلوب',
            'email.unique'     => 'البريد الإلكتروني مستخدم من قبل',
            'blood_type.in'    => 'فصيلة الدم غير صحيحة',
            'gender.in'        => 'النوع يجب أن يكون male أو female',
            'date_of_birth.before' => 'تاريخ الميلاد يجب أن يكون في الماضي',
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

    protected function failedAuthorization()
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'you do not have permission to create patients',
        ], 403));
        
    }
}
