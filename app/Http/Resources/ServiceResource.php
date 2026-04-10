<?php
// app/Http/Resources/ServiceResource.php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'slug'        => $this->slug,
            'description' => $this->description,
            'image'       => $this->image,
            'sort_order'  => $this->sort_order,
            'active'      => $this->active,
        ];
    }
}
