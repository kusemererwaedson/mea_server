<?php
// app/Http/Requests/UpdatePostRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'            => 'sometimes|string|max:255',
            'category'         => 'sometimes|string|max:100',
            'author'           => 'nullable|string|max:100',
            'excerpt'          => 'sometimes|string',
            'content'          => 'sometimes|string',
            'featured_image'   => 'nullable|string',
            'tags'             => 'nullable|array',
            'tags.*'           => 'string',
            'status'           => 'in:draft,published',
            'meta_title'       => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
        ];
    }
}
