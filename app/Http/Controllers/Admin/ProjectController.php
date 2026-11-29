<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminUploads;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    use HandlesAdminUploads;

    public function index() { return view('admin.resources.index', ['items' => Project::latest()->paginate(20), 'resource' => 'projects', 'title' => 'Projects']); }
    public function create() { return view('admin.resources.form', ['item' => new Project, 'resource' => 'projects', 'title' => 'Project', 'fields' => $this->fields(), 'gallery' => true]); }
    public function edit(Project $project) { return view('admin.resources.form', ['item' => $project, 'resource' => 'projects', 'title' => 'Project', 'fields' => $this->fields(), 'gallery' => true]); }
    public function store(Request $request) { Project::create($this->payload($request, new Project)); return redirect()->route('admin.projects.index')->with('success', 'Project saved.'); }
    public function update(Request $request, Project $project) { $project->update($this->payload($request, $project)); return redirect()->route('admin.projects.index')->with('success', 'Project updated.'); }
    public function destroy(Project $project) { $project->delete(); return back()->with('success', 'Project deleted.'); }

    private function payload(Request $request, Project $project): array
    {
        $data = $request->validate([
            'title' => ['required', 'max:255'], 'location' => ['nullable', 'max:255'], 'property_type' => ['nullable', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'], 'gallery.*' => ['nullable', 'image', 'max:4096'], 'excerpt' => ['nullable', 'max:500'], 'description' => ['nullable'],
            'meta_title' => ['nullable', 'max:255'], 'meta_description' => ['nullable', 'max:500'], 'completed_at' => ['nullable', 'date'], 'is_featured' => ['nullable'], 'is_active' => ['nullable'],
        ]);
        $data['slug'] = $this->slugFrom($request, 'title', $project->id, 'projects');
        $data['image'] = $this->imagePath($request, 'image', 'projects', $project->image);
        $data['gallery'] = $this->galleryPaths($request, 'gallery', 'projects', $project->gallery ?? []);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);
        return $data;
    }

    private function fields(): array { return ['title' => 'text', 'location' => 'text', 'property_type' => 'text', 'completed_at' => 'date', 'excerpt' => 'textarea', 'description' => 'textarea', 'meta_title' => 'text', 'meta_description' => 'textarea']; }
}
