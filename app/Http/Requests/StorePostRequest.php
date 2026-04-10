<?php
// app/Http/Requests/StorePostRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'            => 'required|string|max:255',
            'category'         => 'required|string|max:100',
            'author'           => 'nullable|string|max:100',
            'excerpt'          => 'required|string',
            'content'          => 'required|string',
            'featured_image'   => 'nullable|string',
            'tags'             => 'nullable|array',
            'tags.*'           => 'string',
            'status'           => 'in:draft,published',
            'meta_title'       => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
        ];
    }
}
