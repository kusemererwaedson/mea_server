<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SeoMetaResource;
use App\Models\SeoMeta;
use Illuminate\Http\Request;

class SeoMetaController extends Controller
{
    private function normalizePath(?string $path): string
    {
        $path = trim((string) $path);
        if ($path === '') return '/';
        $path = parse_url($path, PHP_URL_PATH) ?: '/';
        $path = '/' . ltrim($path, '/');
        return $path !== '/' ? rtrim($path, '/') : '/';
    }

    public function forRoute(Request $request)
    {
        $path = $this->normalizePath($request->query('path', '/'));
        $meta = SeoMeta::where('route_path', $path)->first();
        if (!$meta && $path !== '/') {
            $segments = array_values(array_filter(explode('/', trim($path, '/'))));
            while (count($segments) > 1 && !$meta) {
                array_pop($segments);
                $candidate = '/' . implode('/', $segments);
                $meta = SeoMeta::where('route_path', $candidate)->first();
            }
        }
        if (!$meta) return response()->json((object) []);
        return new SeoMetaResource($meta);
    }

    public function index()
    {
        return SeoMetaResource::collection(SeoMeta::orderBy('route_path')->get());
    }

    public function store(Request $request)
    {
        $input = $request->all();
        $routePath = $this->normalizePath($input['route_path'] ?? $input['path'] ?? '/');
        $input['route_path'] = $routePath;
        $validated = validator($input, [
            'route_path'  => 'required|string|unique:seo_meta,route_path',
            'title'       => 'required|string|max:70',
            'description' => 'nullable|string|max:160',
            'keywords'    => 'nullable|string|max:255',
            'og_image'    => 'nullable|string',
            'og_type'     => 'nullable|string',
            'canonical'   => 'nullable|string|max:255',
            'schema_json' => 'nullable|array',
        ])->validate();
        $seoMeta = SeoMeta::create($validated);
        return new SeoMetaResource($seoMeta);
    }

    public function update(Request $request, SeoMeta $seoMeta)
    {
        $input = $request->all();
        if (isset($input['route_path']) || isset($input['path'])) {
            $input['route_path'] = $this->normalizePath($input['route_path'] ?? $input['path']);
        }
        $validated = validator($input, [
            'route_path'  => 'sometimes|string|unique:seo_meta,route_path,' . $seoMeta->id,
            'title'       => 'sometimes|string|max:70',
            'description' => 'nullable|string|max:160',
            'keywords'    => 'nullable|string|max:255',
            'og_image'    => 'nullable|string',
            'og_type'     => 'nullable|string',
            'canonical'   => 'nullable|string|max:255',
            'schema_json' => 'nullable|array',
        ])->validate();
        $seoMeta->update($validated);
        return new SeoMetaResource($seoMeta);
    }
}
