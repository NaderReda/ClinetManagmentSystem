<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'email'          => $this->email,
            'phone'          => $this->phone,
            'gender'         => $this->gender,
            'date_of_birth'  => $this->date_of_birth?->format('Y-m-d'),
            'age'            => $this->date_of_birth?->age,
            'blood_type'     => $this->blood_type,
            'address'        => $this->address,
            'medical_history' => $this->medical_history,
            'is_active'      => $this->is_active,
            'appointments_count' => $this->whenCounted('appointments'),
            'appointments'       => AppointmentResource::collection($this->whenLoaded('appointments')),
            'invoices'           => InvoiceResource::collection($this->whenLoaded('invoices')),
            'medical_files'      => MedicalFileResource::collection($this->whenLoaded('medicalFiles')),
            'created_at'         => $this->created_at->format('Y-m-d'),
        ];
    }
}
