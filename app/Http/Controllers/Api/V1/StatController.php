<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\StatResource;
use App\Models\Stat;
use Illuminate\Http\Request;

class StatController extends Controller
{
    public function adminIndex(Request $request)
    {
        return StatResource::collection(
            Stat::when($request->context, fn($q, $c) => $q->where('context', $c))
                ->orderBy('sort_order')->get()
        );
    }

    public function index(Request $request)
    {
        $stats = Stat::when($request->context, fn($q, $c) => $q->where('context', $c))
            ->orderBy('sort_order')
            ->get();

        return StatResource::collection($stats);
    }

    public function store(Request $request)
    {
        $stat = Stat::create($request->validate([
            'value'      => 'required|string|max:50',
            'label'      => 'required|string|max:100',
            'context'    => 'string|max:50',
            'sort_order' => 'integer',
        ]));
        return new StatResource($stat);
    }

    public function update(Request $request, Stat $stat)
    {
        $stat->update($request->validate([
            'value'      => 'sometimes|string|max:50',
            'label'      => 'sometimes|string|max:100',
            'context'    => 'string|max:50',
            'sort_order' => 'integer',
        ]));
        return new StatResource($stat);
    }

    public function destroy(Stat $stat)
    {
        $stat->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
