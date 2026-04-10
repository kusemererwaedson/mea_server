<?php
// app/Http/Resources/EnquiryResource.php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EnquiryResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'first_name' => $this->first_name,
            'last_name'  => $this->last_name,
            'email'      => $this->email,
            'phone'      => $this->phone,
            'subject'    => $this->subject,
            'message'    => $this->message,
            'is_read'    => $this->is_read,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
