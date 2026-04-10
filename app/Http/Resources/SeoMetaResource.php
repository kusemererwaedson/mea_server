<?php
// app/Http/Resources/SeoMetaResource.php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SeoMetaResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'route_path'  => $this->route_path,
            'path'        => $this->route_path,
            'title'       => $this->title,
            'description' => $this->description,
            'keywords'    => $this->keywords,
            'og_image'    => $this->og_image,
            'og_type'     => $this->og_type,
            'canonical'   => $this->canonical,
            'schema_json' => $this->schema_json,
        ];
    }
}
