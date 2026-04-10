<?php
// app/Http/Resources/MediaResource.php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'            => $this->id,
            'original_name' => $this->original_name,
            'filename'      => $this->filename,
            'url' => $this->url && str_starts_with($this->url, 'http')
                    ? $this->url
                    : config('app.url') . $this->url,

            'mime_type'     => $this->mime_type,
            'size'          => $this->size,
            'collection'    => $this->collection,
            'created_at'    => $this->created_at?->toDateTimeString(),
        ];
    }
}
