<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicalFileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'file_name'   => $this->file_name,
            'file_url'    => asset('storage/' . $this->file_path),
            'file_type'   => $this->file_type,
            'file_size'   => $this->file_size_formatted,
            'category'    => $this->category,
            'notes'       => $this->notes,
            'uploaded_by' => new UserResource($this->whenLoaded('uploader')),
            'created_at'  => $this->created_at->format('Y-m-d H:i'),
        ];
    }
}
