<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminUploads;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    use HandlesAdminUploads;

    public function index() { return view('admin.resources.index', ['items' => BlogPost::latest()->paginate(20), 'resource' => 'blog-posts', 'title' => 'Field Notes']); }
    public function create() { return view('admin.resources.form', ['item' => new BlogPost, 'resource' => 'blog-posts', 'title' => 'Field Note', 'fields' => $this->fields(), 'publish' => true]); }
    public function edit(BlogPost $blogPost) { return view('admin.resources.form', ['item' => $blogPost, 'resource' => 'blog-posts', 'title' => 'Field Note', 'fields' => $this->fields(), 'publish' => true]); }
    public function store(Request $request) { BlogPost::create($this->payload($request, new BlogPost)); return redirect()->route('admin.blog-posts.index')->with('success', 'Field note saved.'); }
    public function update(Request $request, BlogPost $blogPost) { $blogPost->update($this->payload($request, $blogPost)); return redirect()->route('admin.blog-posts.index')->with('success', 'Field note updated.'); }
    public function destroy(BlogPost $blogPost) { $blogPost->delete(); return back()->with('success', 'Field note removed.'); }

    private function payload(Request $request, BlogPost $post): array
    {
        $data = $request->validate([
            'title' => ['required', 'max:255'], 'image' => ['nullable', 'image', 'max:4096'], 'excerpt' => ['nullable', 'max:700'], 'content' => ['required'],
            'published_at' => ['nullable', 'date'], 'is_published' => ['nullable'],
        ]);
        $data['slug'] = $this->slugFrom($request, 'title', $post->id, 'blog_posts');
        $data['user_id'] = $request->user()->id;
        $data['image'] = $this->imagePath($request, 'image', 'blog', $post->image);
        $data['meta_title'] = $data['title'].' | JAYBRITT SAFARIS';
        $data['meta_description'] = $data['excerpt'] ?? '';
        $data['is_published'] = $request->boolean('is_published', true);
        $data['published_at'] = $data['published_at'] ?? now();
        return $data;
    }

    private function fields(): array { return ['title' => 'text', 'published_at' => 'datetime-local', 'excerpt' => 'textarea', 'content' => 'textarea']; }
}
