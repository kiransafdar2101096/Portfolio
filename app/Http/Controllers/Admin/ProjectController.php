<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\Uploads;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects', ['projects' => Project::orderBy('position')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('admin.project', ['project' => new Project(['position' => Project::max('position') + 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->save($request, new Project);
    }

    public function edit(Project $project): View
    {
        return view('admin.project', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        return $this->save($request, $project);
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();
        Uploads::delete($project->image);

        return redirect()->route('projects.index')->with('status', "{$project->title} was deleted.");
    }

    private function save(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'tag' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'url' => ['required', 'url:http,https', 'max:500'],
            'image' => [$project->exists ? 'nullable' : 'required', 'image', 'mimes:jpg,png,webp', 'max:5120'],
            'position' => ['required', 'integer', 'between:0,9999'],
        ], [], ['url' => 'live link', 'image' => 'screenshot']);

        $data['tag'] = (string) ($data['tag'] ?? '');
        $data['description'] = (string) ($data['description'] ?? '');
        $data['visible'] = $request->boolean('visible');

        $oldImage = $project->image;
        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = Uploads::save($request->file('image'), 'image');
        }

        $project->fill($data)->save();

        if (isset($data['image'])) {
            Uploads::delete($oldImage);
        }

        return redirect()->route('projects.index')->with('status', "{$project->title} was saved.");
    }
}
