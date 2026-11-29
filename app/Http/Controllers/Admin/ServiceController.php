<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminUploads;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use HandlesAdminUploads;

    public function index() { return view('admin.resources.index', ['items' => Service::latest()->paginate(20), 'resource' => 'services', 'title' => 'Services']); }
    public function create() { return view('admin.resources.form', ['item' => new Service, 'resource' => 'services', 'title' => 'Service', 'fields' => $this->fields()]); }
    public function edit(Service $service) { return view('admin.resources.form', ['item' => $service, 'resource' => 'services', 'title' => 'Service', 'fields' => $this->fields()]); }

    public function store(Request $request)
    {
        Service::create($this->payload($request, new Service));
        return redirect()->route('admin.services.index')->with('success', 'Service saved.');
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->payload($request, $service));
        return redirect()->route('admin.services.index')->with('success', 'Service updated.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Service deleted.');
    }

    private function payload(Request $request, Service $service): array
    {
        $data = $request->validate([
            'title' => ['required', 'max:255'], 'icon' => ['nullable', 'max:80'], 'image' => ['nullable', 'image', 'max:4096'],
            'excerpt' => ['nullable', 'max:500'], 'description' => ['nullable'], 'meta_title' => ['nullable', 'max:255'], 'meta_description' => ['nullable', 'max:500'],
            'sort_order' => ['nullable', 'integer'], 'is_featured' => ['nullable'], 'is_active' => ['nullable'],
        ]);
        $data['slug'] = $this->slugFrom($request, 'title', $service->id, 'services');
        $data['image'] = $this->imagePath($request, 'image', 'services', $service->image);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);
        return $data;
    }

    private function fields(): array
    {
        return ['title' => 'text', 'icon' => 'text', 'excerpt' => 'textarea', 'description' => 'textarea', 'meta_title' => 'text', 'meta_description' => 'textarea', 'sort_order' => 'number'];
    }
}
