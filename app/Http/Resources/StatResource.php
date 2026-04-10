<?php
// app/Http/Resources/StatResource.php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StatResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'value'      => $this->value,
            'label'      => $this->label,
            'context'    => $this->context,
            'sort_order' => $this->sort_order,
        ];
    }
}
