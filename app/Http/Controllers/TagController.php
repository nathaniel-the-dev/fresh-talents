<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function __invoke(Tag $tag)
    {
        return view('jobs.list', [
            'jobs' => $tag->jobs()->paginate(10),
            'workingWithTag' => $tag,
        ]);
    }
}
