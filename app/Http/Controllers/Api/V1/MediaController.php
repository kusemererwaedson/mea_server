<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $media = Media::when($request->collection, fn($q, $c) => $q->where('collection', $c))
            ->latest()
            ->paginate(30);

        return MediaResource::collection($media);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file'       => 'required|file|max:10240|mimes:jpeg,jpg,png,gif,webp,pdf',
            'collection' => 'nullable|string|max:50',
        ]);

        $file       = $request->file('file');
        $filename   = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $collection = $request->input('collection', 'general');
        $path       = $file->storeAs("media/{$collection}", $filename, 'public');

        $media = Media::create([
            'original_name' => $file->getClientOriginalName(),
            'filename'      => $filename,
            'path'          => $path,
            'url'           => '/storage/' . $path,
            'mime_type'     => $file->getMimeType(),
            'size'          => $file->getSize(),
            'collection'    => $collection,
        ]);

        return new MediaResource($media);
    }

    public function destroy(Media $media)
    {
        Storage::disk('public')->delete($media->path);
        $media->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
