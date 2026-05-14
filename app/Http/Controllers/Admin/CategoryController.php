<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    private function checkAccess(string $permission)
    {
        if (!auth()->user()->can($permission)) {
            abort(403, 'Access Denied!');
        }
    }

    public function index()
    {
        $this->checkAccess('view-categories');
        $categories = Category::with('parent', 'children', 'createdBy', 'updatedBy')
                               ->whereNull('parent_id')
                               ->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->checkAccess('create-categories');
        $parents = Category::whereNull('parent_id')->get();
        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $this->checkAccess('create-categories');

        $request->validate([
            'name'      => 'required|string|max:255|unique:categories,name',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        Category::create([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'parent_id'  => $request->parent_id ?? null,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category created successfully!');
    }

    public function edit(Category $category)
    {
        $this->checkAccess('edit-categories');
        $parents = Category::whereNull('parent_id')
                           ->where('id', '!=', $category->id)
                           ->get();
        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category)
    {
        $this->checkAccess('edit-categories');

        $request->validate([
            'name'      => 'required|string|max:255|unique:categories,name,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $category->update([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'parent_id'  => $request->parent_id ?? null,
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category updated successfully!');
    }

	public function getSubcategories($id)
	{
		$this->checkAccess('delete-categories');
		$subs = category::where('parent_id', $id)->get();
		return response()->json($subs);
	}

    public function destroy(Category $category)
    {
        $this->checkAccess('delete-categories');
        $category->delete();
        return back()->with('success', 'Category deleted successfully!');
    }
}