<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    private function checkAccess(string $permission)
    {
        if (!auth()->user()->can($permission)) {
            abort(403, 'Access Denied!');
        }
    }

    public function index()
    {
        $this->checkAccess('view-pages');
       $pages = Page::with('category', 'createdBy', 'updatedBy')->latest()->get(); // yahan
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        $this->checkAccess('create-pages');
        $categories = Category::all();
        return view('admin.pages.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->checkAccess('create-pages');

        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'page_heading'     => 'required|string|max:255',
            'page_content'     => 'nullable|string',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'banner'           => 'nullable|image|max:2048',
            'status'           => 'required|in:published,draft',
        ]);

        $slug = Str::slug($request->page_heading);
        $originalSlug = $slug;
        $count = 1;
        while (Page::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('banners', 'public');
        }

        Page::create([
            'category_id'      => $request->category_id,
            'page_heading'     => $request->page_heading,
            'page_content'     => $request->page_content,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords'    => $request->meta_keywords,
            'banner'           => $bannerPath,
            'slug'             => $slug,
            'status'           => $request->status,
			'created_by'       => auth()->id(),
			'updated_by'       => auth()->id(),
        ]);

        return redirect()->route('admin.pages.index')
                         ->with('success', 'Page created successfully!');
    }

    public function edit(Page $page)
    {
        $this->checkAccess('edit-pages');
        $categories = Category::all();
        return view('admin.pages.edit', compact('page', 'categories'));
    }

    public function update(Request $request, Page $page)
    {
        $this->checkAccess('edit-pages');

        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'page_heading'     => 'required|string|max:255',
            'page_content'     => 'nullable|string',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'banner'           => 'nullable|image|max:2048',
            'status'           => 'required|in:published,draft',
        ]);

        $slug = Str::slug($request->page_heading);
        $originalSlug = $slug;
        $count = 1;
        while (Page::where('slug', $slug)->where('id', '!=', $page->id)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $bannerPath = $page->banner;
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('banners', 'public');
        }

        $page->update([
            'category_id'      => $request->category_id,
            'page_heading'     => $request->page_heading,
            'page_content'     => $request->page_content,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords'    => $request->meta_keywords,
            'banner'           => $bannerPath,
            'slug'             => $slug,
            'status'           => $request->status,
			'updated_by'       => auth()->id(),
        ]);

        return redirect()->route('admin.pages.index')
                         ->with('success', 'Page updated successfully!');
    }

    public function destroy(Page $page)
    {
        $this->checkAccess('delete-pages');
        $page->delete();
        return back()->with('success', 'Page deleted successfully!');
    }
}
