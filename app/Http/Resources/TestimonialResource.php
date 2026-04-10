<?php
// app/Http/Resources/TestimonialResource.php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'     => $this->id,
            'name'   => $this->name,
            'role'   => $this->role,
            'text'   => $this->text,
            'stars'  => $this->stars,
            'active' => $this->active,
        ];
    }
}
