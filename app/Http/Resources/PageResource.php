<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'slug'       => $this->slug,
            'title'      => $this->title,
            'hero'       => $this->hero,
            'sections'   => $this->sections,
            'elements'   => $this->elements ?? [],
            'custom_css' => $this->custom_css,
            'is_active'  => (bool) $this->is_active,
        ];
    }
}
