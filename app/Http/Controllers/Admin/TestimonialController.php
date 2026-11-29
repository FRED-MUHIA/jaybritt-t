<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminUploads;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    use HandlesAdminUploads;

    public function index() { return view('admin.resources.index', ['items' => Testimonial::latest()->paginate(20), 'resource' => 'testimonials', 'title' => 'Guest Stories']); }
    public function create() { return view('admin.resources.form', ['item' => new Testimonial, 'resource' => 'testimonials', 'title' => 'Guest Story', 'fields' => $this->fields()]); }
    public function edit(Testimonial $testimonial) { return view('admin.resources.form', ['item' => $testimonial, 'resource' => 'testimonials', 'title' => 'Guest Story', 'fields' => $this->fields()]); }
    public function store(Request $request) { Testimonial::create($this->payload($request, new Testimonial)); return redirect()->route('admin.testimonials.index')->with('success', 'Guest story saved.'); }
    public function update(Request $request, Testimonial $testimonial) { $testimonial->update($this->payload($request, $testimonial)); return redirect()->route('admin.testimonials.index')->with('success', 'Guest story updated.'); }
    public function destroy(Testimonial $testimonial) { $testimonial->delete(); return back()->with('success', 'Guest story removed.'); }

    private function payload(Request $request, Testimonial $testimonial): array
    {
        $data = $request->validate([
            'client_name' => ['required', 'max:255'], 'role' => ['nullable', 'max:255'], 'location' => ['nullable', 'max:255'], 'image' => ['nullable', 'image', 'max:4096'],
            'quote' => ['required'], 'rating' => ['nullable', 'integer', 'min:1', 'max:5'], 'is_active' => ['nullable'],
        ]);
        $data['image'] = $this->imagePath($request, 'image', 'testimonials', $testimonial->image);
        $data['is_active'] = $request->boolean('is_active', true);
        return $data;
    }

    private function fields(): array { return ['client_name' => 'text', 'role' => 'text', 'location' => 'text', 'rating' => 'number', 'quote' => 'textarea']; }
}
