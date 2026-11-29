<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminUploads;
use App\Http\Controllers\Controller;
use App\Models\Solution;
use Illuminate\Http\Request;

class SolutionController extends Controller
{
    use HandlesAdminUploads;

    public function index() { return view('admin.resources.index', ['items' => Solution::latest()->paginate(20), 'resource' => 'solutions', 'title' => 'Solutions']); }
    public function create() { return view('admin.resources.form', ['item' => new Solution, 'resource' => 'solutions', 'title' => 'Solution', 'fields' => $this->fields()]); }
    public function edit(Solution $solution) { return view('admin.resources.form', ['item' => $solution, 'resource' => 'solutions', 'title' => 'Solution', 'fields' => $this->fields()]); }
    public function store(Request $request) { Solution::create($this->payload($request, new Solution)); return redirect()->route('admin.solutions.index')->with('success', 'Solution saved.'); }
    public function update(Request $request, Solution $solution) { $solution->update($this->payload($request, $solution)); return redirect()->route('admin.solutions.index')->with('success', 'Solution updated.'); }
    public function destroy(Solution $solution) { $solution->delete(); return back()->with('success', 'Solution deleted.'); }

    private function payload(Request $request, Solution $solution): array
    {
        $data = $request->validate([
            'title' => ['required', 'max:255'], 'image' => ['nullable', 'image', 'max:4096'], 'excerpt' => ['nullable', 'max:500'], 'description' => ['nullable'],
            'meta_title' => ['nullable', 'max:255'], 'meta_description' => ['nullable', 'max:500'], 'sort_order' => ['nullable', 'integer'], 'is_featured' => ['nullable'], 'is_active' => ['nullable'],
        ]);
        $data['slug'] = $this->slugFrom($request, 'title', $solution->id, 'solutions');
        $data['image'] = $this->imagePath($request, 'image', 'solutions', $solution->image);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);
        return $data;
    }

    private function fields(): array { return ['title' => 'text', 'excerpt' => 'textarea', 'description' => 'textarea', 'meta_title' => 'text', 'meta_description' => 'textarea', 'sort_order' => 'number']; }
}
