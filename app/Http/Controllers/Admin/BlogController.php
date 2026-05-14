<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogTag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class BlogController extends Controller
{
	private function checkAccess(string $permission)
    {
        if (!auth()->user()->can($permission)) {
            abort(403, 'Access Denied!');
        }
    }

    private function convertToWebp($file, string $folder): string
    {
        $manager  = new ImageManager(new Driver());
        $image    = $manager->read($file->getRealPath());
        $filename = $folder . '/' . uniqid() . '_' . time() . '.webp';
        $fullPath = storage_path('app/public/' . $filename);

        if (!file_exists(storage_path('app/public/' . $folder))) {
            mkdir(storage_path('app/public/' . $folder), 0755, true);
        }

        $image->toWebp(90)->save($fullPath);
        return $filename;
    }

    public function index(Request $request)
    {
        $this->checkAccess('view-blogs');

        $query = Blog::with('createdBy', 'tags');

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->tag_id) {
            $query->whereHas('tags', fn($q) => $q->where('blog_tags.id', $request->tag_id));
        }
        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $blogs = $query->latest()->get();
        $tags  = BlogTag::all();

        return view('admin.blogs.index', compact('blogs', 'tags'));
    }

    public function create()
    {
        $this->checkAccess('create-blogs');
        $tags = BlogTag::all();
        return view('admin.blogs.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $this->checkAccess('create-blogs');

        $request->validate([
            'title'            => 'required|string|max:255',
            'excerpt'          => 'nullable|string',
            'content'          => 'nullable|string',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'status'           => 'required|in:published,draft',
            'thumbnail'        => 'nullable|image|max:5120',
            'og_image'         => 'nullable|image|max:5120',
        ]);

        // Slug generate
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (Blog::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $this->convertToWebp($request->file('thumbnail'), 'blogs/thumbnails');
        }

        $ogImagePath = null;
        if ($request->hasFile('og_image')) {
            $ogImagePath = $this->convertToWebp($request->file('og_image'), 'blogs/og');
        }

        $blog = Blog::create([
            'title'            => $request->title,
            'slug'             => $slug,
            'thumbnail'        => $thumbnailPath,
            'og_image'         => $ogImagePath,
            'excerpt'          => $request->excerpt,
            'content'          => $request->content,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords'    => $request->meta_keywords,
            'status'           => $request->status,
            'published_at'     => $request->status === 'published' ? now() : null,
            'created_by'       => auth()->id(),
            'updated_by'       => auth()->id(),
        ]);

        if ($request->tags) {
            $blog->tags()->sync($request->tags);
        }

        return redirect()->route('admin.blogs.index')
                         ->with('success', 'Blog created successfully!');
    }

    public function edit(Blog $blog)
    {
        $this->checkAccess('edit-blogs');
        $tags = BlogTag::all();
        return view('admin.blogs.edit', compact('blog', 'tags'));
    }

    public function update(Request $request, Blog $blog)
    {
        $this->checkAccess('edit-blogs');

        $request->validate([
            'title'            => 'required|string|max:255',
            'excerpt'          => 'nullable|string',
            'content'          => 'nullable|string',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'status'           => 'required|in:published,draft',
            'thumbnail'        => 'nullable|image|max:5120',
            'og_image'         => 'nullable|image|max:5120',
        ]);

        $thumbnailPath = $blog->thumbnail;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $this->convertToWebp($request->file('thumbnail'), 'blogs/thumbnails');
        }

        $ogImagePath = $blog->og_image;
        if ($request->hasFile('og_image')) {
            $ogImagePath = $this->convertToWebp($request->file('og_image'), 'blogs/og');
        }

        $blog->update([
            'title'            => $request->title,
            'thumbnail'        => $thumbnailPath,
            'og_image'         => $ogImagePath,
            'excerpt'          => $request->excerpt,
            'content'          => $request->content,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords'    => $request->meta_keywords,
            'status'           => $request->status,
            'published_at'     => $blog->published_at ?? ($request->status === 'published' ? now() : null),
            'updated_by'       => auth()->id(),
        ]);

        if ($request->tags) {
            $blog->tags()->sync($request->tags);
        } else {
            $blog->tags()->detach();
        }

        return redirect()->route('admin.blogs.index')
                         ->with('success', 'Blog updated successfully!');
    }

    public function toggleStatus(Blog $blog)
    {
        $this->checkAccess('edit-blogs');
        $blog->update([
            'status'       => $blog->status === 'published' ? 'draft' : 'published',
            'published_at' => $blog->status === 'draft' ? now() : $blog->published_at,
            'updated_by'   => auth()->id(),
        ]);
        return back()->with('success', 'Blog status updated successfully!');
    }

    public function destroy(Blog $blog)
    {
        $this->checkAccess('delete-blogs');
        $blog->delete();
        return back()->with('success', 'Blog deleted successfully!');
    }
}
