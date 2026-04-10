<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        return ServiceResource::collection(
            Service::where('active', true)->orderBy('sort_order')->get()
        );
    }

    public function showById(Service $service)
    {
        return new ServiceResource($service);
    }

    public function show(string $slug)
    {
        return new ServiceResource(
            Service::where('slug', $slug)->where('active', true)->firstOrFail()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|string',
            'sort_order'  => 'integer',
            'active'      => 'boolean',
        ]);
        $data['slug'] = Str::slug($data['title']);

        return new ServiceResource(Service::create($data));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'image'       => 'nullable|string',
            'sort_order'  => 'integer',
            'active'      => 'boolean',
        ]);
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $service->update($data);
        return new ServiceResource($service);
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
