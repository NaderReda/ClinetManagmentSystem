<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
              'id' => $this->id,
              'invoice_number' => $this->invoice_number,
              'amount'         => (float) $this->amount,
              'discount'       => (float) $this->discount,
              'total'          => (float) $this->total,
              'status'         => $this->status,
              'payment_method' => $this->payment_method,
              'due_date'       => $this->due_date->format('Y-m-d'),
              'paid_at'        => $this->paid_at?->format('Y-m-d'),// ? name null safe operator علشان لو المتغير فاضي ميعرضش خطا يعرض null
              'is_overdue'     => $this->status === 'unpaid'
                              && $this->due_date->isPast(),
              'description'   => $this->description,
              'patient'       => new PatientResource($this->whenLoaded('patient')),
              'created_at'    => $this->created_at->format('Y-m-d'),
        ];
    }
}
