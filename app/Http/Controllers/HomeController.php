<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\Content;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        try {
            $c = Content::all();
            $projects = Project::where('visible', true)->orderBy('position')->orderBy('id')->get();
        } catch (QueryException $error) {
            // Database not reachable or not set up yet: keep the site up with the built-in content.
            report($error);
            $c = Content::defaults();
            $projects = collect(config('portfolio.projects'))->map(fn ($project) => (object) $project);
        }

        return view('home', compact('c', 'projects'));
    }
}
