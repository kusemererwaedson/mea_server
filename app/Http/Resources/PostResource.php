<?php
// app/Http/Resources/PostResource.php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'slug'             => $this->slug,
            'category'         => $this->category,
            'author'           => $this->author,
            'excerpt'          => $this->excerpt,
            'content'          => $this->content,
            'featured_image'   => $this->featured_image,
            'tags'             => $this->tags ?? [],
            'status'           => $this->status,
            'meta_title'       => $this->meta_title,
            'meta_description' => $this->meta_description,
            'created_at'       => $this->created_at?->toDateString(),
            'updated_at'       => $this->updated_at?->toDateString(),
        ];
    }
}
