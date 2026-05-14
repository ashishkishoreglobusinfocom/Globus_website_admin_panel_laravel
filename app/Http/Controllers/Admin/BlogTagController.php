<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogTag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class BlogTagController extends Controller
{
	public function index()
    {
        if (!auth()->user()->can('view-blogs')) abort(403);
        $tags = BlogTag::withCount('blogs')->latest()->get();
        return view('admin.blog-tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('create-blogs')) abort(403);
        $request->validate(['name' => 'required|string|max:100|unique:blog_tags,name']);
        BlogTag::create(['name' => $request->name, 'slug' => Str::slug($request->name)]);
        return back()->with('success', 'Tag created successfully!');
    }

    public function destroy(BlogTag $blogTag)
    {
        if (!auth()->user()->can('delete-blogs')) abort(403);
        $blogTag->delete();
        return back()->with('success', 'Tag deleted successfully!');
    }
}
