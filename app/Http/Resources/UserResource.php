<?php

namespace App\Http\Resources;

use App\Enums\RoleEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // detect first role or default to 'regular'
        $role = $this->roles->first()?->name ?? RoleEnum::REGULAR->value;

        return array_merge(parent::toArray($request), [
            'role' => $role,
        ]);
    }
}
