<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TestimonialResource;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function adminIndex()
    {
        return TestimonialResource::collection(Testimonial::orderBy('id', 'desc')->get());
    }

    public function index()
    {
        return TestimonialResource::collection(
            Testimonial::where('active', true)->get()
        );
    }

    public function store(Request $request)
    {
        $testimonial = Testimonial::create($request->validate([
            'name'   => 'required|string|max:100',
            'role'   => 'required|string|max:100',
            'text'   => 'required|string',
            'stars'  => 'integer|min:1|max:5',
            'active' => 'boolean',
        ]));
        return new TestimonialResource($testimonial);
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $testimonial->update($request->validate([
            'name'   => 'sometimes|string|max:100',
            'role'   => 'sometimes|string|max:100',
            'text'   => 'sometimes|string',
            'stars'  => 'integer|min:1|max:5',
            'active' => 'boolean',
        ]));
        return new TestimonialResource($testimonial);
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
