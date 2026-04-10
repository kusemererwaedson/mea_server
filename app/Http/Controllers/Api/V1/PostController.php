<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        // Admin (authenticated) sees all; public sees only published
        $query = auth('sanctum')->check()
            ? Post::query()
            : Post::published();

        $posts = $query
            ->when($request->category, fn($q, $c) => $q->where('category', $c))
            ->when($request->search,   fn($q, $s) => $q->where('title', 'like', "%$s%"))
            ->when($request->status && auth('sanctum')->check(), fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(min((int)($request->per_page ?? 10), 50));

        return PostResource::collection($posts);
    }

    public function showById(Post $post)
    {
        return new PostResource($post);
    }

    public function show(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        return new PostResource($post);
    }

    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);

        $post = Post::create($data);
        return new PostResource($post);
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $data = $request->validated();
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $post->update($data);
        return new PostResource($post);
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
