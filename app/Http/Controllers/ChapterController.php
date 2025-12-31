<?php

namespace App\Http\Controllers;

use App\Models\Chapter;

use Illuminate\Http\Request;

class ChapterController extends Controller
{
    public function byNovel($id)
    {
        return Chapter::where('novel_id', $id)->get();
    }

    public function show($id)
    {
        return Chapter::findOrFail($id);
    }
}
