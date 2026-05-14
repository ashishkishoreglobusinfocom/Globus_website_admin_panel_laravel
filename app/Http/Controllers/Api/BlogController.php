<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\BlogLike;
use Illuminate\Http\Request;

class BlogController extends Controller
{
	// All published blogs
    public function index(Request $request)
    {
        $query = Blog::with('tags', 'createdBy')
                     ->where('status', 'published')
                     ->withCount(['likes', 'approvedComments']);

        if ($request->tag) {
            $query->whereHas('tags', fn($q) => $q->where('slug', $request->tag));
        }

        $blogs = $query->latest('published_at')->get()->map(fn($blog) => [
            'id'                     => $blog->id,
            'title'                  => $blog->title,
            'slug'                   => $blog->slug,
            'thumbnail'              => $blog->thumbnail ? asset('storage/' . $blog->thumbnail) : null,
            'excerpt'                => $blog->excerpt,
            'tags'                   => $blog->tags->map(fn($t) => ['name' => $t->name, 'slug' => $t->slug]),
            'views'                  => $blog->views,
            'likes_count'            => $blog->likes_count,
            'approved_comments_count'=> $blog->approved_comments_count,
            'author'                 => $blog->createdBy->name ?? 'Admin',
            'published_at'           => $blog->published_at?->format('d M Y'),
        ]);

        return response()->json(['status' => true, 'data' => $blogs]);
    }

    // Single blog
    public function show(string $slug)
    {
        $blog = Blog::with('tags', 'createdBy', 'approvedComments')
                    ->where('status', 'published')
                    ->where('slug', $slug)
                    ->firstOrFail();

        // Increment views
        $blog->increment('views');

        // Recent blogs
        $recent = Blog::where('status', 'published')
                      ->where('id', '!=', $blog->id)
                      ->latest('published_at')
                      ->limit(5)
                      ->get()
                      ->map(fn($b) => [
                          'title'        => $b->title,
                          'slug'         => $b->slug,
                          'thumbnail'    => $b->thumbnail ? asset('storage/' . $b->thumbnail) : null,
                          'published_at' => $b->published_at?->format('d M Y'),
                      ]);

        return response()->json([
            'status' => true,
            'data'   => [
                'id'               => $blog->id,
                'title'            => $blog->title,
                'slug'             => $blog->slug,
                'thumbnail'        => $blog->thumbnail ? asset('storage/' . $blog->thumbnail) : null,
                'og_image'         => $blog->og_image ? asset('storage/' . $blog->og_image) : null,
                'excerpt'          => $blog->excerpt,
                'content'          => $blog->content,
                'meta_title'       => $blog->meta_title,
                'meta_description' => $blog->meta_description,
                'meta_keywords'    => $blog->meta_keywords,
                'tags'             => $blog->tags->map(fn($t) => ['name' => $t->name, 'slug' => $t->slug]),
                'views'            => $blog->views,
                'likes_count'      => $blog->likes()->count(),
                'comments'         => $blog->approvedComments->map(fn($c) => [
                    'id'         => $c->id,
                    'name'       => $c->name,
                    'comment'    => $c->comment,
                    'created_at' => $c->created_at->format('d M Y'),
                ]),
                'author'           => $blog->createdBy->name ?? 'Admin',
                'published_at'     => $blog->published_at?->format('d M Y'),
                'recent_blogs'     => $recent,
            ],
        ]);
    }

    // Like toggle
    public function like(Request $request, Blog $blog)
    {
        $ip = $request->ip();

        $existing = BlogLike::where('blog_id', $blog->id)
                             ->where('ip_address', $ip)
                             ->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            BlogLike::create([
                'blog_id'    => $blog->id,
                'ip_address' => $ip,
            ]);
            $liked = true;
        }

        return response()->json([
            'status'      => true,
            'liked'       => $liked,
            'likes_count' => $blog->likes()->count(),
        ]);
    }

    // Check if liked
    public function checkLike(Request $request, Blog $blog)
    {
        $liked = BlogLike::where('blog_id', $blog->id)
                          ->where('ip_address', $request->ip())
                          ->exists();

        return response()->json([
            'status' => true,
            'liked'  => $liked,
            'likes_count' => $blog->likes()->count(),
        ]);
    }

    // Submit comment
    public function comment(Request $request, Blog $blog)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'comment' => 'required|string|max:1000',
        ]);

        BlogComment::create([
            'blog_id'    => $blog->id,
            'name'       => $request->name,
            'email'      => $request->email,
            'comment'    => $request->comment,
            'status'     => 'pending',
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Comment submitted! It will appear after approval.',
        ]);
    }

    // All tags
    public function tags()
    {
        $tags = \App\Models\BlogTag::withCount(['blogs' => fn($q) => $q->where('status', 'published')])->get();
        return response()->json(['status' => true, 'data' => $tags]);
    }
}
