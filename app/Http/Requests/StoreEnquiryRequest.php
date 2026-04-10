<?php
// app/Http/Requests/StoreEnquiryRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|string|max:30',
            'subject'    => 'nullable|string|max:255',
            'message'    => 'nullable|string|max:5000',
        ];
    }
}
