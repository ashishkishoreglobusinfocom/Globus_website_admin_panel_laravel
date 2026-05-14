<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use Illuminate\Http\Request;

class BlogCommentController extends Controller
{
	public function index(Request $request)
    {
        if (!auth()->user()->can('manage-blog-comments')) abort(403);

        $query = BlogComment::with('blog');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $comments = $query->latest()->get();
        return view('admin.blog-comments.index', compact('comments'));
    }

    public function updateStatus(Request $request, BlogComment $blogComment)
    {
        if (!auth()->user()->can('manage-blog-comments')) abort(403);
        $request->validate(['status' => 'required|in:pending,approved,rejected']);
        $blogComment->update(['status' => $request->status]);
        return back()->with('success', 'Comment status updated!');
    }

    public function destroy(BlogComment $blogComment)
    {
        if (!auth()->user()->can('manage-blog-comments')) abort(403);
        $blogComment->delete();
        return back()->with('success', 'Comment deleted!');
    }
}
