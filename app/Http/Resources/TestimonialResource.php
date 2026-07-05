<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'service' => $this->service,
            'rating' => $this->rating,
            'message' => $this->message,
            'reply' => $this->reply,
            'is_approved' => $this->is_approved,
            'created_at' => $this->created_at,
        ];
    }
}
