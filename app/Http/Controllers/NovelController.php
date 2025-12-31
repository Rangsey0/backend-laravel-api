<?php

namespace App\Http\Controllers;

use App\Models\Novel;
use Illuminate\Http\Request;
use App\Models\Genre;
use Illuminate\Support\Facades\DB;

class NovelController extends Controller
{
    public function index()
    {
        return Novel::with('genres')
            ->orderByDesc('views')
            ->get();
    }

    public function show($id)
    {
        return Novel::with(['genres', 'chapters'])
            ->findOrFail($id);
    }

    // ✅ CREATE novel
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'description' => 'required|string',
            'cover' => 'nullable|string',
            'genres' => 'array'
        ]);

        DB::beginTransaction();

        try {
            $novel = Novel::create([
                'title' => $request->title,
                'author' => $request->author,
                'description' => $request->description,
                'cover' => $request->cover,
                'views' => 0,
                'rating' => 0,
                'is_popular' => false
            ]);

            if ($request->genres) {
                $novel->genres()->sync($request->genres);
            }

            DB::commit();
            return response()->json($novel, 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ✅ UPDATE novel
    public function update(Request $request, $id)
    {
        $novel = Novel::findOrFail($id);

        $novel->update($request->only([
            'title',
            'author',
            'description',
            'cover',
            'views',
            'rating',
            'is_popular'
        ]));

        if ($request->genres) {
            $novel->genres()->sync($request->genres);
        }

        return response()->json($novel);
    }

    // ✅ DELETE novel
    public function destroy($id)
    {
        Novel::findOrFail($id)->delete();
        return response()->json(['message' => 'Novel deleted']);
    }
}
