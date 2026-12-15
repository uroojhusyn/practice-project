<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'role'       => $this->typeLabel(),   // "Admin" | "User"
            'user_type'  => $this->user_type,     // 1 | 2
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
