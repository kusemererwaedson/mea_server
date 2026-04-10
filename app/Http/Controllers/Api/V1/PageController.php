<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PageResource;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $query = Page::query();
        if ($request->has('is_active')) {
            $query->where('is_active', (bool) $request->is_active);
        }
        return PageResource::collection($query->orderBy('title')->get());
    }

    public function adminIndex(Request $request)
    {
        return $this->index($request);
    }

    public function showById(Page $page)
    {
        return new PageResource($page);
    }

    public function show(string $slug)
    {
        return new PageResource(Page::where('slug', $slug)->firstOrFail());
    }

    public function store(Request $request)
    {
        $page = Page::create($request->validate([
            'slug'       => 'required|string|unique:pages,slug',
            'title'      => 'required|string|max:255',
            'hero'       => 'nullable|array',
            'sections'   => 'nullable|array',
            'elements'   => 'nullable|array',
            'custom_css' => 'nullable|string',
            'is_active'  => 'boolean',
        ]));
        return new PageResource($page);
    }

    public function update(Request $request, Page $page)
    {
        $page->update($request->validate([
            'slug'       => 'sometimes|string|unique:pages,slug,' . $page->id,
            'title'      => 'sometimes|string|max:255',
            'hero'       => 'nullable|array',
            'sections'   => 'nullable|array',
            'elements'   => 'nullable|array',
            'custom_css' => 'nullable|string',
            'is_active'  => 'boolean',
        ]));
        return new PageResource($page);
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
