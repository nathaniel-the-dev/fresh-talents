<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke()
    {
        $searchTerm = request('q');
        $jobs = Job::with(['employer', 'tags'])->where('title', 'ILIKE', "%$searchTerm%")->paginate(10);

        return view('jobs.list', [
            'jobs' => $jobs,
            'searchTerm' => $searchTerm,
        ]);
    }
}
