<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'scheduled_at'     => $this->scheduled_at->format('Y-m-d H:i'),// formate the date and time with 24 hour
            'duration_minutes' => $this->duration_minutes,
            'status'           => $this->status,
            'notes'            => $this->notes,
            'is_upcoming'      => $this->scheduled_at->isFuture(),
            'google_event_id'  => $this->google_event_id,
            'patient'          => new PatientResource($this->whenLoaded('patient')),
            'doctor'           => new UserResource($this->whenLoaded('doctor')),
            'invoice'          => new InvoiceResource($this->whenLoaded('invoices')),
            'created_at'       => $this->created_at->format('Y-m-d'),
        ];
    }
}
//
